<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<?php requireLogin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Recycle Bin</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<?php include 'navbar.php'; ?>
	<h1>Recycle Bin</h1>
	<?php showMessage(); ?>

	<table style="width:100%;">
	  <tr>
	    <th>Client ID</th>
	    <th>Client Name</th>
	    <th>Contact Number</th>
	    <th>Service Date</th>
	    <th>Number of Guests</th>
	    <th>Chef</th>
	    <th>Image</th>
	    <th>Deleted By</th>
	    <th>Deleted At</th>
	    <th>Action</th>
	  </tr>
	  <?php $getDeletedClients = getDeletedClients($pdo); ?>
	  <?php if (empty($getDeletedClients)) { ?>
	  <tr>
	  	<td colspan="10">The recycle bin is empty.</td>
	  </tr>
	  <?php } ?>
	  <?php foreach ($getDeletedClients as $row) { ?>
	  <tr>
	  	<td><?php echo e($row['client_id']); ?></td>
	  	<td><?php echo e($row['client_name']); ?></td>
	  	<td><?php echo e($row['contact_number']); ?></td>
	  	<td><?php echo e($row['service_date']); ?></td>
	  	<td><?php echo e($row['number_of_guests']); ?></td>
	  	<td><?php echo e($row['chef_name']); ?></td>
	  	<td>
	  		<?php if (!empty($row['image_path'])) { ?>
	  			<img src="<?php echo e($row['image_path']); ?>" alt="Reference image" class="thumb">
	  		<?php } else { ?>
	  			No image
	  		<?php } ?>
	  	</td>
	  	<td><?php echo e($row['deleted_by_name']); ?></td>
	  	<td><?php echo e($row['deleted_at']); ?></td>
	  	<td>
	  		<form action="core/handleForms.php" method="POST" class="restoreBtn">
	  			<input type="hidden" name="client_id" value="<?php echo e($row['client_id']); ?>">
	  			<input type="submit" name="restoreClientBtn" value="Restore">
	  		</form>
	  	</td>
	  </tr>
	  <?php } ?>
	</table>
</body>
</html>