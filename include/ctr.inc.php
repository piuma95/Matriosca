<?php 
session_start();
if (!$_SESSION['sid']) { header('Location:index.php'); exit(); }
?>