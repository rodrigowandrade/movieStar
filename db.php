<?php


$host = "db";
$dbname = "moviestar";
$user = "root";
$pass = "root";

$conn= new PDO ("mysql:host=$host;port=3306;dbname=$dbname", $user, $pass);

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);