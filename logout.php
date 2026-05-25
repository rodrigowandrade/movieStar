<?php
require_once("globals.php");
require_once("db.php");
require_once(__DIR__ . "/templates/header.php");
require_once("dao/UserDAO.php");


$userDao = new UserDAO($conn, $BASE_URL);
$userDao->destroyToken(); 