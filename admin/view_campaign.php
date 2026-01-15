<?php
session_start();
include("../config/db.php");
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit; }
$id=intval($_GET['id']);
$campaign=$conn->query("SELECT * FROM campaigns WHERE id=$id")->fetch_assoc();
if(!$campaign){ die("Campaign not found."); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Campaign</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-purple-700 via-indigo-600 to-blue-500 min-h-screen flex items-center justify-center">
<div class="card shadow-2xl p-8 rounded-2xl w-full max-w-3xl bg-white">
<h2 class="text-3xl font-bold text-center text-gray-700 mb-6"><?php echo htmlspecialchars($campaign['title']); ?></h2>
<p class="text-gray-700 mb-4"><?php echo nl2br(htmlspecialchars($campaign['description'])); ?></p>
<div class="flex justify-between">
    <div>
        <p class="text-indigo-600 font-bold">Goal: ₦<?php echo number_format($campaign['goal_amount']); ?></p>
        <p class="text-green-600 font-bold">Collected: ₦<?php echo number_format($campaign['collected_amount']); ?></p>
    </div>
    <span class="badge bg-<?php echo $campaign['status']=="active"?"success":"secondary"; ?>"><?php echo ucfirst($campaign['status']); ?></span>
</div>
<a href="dashboard.php" class="btn btn-secondary mt-4">Back</a>
</div>
</body>
</html>
