<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<?php requireLogin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>View Clients</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<?php include 'navbar.php'; ?>
	<a href="index.php">Return to home</a>
	<?php showMessage(); ?>
	<?php $getChefByID = getChefByID($pdo, $_GET['chef_id']); ?>
	<h1>Chef: <?php echo e($getChefByID['first_name'] . " " . $getChefByID['last_name']); ?></h1>
	<h1>Add New Client</h1>
	<form action="core/handleForms.php?chef_id=<?php echo e($_GET['chef_id']); ?>" method="POST" enctype="multipart/form-data">
		<p>
			<label>Client Name</label> 
			<input type="text" name="clientName" required>
		</p>
		<p>
			<label>Contact Number</label> 
			<input type="text" name="contactNumber" required>
		</p>
		<p>
			<label>Service Date</label> 
			<input type="date" name="serviceDate" required>
		</p>
		<p>
			<label>Number of Guests</label> 
			<input type="number" name="numberOfGuests" min="1" required>
		</p>
		<p>
			<label>Reference Image</label> 
			<input type="file" name="clientImage" accept="image/jpeg,image/png,image/gif,image/webp">
			<input type="submit" name="insertNewClientBtn">
		</p>
	</form>

	<form method="GET" action="viewclients.php" style="margin-top: 30px;">
		<input type="hidden" name="chef_id" value="<?php echo e($_GET['chef_id']); ?>">
		<input type="text" name="searchInput" placeholder="Search clients..."value="<?php echo htmlspecialchars($_GET['searchInput'] ?? ''); ?>">
		<input type="submit" name="searchBtn" value="Search">
		<a href="viewclients.php?chef_id=<?php echo e($_GET['chef_id']); ?>">Clear</a>
    </form>

	<table style="width:100%; margin-top: 50px;">
	  <tr>
	    <th>Client ID</th>
	    <th>Client Name</th>
	    <th>Contact Number</th>
	    <th>Service Date</th>
	    <th>Number of Guests</th>
	    <th>Chef</th>
	    <th>Date Added</th>
	    <th>Added By</th>
	    <th>Last Updated By</th>
	    <th>Last Updated</th>
	    <th>Image</th>
	    <th>Action</th>
	  </tr>
	  <?php $keyword = trim($_GET['searchInput'] ?? '');$getClientsByChef = ($keyword !== '') ? searchClientsByChef($pdo, $_GET['chef_id'], $keyword) : getClientsByChef($pdo, $_GET['chef_id']);?>
	  <?php foreach ($getClientsByChef as $row) { ?>
	  <tr>
	  	<td><?php echo e($row['client_id']); ?></td>	  	
	  	<td><?php echo e($row['client_name']); ?></td>	  	
	  	<td><?php echo e($row['contact_number']); ?></td>	  	
	  	<td><?php echo e($row['service_date']); ?></td>	  	
	  	<td><?php echo e($row['number_of_guests']); ?></td>	  	
	  	<td><?php echo e($row['chef_name']); ?></td>	  	
	  	<td><?php echo e($row['date_added']); ?></td>
	  	<td><?php echo e($row['added_by_name']); ?></td>
	  	<td><?php echo e($row['updated_by_name']); ?></td>
	  	<td><?php echo e($row['last_updated']); ?></td>
	  	<td>
	  		<?php if (!empty($row['image_path'])) { ?>
	  			<a href="<?php echo e($row['image_path']); ?>" target="_blank">
	  				<img src="<?php echo e($row['image_path']); ?>" alt="Reference image" class="thumb">
	  			</a>
	  		<?php } else { ?>
	  			No image
	  		<?php } ?>
	  	</td>
	  	<td>
	  		<a href="editclient.php?client_id=<?php echo e($row['client_id']); ?>&chef_id=<?php echo e($_GET['chef_id']); ?>">Edit</a>

	  		<a href="deleteclient.php?client_id=<?php echo e($row['client_id']); ?>&chef_id=<?php echo e($_GET['chef_id']); ?>">Delete</a>
	  	</td>	  	
	  </tr>
	<?php } ?>
	</table>

	
</body>
</html>
