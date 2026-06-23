<?php
session_start();
$lang = $_GET['lang'] ?? 'en';
$_SESSION['lang'] = $lang;
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
