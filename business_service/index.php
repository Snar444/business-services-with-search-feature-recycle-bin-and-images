<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<?php requireLogin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Personal Chef Booking System</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<?php include 'navbar.php'; ?>
	<h1>Welcome To Personal Chef Booking System. Add new Chefs!</h1>
	<form action="core/handleForms.php" method="POST">
		<p>
			<label>First Name</label> 
			<input type="text" name="firstName" required>
		</p>
		<p>
			<label>Last Name</label> 
			<input type="text" name="lastName" required>
		</p>
		<p>
			<label>Specialty</label> 
			<input type="text" name="specialty" required>
		</p>
		<p>
			<label>Years of Experience</label> 
			<input type="number" name="yearsExperience" min="0" required>
		</p>
		<p>
			<label>Email</label> 
			<input type="email" name="email" required>
			<input type="submit" name="insertChefBtn">
		</p>
	</form>

	<form method="GET" action="index.php" style="margin-top: 30px;">
	        <input type="text" name="searchInput" placeholder="Search chefs..."value="<?php echo htmlspecialchars($_GET['searchInput'] ?? ''); ?>">
	        <input type="submit" name="searchBtn" value="Search">
	        <a href="index.php">Clear</a>
    </form>

	<table style="width:100%; margin-top: 30px;">
	  <tr>
	    <th>Chef ID</th>
	    <th>First Name</th>
	    <th>Last Name</th>
	    <th>Specialty</th>
	    <th>Years of Experience</th>
	    <th>Email</th>
	    <th>Date Added</th>
	    <th>Added By</th>
	    <th>Last Updated By</th>
	    <th>Last Updated</th>
	    <th>Action</th>
	  </tr>
	  <?php $keyword = trim($_GET['searchInput'] ?? '');$getAllChefs = ($keyword !== '') ? searchChefs($pdo, $keyword) : getAllChefs($pdo);?>
	  <?php foreach ($getAllChefs as $row) { ?>
	  <tr>
	  	<td><?php echo e($row['chef_id']); ?></td>
	  	<td><?php echo e($row['first_name']); ?></td>
	  	<td><?php echo e($row['last_name']); ?></td>
	  	<td><?php echo e($row['specialty']); ?></td>
	  	<td><?php echo e($row['years_experience']); ?></td>
	  	<td><?php echo e($row['email']); ?></td>
	  	<td><?php echo e($row['date_added']); ?></td>
	  	<td><?php echo e($row['added_by_name']); ?></td>
	  	<td><?php echo e($row['updated_by_name']); ?></td>
	  	<td><?php echo e($row['last_updated']); ?></td>
	  	<td>
			<a href="viewclients.php?chef_id=<?php echo e($row['chef_id']); ?>">View Clients</a>
			<a href="editchef.php?chef_id=<?php echo e($row['chef_id']); ?>">Edit</a>
			<a href="deletechef.php?chef_id=<?php echo e($row['chef_id']); ?>">Delete</a>
	  	</td>
	  </tr>
	  <?php } ?>
	</table>
</body>
</html>
