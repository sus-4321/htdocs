<?php
session_start();
if (!isset($_SESSION["sAccount"]))
     header("location: login.php");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
<p>