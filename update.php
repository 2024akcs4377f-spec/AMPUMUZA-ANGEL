<?php
include "updates.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Update criminal record</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<h1>Update Criminal Record </h1>
	<form action="update.php" method="post">
		<!-- <input type="hidden" name="filenumber" value="<?php echo htmlspecialchars($filenumber); ?>"> -->
		<label for="fName">First Name:</label><br>
		<input type="text" id="fName" name="fName" value="<?php echo htmlspecialchars($fName); ?>" required><br><br>
		<label for="lName">Last Name:</label><br>
		<input type="text" id="lName" name="lName" value="<?php echo htmlspecialchars($lName); ?>" required><br><br>
		<label for="phone">Phone:</label><br>
		<input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required><br><br>
		<label for="date">date:</label><br>
		<input type="date" id="date" name="date" value="<?php echo htmlspecialchars($date); ?>" required><br><br>
		<label for="filenumber">filenumber:</label><br>
		<input type="text" id="filenumber" name="filenumber" value="<?php echo htmlspecialchars($filenumber); ?>" required><br><br>
		<label for="crime">Crime:</label><br>
		<input type="text" id="crime" name="crime" value="<?php echo htmlspecialchars($crime); ?>" required><br><br>
		<label for="location">location:</label><br>
		<input type="location" id="location" name="location" value="<?php echo htmlspecialchars($location); ?>" required><br><br>
		<button type="submit">Update Record</button>
	</form>
</body>
</html>

