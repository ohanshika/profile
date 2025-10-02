<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=my_db;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>