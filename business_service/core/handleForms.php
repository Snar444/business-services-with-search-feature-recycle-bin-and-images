<?php 

require_once 'dbConfig.php'; 
require_once 'models.php';


if (isset($_POST['registerBtn'])) {

	$firstName       = trim($_POST['firstName']);
	$lastName        = trim($_POST['lastName']);
	$address         = trim($_POST['address']);
	$age             = (int) $_POST['age'];
	$email           = trim($_POST['email']);
	$username        = trim($_POST['username']);
	$password        = $_POST['password'];
	$confirmPassword = $_POST['confirmPassword'];

	if (!empty(validatePassword($password))) {
		flash(implode(" ", validatePassword($password)));
		header("Location: ../register.php");
	}
	elseif ($password !== $confirmPassword) {
		flash("Passwords do not match.");
		header("Location: ../register.php");
	}
	elseif (usernameOrEmailExists($pdo, $username, $email)) {
		flash("That username or email is already registered.");
		header("Location: ../register.php");
	}
	elseif (registerUser($pdo, $firstName, $lastName, $address, 
		$age, $email, $username, $password)) {
		flash("Registration successful! You can now log in.", "success");
		header("Location: ../login.php");
	}
	else {
		flash("Registration failed.");
		header("Location: ../register.php");
	}
	exit;
}


if (isset($_POST['loginBtn'])) {

	$user = loginUser($pdo, trim($_POST['username']), $_POST['password']);

	if ($user) {
		session_regenerate_id(true);

		$_SESSION['user_id'] = $user['user_id'];
		$_SESSION['username'] = $user['username'];

		logActivity($pdo, $user['user_id'], 'LOGIN', 'users', 
			$user['user_id'], 'User logged in');

		header("Location: ../index.php");
	}
	else {
		flash("Invalid username or password.");
		header("Location: ../login.php");
	}
	exit;
}


if (!isset($_SESSION['user_id'])) {
	header("Location: ../login.php");
	exit;
}

$userId = $_SESSION['user_id'];


if (isset($_POST['insertChefBtn'])) {

	$query = insertChef($pdo, $_POST['firstName'], $_POST['lastName'], 
		$_POST['specialty'], $_POST['yearsExperience'], $_POST['email'], $userId);

	if ($query) {
		$newChefId = $pdo->lastInsertId();
		logActivity($pdo, $userId, 'INSERT', 'chefs', $newChefId, 
			'Added chef ' . $_POST['firstName'] . ' ' . $_POST['lastName']);

		header("Location: ../index.php");
	}
	else {
		echo "Insertion failed";
	}

}


if (isset($_POST['editChefBtn'])) {
	$query = updateChef($pdo, $_POST['firstName'], $_POST['lastName'], 
		$_POST['specialty'], $_POST['yearsExperience'], $_POST['email'], 
		$_GET['chef_id'], $userId);

	if ($query) {
		logActivity($pdo, $userId, 'UPDATE', 'chefs', $_GET['chef_id'], 
			'Updated chef ' . $_POST['firstName'] . ' ' . $_POST['lastName']);

		header("Location: ../index.php");
	}
	else {
		echo "Edit failed";
	}

}


if (isset($_POST['deleteChefBtn'])) {
	$chef = getChefByID($pdo, $_GET['chef_id']);

	$query = deleteChef($pdo, $_GET['chef_id']);

	if ($query) {
		logActivity($pdo, $userId, 'DELETE', 'chefs', $_GET['chef_id'], 
			'Deleted chef ' . $chef['first_name'] . ' ' . $chef['last_name'] . 
			' and all of their clients');

		header("Location: ../index.php");
	}
	else {
		echo "Deletion failed";
	}
}


if (isset($_POST['restoreClientBtn'])) {
	$clientId = $_POST['client_id'];
	$client = getClientByID($pdo, $clientId);

	if (restoreClient($pdo, $clientId)) {
		logActivity($pdo, $userId, 'RESTORE', 'clients', $clientId, 
			'Restored client ' . $client['client_name'] . ' from recycle bin');

		flash("Client restored successfully.", "success");
	}
	else {
		flash("Restore failed.");
	}

	header("Location: ../recyclebin.php");
	exit;
}


if (isset($_POST['insertNewClientBtn'])) {
	$img = uploadClientImage($_FILES['clientImage'] ?? null);

	if ($img['error']) {
		flash($img['error']);
		header("Location: ../viewclients.php?chef_id=" . $_GET['chef_id']);
		exit;
	}

	$query = insertClient($pdo, $_POST['clientName'], $_POST['contactNumber'], 
		$_POST['serviceDate'], $_POST['numberOfGuests'], $_GET['chef_id'], $userId, 
		$img['path']);

	if ($query) {
		$newClientId = $pdo->lastInsertId();
		logActivity($pdo, $userId, 'INSERT', 'clients', $newClientId, 
			'Added client ' . $_POST['clientName']);

		header("Location: ../viewclients.php?chef_id=" . $_GET['chef_id']);
	}
	else {
		echo "Insertion failed";
	}
}


if (isset($_POST['editClientBtn'])) {
	$query = updateClient($pdo, $_POST['clientName'], $_POST['contactNumber'], 
		$_POST['serviceDate'], $_POST['numberOfGuests'], $_GET['client_id'], $userId);

	if ($query) {
		logActivity($pdo, $userId, 'UPDATE', 'clients', $_GET['client_id'], 
			'Updated client ' . $_POST['clientName']);

		header("Location: ../viewclients.php?chef_id=" . $_GET['chef_id']);
	}
	else {
		echo "Update failed";
	}

}


if (isset($_POST['deleteClientBtn'])) {
	$client = getClientByID($pdo, $_GET['client_id']);

	$query = deleteClient($pdo, $_GET['client_id'], $userId);

	if ($query) {
		logActivity($pdo, $userId, 'DELETE', 'clients', $_GET['client_id'], 
			'Deleted client ' . $client['client_name'] . ' (moved to recycle bin)');

		header("Location: ../viewclients.php?chef_id=" . $_GET['chef_id']);
	}
	else {
		echo "Deletion failed";
	}
}

?>