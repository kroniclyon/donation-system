<?php
session_start();
include("../config/db.php");
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

$success = $error = "";
if (isset($_POST['save'])) {
    $title = trim($_POST['title']);
    $desc  = trim($_POST['description']);
    $goal  = floatval($_POST['goal_amount']);

    if ($title=="" || $desc=="" || $goal<=0) {
        $error = "All fields are required and goal must be positive.";
    } else {
        $stmt = $conn->prepare("INSERT INTO campaigns (title, description, goal_amount) VALUES (?,?,?)");
        $stmt->bind_param("ssd",$title,$desc,$goal);
        if($stmt->execute()){
            $success = "Campaign added successfully!";
        } else { $error = "Error saving campaign."; }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Campaign | Donation System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-700 via-indigo-600 to-purple-700 min-h-screen flex items-center justify-center">
<div class="card shadow-2xl p-8 rounded-2xl w-full max-w-2xl bg-white">
    <h2 class="text-3xl font-bold text-center text-gray-700 mb-6">Add New Campaign</h2>
    <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
    <form method="POST" onsubmit="return validateForm()">
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Campaign Title</label>
            <input type="text" name="title" class="form-control rounded-lg" placeholder="Enter campaign title">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Description</label>
            <textarea name="description" rows="4" class="form-control rounded-lg" placeholder="Describe the campaign"></textarea>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Goal Amount (₦)</label>
            <input type="number" name="goal_amount" step="0.01" class="form-control rounded-lg" placeholder="e.g. 50000">
        </div>
        <div class="flex justify-between">
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
            <button type="submit" name="save" class="btn btn-gradient bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-lg hover:from-purple-600 hover:to-indigo-600">Save Campaign</button>
        </div>
    </form>
</div>
<script>
function validateForm(){
    let t=document.forms[0]["title"].value.trim();
    let d=document.forms[0]["description"].value.trim();
    let g=parseFloat(document.forms[0]["goal_amount"].value);
    if(!t||!d||isNaN(g)||g<=0){ alert("Please fill all fields correctly."); return false;}
    return true;
}
</script>
</body>
</html>
