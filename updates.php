<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['filenumber'])) {
	$fName = $_POST['fName'];
	$lName = $_POST['lName'];
	$phone = $_POST['phone'];
	$date = $_POST['date'];
	$filenumber = $_POST['filenumber'];
    $crime = $_POST['crime'];
    $location = $_POST['location'];
	$stmt = $db_conn->prepare("UPDATE criminal_records SET fName=?, lName=?, phone=?, date=?, filenumber=?, crime=?, location=? WHERE filenumber=?");
	$stmt->bind_param("ssssssss", $fName, $lName, $phone, $date, $filenumber, $crime, $location, $filenumber);
	if ($stmt->execute()) {
		header("Location: index.php?updated=1");
		exit();
	} else {
		echo "<p>Error updating staff: " . htmlspecialchars($stmt->error) . "</p>";
	}
	$stmt->close();
	$db_conn->close();
} elseif (isset($_GET['filenumber'])) {
	$filenumber = $_GET['filenumber'];
	$stmt = $db_conn->prepare("SELECT fName, lName, phone, date, filenumber, crime, location FROM criminal_records WHERE filenumber=?");
	$stmt->bind_param("s", $filenumber);
	$stmt->execute();
	$stmt->bind_result($fName, $lName, $phone,  $date, $filenumber, $crime, $location);
	if ($stmt->fetch()):
        else:
		echo '<p>Staff member not found.</p>';
	endif;
	$stmt->close();
	$db_conn->close();
}
?>