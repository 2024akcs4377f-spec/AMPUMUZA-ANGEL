<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_criminal'])) {
    include "connect.php";
    $conn = new mysqli('localhost', 'root', '', 'cps');
    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    }

    
    $stmt = $conn->prepare("INSERT INTO criminal_records (fName, lName,  phone, date, filenumber, crime, location) VALUES (?, ?, ?, ?, ?, ?, ?)");
     
        $check = $conn->prepare("SELECT id FROM criminal_records WHERE filenumber = ?");
        $check->bind_param("s", $_POST['filenumber']);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            echo "<p>ERROR: filenumber already exists!</p>";
            $check->close();
            $conn->close();
            exit();
        }
        $check->close();

        if ($stmt) {
        $stmt->bind_param("sssssss",
            $_POST['fName'],
            $_POST['lName'],
            $_POST['phone'],
            $_POST['date'],
            $_POST['filenumber'],
            $_POST['crime'],
            $_POST['location']
        );
        if ($stmt->execute()) {
             header("Location: index.php");
            exit();
        } else {
            echo "<p>Error: " . htmlspecialchars($stmt->error) . "</p>";
        }
        $stmt->close();
    } else {
        echo "<p>Error preparing statement: " . htmlspecialchars($conn->error) . "</p>";
    }
    $conn->close();
}

?>