<?php
session_start();
include("../config/db.php");

// Redirect if not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Get campaign ID from URL
$id = intval($_GET['id'] ?? 0);

// Fetch campaign
$result = $conn->query("SELECT * FROM campaigns WHERE id=$id");
$campaign = $result->fetch_assoc();
if (!$campaign) { die("Campaign not found."); }

$success = $error = "";

// Handle form submission
if (isset($_POST['update'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $goal = floatval($_POST['goal_amount']);
    $status = $_POST['status'];

    if ($title == "" || $description == "" || $goal <= 0) {
        $error = "All fields are required and goal must be greater than 0.";
    } else {
        $stmt = $conn->prepare("UPDATE campaigns SET title=?, description=?, goal_amount=?, status=? WHERE id=?");
        $stmt->bind_param("ssdsi", $title, $description, $goal, $status, $id);
        if ($stmt->execute()) {
            $success = "Campaign updated successfully!";
            // Refresh data
            $campaign = $conn->query("SELECT * FROM campaigns WHERE id=$id")->fetch_assoc();
        } else {
            $error = "Error updating campaign.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Campaign | Donation System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
function validateForm(){
    const title = document.forms["editForm"]["title"].value.trim();
    const desc = document.forms["editForm"]["description"].value.trim();
    const goal = parseFloat(document.forms["editForm"]["goal_amount"].value);
    if(!title || !desc || isNaN(goal) || goal <= 0){
        alert("Please fill all fields correctly and set a valid goal.");
        return false;
    }
    return true;
}
</script>
</head>
<body class="bg-gradient-to-r from-purple-700 via-indigo-600 to-blue-500 min-h-screen flex items-center justify-center">

<div class="card shadow-2xl p-8 rounded-2xl w-full max-w-2xl bg-white">
    <h2 class="text-3xl font-bold text-center text-gray-700 mb-6">Edit Campaign</h2>

    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php elseif($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form name="editForm" method="POST" onsubmit="return validateForm()">
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Campaign Title</label>
            <input type="text" name="title" class="form-control rounded-lg" value="<?php echo htmlspecialchars($campaign['title']); ?>">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Description</label>
            <textarea name="description" rows="4" class="form-control rounded-lg"><?php echo htmlspecialchars($campaign['description']); ?></textarea>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Goal Amount (₦)</label>
            <input type="number" name="goal_amount" step="0.01" class="form-control rounded-lg" value="<?php echo $campaign['goal_amount']; ?>">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Status</label>
            <select name="status" class="form-select rounded-lg">
                <option value="active" <?php if($campaign['status']=="active") echo "selected"; ?>>Active</option>
                <option value="completed" <?php if($campaign['status']=="completed") echo "selected"; ?>>Completed</option>
            </select>
        </div>
        <div class="flex justify-between">
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
            <button type="submit" name="update" class="btn btn-gradient bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-lg hover:from-purple-600 hover:to-indigo-600 transition-all">Update Campaign</button>
        </div>
    </form>
</div>
</body>
</html>
