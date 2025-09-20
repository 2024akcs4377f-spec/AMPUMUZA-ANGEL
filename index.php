<?php
include "connect.php";
$result = $db_conn->query("SELECT fName, lName, phone, date, filenumber, crime, location FROM criminal_records");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KITALYA PRISONS</title>
	<link rel="stylesheet" href="style.css">
</head>

<body>
	<h1>KITALYA PRISONS CRIMINAL RECORDS </h1>
	<table>
		<tr>
			<th>First Name</th>
            <th>Last Name</th>
			<th>Phone</th>
			<th>Date</th>
			<th>Filenumber</th>
			<th>Crime</th>
			<th>Location</th>
			<th></th>
		</tr>
		<?php if ($result && $result->num_rows > 0): ?>
			<?php while ($row = $result->fetch_assoc()): ?>
				<tr>
					<td><?php echo htmlspecialchars($row['fName']); ?></td>
					<td><?php echo htmlspecialchars($row['lName']); ?></td>
					<td><?php echo htmlspecialchars($row['phone']); ?></td>
					<td><?php echo htmlspecialchars($row['date']); ?></td>
					<td><?php echo htmlspecialchars($row['filenumber']); ?></td>
					<td><?php echo htmlspecialchars($row['crime']); ?></td>
					<td><?php echo htmlspecialchars($row['location']); ?></td>
					<td>
						<form action="update.php" method="get" style="display:inline;">
							<input type="hidden" name="filenumber" value="<?php echo htmlspecialchars($row['filenumber']); ?>">
							<button type="submit">Update</button>
						</form>
						<form action="delete.php" method="post" style="display:inline;">
							<input type="hidden" name="filenumber" value="<?php echo htmlspecialchars($row['filenumber']); ?>">
							<button type="submit">Delete</button>
						</form>
					</td>
				</tr>
				
			<?php endwhile; ?>
		<?php else: ?>
			<tr><td>EMPTY CRIMINAL LIST.</td></tr>
		<?php endif; ?>
	</table>
	<form action="criminals.php" method="get" style="margin-bottom: 15px;">
		<button type="submit">Add Criminal </button>
	</form>
</body>
</html>
