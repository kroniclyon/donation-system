<?php
session_start();
include("../config/db.php");
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit; }
$id = intval($_GET['id']);
$conn->query("DELETE FROM campaigns WHERE id=$id");
header("Location: dashboard.php");
exit;
?>
