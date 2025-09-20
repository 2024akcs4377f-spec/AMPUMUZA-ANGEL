
<?php
include "connect.php";
include "add_criminal.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Criminal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add Criminal Record</h1>
    <form action="criminals.php" method="post">
        <label for="fName">First Name:</label><br>
        <input type="text" id="fName" name="fName" required><br><br>

        <label for="lName">Last Name:</label><br>
        <input type="text" id="lName" name="lName" required><br><br>

        <label for="phone">Phone:</label><br>
        <input type="text" id="phone" name="phone" required><br><br>

        <label for="date">Date:</label><br>
        <input type="date" id="date" name="date" required><br><br>

        <label for="filenumber">File Number:</label><br>
        <input type="text" id="filenumber" name="filenumber" required><br><br>

        <label for="crime">Crime:</label><br>
        <input type="text" id="crime" name="crime" required><br><br>

        <label for="location">Location:</label><br>
        <input type="text" id="location" name="location" required><br><br>
        <button type="submit" name="add_criminal">Add Criminal</button>
    </form>
</body>
</html>

