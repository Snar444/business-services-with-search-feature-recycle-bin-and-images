<?php  
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function flash($message, $type = 'error') {
	$_SESSION['message'] = $message;
	$_SESSION['message_type'] = $type;
}

function showMessage() {
	if (isset($_SESSION['message'])) {
		$type = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : 'error';
		echo '<p class="message ' . e($type) . '">' . e($_SESSION['message']) . '</p>';
		unset($_SESSION['message'], $_SESSION['message_type']);
	}
}

function requireLogin() {
	if (!isset($_SESSION['user_id'])) {
		header("Location: login.php");
		exit;
	}
}

function usernameOrEmailExists($pdo, $username, $email) {
	$sql = "SELECT user_id FROM users WHERE username = ? OR email = ?";
	$stmt = $pdo->prepare($sql);
	$stmt->execute([$username, $email]);

	if ($stmt->fetch()) {
		return true;
	}
	return false;
}

function registerUser($pdo, $first_name, $last_name, $address, 
	$age, $email, $username, $password) {

	$password_hash = password_hash($password, PASSWORD_DEFAULT);

	$sql = "INSERT INTO users (first_name, last_name, address, age, 
		email, username, password_hash) VALUES (?,?,?,?,?,?,?)";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$first_name, $last_name, $address, 
		$age, $email, $username, $password_hash]);

	if ($executeQuery) {
		return true;
	}
}

function loginUser($pdo, $username, $password) {
	$sql = "SELECT * FROM users WHERE username = ?";
	$stmt = $pdo->prepare($sql);
	$stmt->execute([$username]);
	$user = $stmt->fetch();

	if ($user && password_verify($password, $user['password_hash'])) {
		return $user;
	}
	return false;
}

function logActivity($pdo, $user_id, $action, $table_name, $record_id, $details) {
	$sql = "INSERT INTO activity_logs (user_id, action, table_name, record_id, details) 
			VALUES (?,?,?,?,?)";
	$stmt = $pdo->prepare($sql);
	return $stmt->execute([$user_id, $action, $table_name, $record_id, $details]);
}

function getAllLogs($pdo) {
	$sql = "SELECT activity_logs.*, users.username
			FROM activity_logs
			JOIN users ON activity_logs.user_id = users.user_id
			ORDER BY activity_logs.log_id DESC";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute();

	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

function insertChef($pdo, $first_name, $last_name, 
	$specialty, $years_experience, $email, $user_id) {

	$sql = "INSERT INTO chefs (first_name, last_name, 
		specialty, years_experience, email, added_by, last_updated_by) 
		VALUES(?,?,?,?,?,?,?)";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$first_name, $last_name, 
		$specialty, $years_experience, $email, $user_id, $user_id]);

	if ($executeQuery) {
		return true;
	}
}



function updateChef($pdo, $first_name, $last_name, 
	$specialty, $years_experience, $email, $chef_id, $user_id) {

	$sql = "UPDATE chefs
				SET first_name = ?,
					last_name = ?,
					specialty = ?, 
					years_experience = ?,
					email = ?,
					last_updated_by = ?,
					last_updated = NOW()
				WHERE chef_id = ?
			";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$first_name, $last_name, 
		$specialty, $years_experience, $email, $user_id, $chef_id]);
	
	if ($executeQuery) {
		return true;
	}

}


function deleteChef($pdo, $chef_id) {
	$deleteChefClients = "DELETE FROM clients WHERE chef_id = ?";
	$deleteStmt = $pdo->prepare($deleteChefClients);
	$executeDeleteQuery = $deleteStmt->execute([$chef_id]);

	if ($executeDeleteQuery) {
		$sql = "DELETE FROM chefs WHERE chef_id = ?";
		$stmt = $pdo->prepare($sql);
		$executeQuery = $stmt->execute([$chef_id]);

		if ($executeQuery) {
			return true;
		}

	}
	
}




function getAllChefs($pdo) {
	$sql = "SELECT chefs.*,
				COALESCE(adder.username, 'Unknown') AS added_by_name,
				COALESCE(updater.username, 'Unknown') AS updated_by_name
			FROM chefs
			LEFT JOIN users AS adder ON chefs.added_by = adder.user_id
			LEFT JOIN users AS updater ON chefs.last_updated_by = updater.user_id
			ORDER BY chefs.chef_id";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute();

	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

function getChefByID($pdo, $chef_id) {
	$sql = "SELECT chefs.*,
				COALESCE(adder.username, 'Unknown') AS added_by_name,
				COALESCE(updater.username, 'Unknown') AS updated_by_name
			FROM chefs
			LEFT JOIN users AS adder ON chefs.added_by = adder.user_id
			LEFT JOIN users AS updater ON chefs.last_updated_by = updater.user_id
			WHERE chefs.chef_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$chef_id]);

	if ($executeQuery) {
		return $stmt->fetch();
	}
}

function getClientsByChef($pdo, $chef_id) {
	
	$sql = "SELECT 
				clients.client_id AS client_id,
				clients.client_name AS client_name,
				clients.contact_number AS contact_number,
				clients.service_date AS service_date,
				clients.number_of_guests AS number_of_guests,
				clients.date_added AS date_added,
				clients.last_updated AS last_updated,
				clients.image_path AS image_path,
				COALESCE(adder.username, 'Unknown') AS added_by_name,
				COALESCE(updater.username, 'Unknown') AS updated_by_name,
				CONCAT(chefs.first_name,' ',chefs.last_name) AS chef_name
			FROM clients
			JOIN chefs ON clients.chef_id = chefs.chef_id
			LEFT JOIN users AS adder ON clients.added_by = adder.user_id
			LEFT JOIN users AS updater ON clients.last_updated_by = updater.user_id
			WHERE clients.chef_id = ? AND clients.is_deleted = 0
			ORDER BY clients.service_date;
			";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$chef_id]);
	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}


function insertClient($pdo, $client_name, $contact_number, 
	$service_date, $number_of_guests, $chef_id, $user_id, $image_path = null) {

	$sql = "INSERT INTO clients (client_name, contact_number, 
		service_date, number_of_guests, chef_id, added_by, last_updated_by, image_path) 
		VALUES (?,?,?,?,?,?,?,?)";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$client_name, $contact_number, 
		$service_date, $number_of_guests, $chef_id, $user_id, $user_id, $image_path]);
	if ($executeQuery) {
		return true;
	}

}

function getClientByID($pdo, $client_id) {
	$sql = "SELECT 
				clients.client_id AS client_id,
				clients.client_name AS client_name,
				clients.contact_number AS contact_number,
				clients.service_date AS service_date,
				clients.number_of_guests AS number_of_guests,
				clients.date_added AS date_added,
				clients.last_updated AS last_updated,
				clients.image_path AS image_path,
				COALESCE(adder.username, 'Unknown') AS added_by_name,
				COALESCE(updater.username, 'Unknown') AS updated_by_name,
				CONCAT(chefs.first_name,' ',chefs.last_name) AS chef_name
			FROM clients
			JOIN chefs ON clients.chef_id = chefs.chef_id
			LEFT JOIN users AS adder ON clients.added_by = adder.user_id
			LEFT JOIN users AS updater ON clients.last_updated_by = updater.user_id
			WHERE clients.client_id = ?";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$client_id]);
	if ($executeQuery) {
		return $stmt->fetch();
	}
}

function updateClient($pdo, $client_name, $contact_number, 
	$service_date, $number_of_guests, $client_id, $user_id) {

	$sql = "UPDATE clients
			SET client_name = ?,
				contact_number = ?,
				service_date = ?,
				number_of_guests = ?,
				last_updated_by = ?,
				last_updated = NOW()
			WHERE client_id = ?
			";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$client_name, $contact_number, 
		$service_date, $number_of_guests, $user_id, $client_id]);

	if ($executeQuery) {
		return true;
	}
}

// Soft delete: the row stays in the table, it is just hidden and
// marked with who deleted it and when.
function deleteClient($pdo, $client_id, $user_id) {
	$sql = "UPDATE clients
			SET is_deleted = 1,
				deleted_by = ?,
				deleted_at = NOW()
			WHERE client_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$user_id, $client_id]);
	if ($executeQuery) {
		return true;
	}
}

function restoreClient($pdo, $client_id) {
	$sql = "UPDATE clients
			SET is_deleted = 0,
				deleted_by = NULL,
				deleted_at = NULL
			WHERE client_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$client_id]);
	if ($executeQuery) {
		return true;
	}
}

function getDeletedClients($pdo) {
	$sql = "SELECT 
				clients.client_id AS client_id,
				clients.client_name AS client_name,
				clients.contact_number AS contact_number,
				clients.service_date AS service_date,
				clients.number_of_guests AS number_of_guests,
				clients.image_path AS image_path,
				clients.deleted_at AS deleted_at,
				COALESCE(deleter.username, 'Unknown') AS deleted_by_name,
				clients.chef_id AS chef_id,
				CONCAT(chefs.first_name,' ',chefs.last_name) AS chef_name
			FROM clients
			JOIN chefs ON clients.chef_id = chefs.chef_id
			LEFT JOIN users AS deleter ON clients.deleted_by = deleter.user_id
			WHERE clients.is_deleted = 1
			ORDER BY clients.deleted_at DESC";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute();
	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

// Validates and saves an uploaded image.
// Returns ['path' => 'uploads/xxxx.jpg' or null, 'error' => message or null]
function uploadClientImage($file) {
	if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
		return ['path' => null, 'error' => null];
	}
	if ($file['error'] !== UPLOAD_ERR_OK) {
		return ['path' => null, 'error' => 'Image upload failed. Please try again.'];
	}
	if ($file['size'] > 2 * 1024 * 1024) {
		return ['path' => null, 'error' => 'Image must be 2MB or smaller.'];
	}

	$allowed = [
		'image/jpeg' => 'jpg',
		'image/png'  => 'png',
		'image/gif'  => 'gif',
		'image/webp' => 'webp'
	];
	$finfo = new finfo(FILEINFO_MIME_TYPE);
	$mime = $finfo->file($file['tmp_name']);

	if (!isset($allowed[$mime])) {
		return ['path' => null, 'error' => 'Only JPG, PNG, GIF or WEBP images are allowed.'];
	}

	$dir = __DIR__ . '/../uploads/';
	if (!is_dir($dir)) {
		mkdir($dir, 0755, true);
	}

	$filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
	if (!move_uploaded_file($file['tmp_name'], $dir . $filename)) {
		return ['path' => null, 'error' => 'Could not save the uploaded image.'];
	}

	return ['path' => 'uploads/' . $filename, 'error' => null];
}


function searchChefs($pdo, $keyword) {
	$sql = "SELECT chefs.*,
				COALESCE(adder.username, 'Unknown') AS added_by_name,
				COALESCE(updater.username, 'Unknown') AS updated_by_name
			FROM chefs
			LEFT JOIN users AS adder ON chefs.added_by = adder.user_id
			LEFT JOIN users AS updater ON chefs.last_updated_by = updater.user_id
			WHERE CONCAT_WS(' ', chefs.chef_id, chefs.first_name, chefs.last_name,
				chefs.specialty, chefs.years_experience, chefs.email) LIKE ?
			ORDER BY chefs.chef_id";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute(["%" . $keyword . "%"]);

	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

function searchClientsByChef($pdo, $chef_id, $keyword) {
	$sql = "SELECT 
				clients.client_id AS client_id,
				clients.client_name AS client_name,
				clients.contact_number AS contact_number,
				clients.service_date AS service_date,
				clients.number_of_guests AS number_of_guests,
				clients.date_added AS date_added,
				clients.last_updated AS last_updated,
				clients.image_path AS image_path,
				COALESCE(adder.username, 'Unknown') AS added_by_name,
				COALESCE(updater.username, 'Unknown') AS updated_by_name,
				CONCAT(chefs.first_name,' ',chefs.last_name) AS chef_name
			FROM clients
			JOIN chefs ON clients.chef_id = chefs.chef_id
			LEFT JOIN users AS adder ON clients.added_by = adder.user_id
			LEFT JOIN users AS updater ON clients.last_updated_by = updater.user_id
			WHERE clients.chef_id = ? AND clients.is_deleted = 0
			AND CONCAT_WS(' ', clients.client_id, clients.client_name, clients.contact_number,
				clients.service_date, clients.number_of_guests) LIKE ?
			ORDER BY clients.service_date";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$chef_id, "%" . $keyword . "%"]);

	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

function validatePassword($password) {
	$errors = [];

	if (strlen($password) < 8) {
		$errors[] = "Password must be at least 8 characters long.";
	}
	if (!preg_match('/[A-Z]/', $password)) {
		$errors[] = "Password must contain at least one uppercase letter.";
	}
	if (!preg_match('/[a-z]/', $password)) {
		$errors[] = "Password must contain at least one lowercase letter.";
	}
	if (!preg_match('/[0-9]/', $password)) {
		$errors[] = "Password must contain at least one number.";
	}

	return $errors;
}

?>
