<?php
$host = "database-1.cs49ca45dmit.us-east-1.rds.amazonaws.com";
$username = "admin";
$password = "E4Kxvk4TPuRDN8W";
$database = "week_4_schema";
$pdo = new PDO("mysql:host=".$host.";dbname=".$database,
$username, $password);
?>