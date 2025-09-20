
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['filenumber'])) {
	include 'connect.php';
	$filenumber = $_POST['filenumber'];
	$stmt = $db_conn->prepare("DELETE FROM criminal_records WHERE filenumber = ?");
	$stmt->bind_param("s", $filenumber);
	if ($stmt->execute()) {
		header("Location: index.php?deleted=1");
		exit();
	} else {
		echo "<p>Error deleting staff: " . htmlspecialchars($stmt->error) . "</p>";
	}
	$stmt->close();
	$db_conn->close();
} else {
	header("Location: index.php");
	exit();
}
?>
