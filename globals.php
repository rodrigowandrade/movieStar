<?php

session_start();

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER["SERVER_NAME"];
$port = $_SERVER["SERVER_PORT"];
$portStr = ($port == 80 || $port == 443) ? "" : ":$port";

$BASE_URL = $protocol . "://" . $host . $portStr . "/";