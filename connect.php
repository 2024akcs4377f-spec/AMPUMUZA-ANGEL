<?php
    $server = "localhost";
    $user = "root";
    $pass = "";
    $db_name = "cps";
    $db_conn = new mysqli($server, $user, $pass, $db_name);

    if ($db_conn->connect_error) {
        die("Connection Error: " . $db_conn->connect_error);
    }
?>