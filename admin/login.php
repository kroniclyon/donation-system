<?php
session_start();
include("../config/db.php");

$error = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $admin = $result->fetch_assoc();
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin'] = $admin['username'];
                $_SESSION['admin_id'] = $admin['id'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Admin not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login | Donation System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
function validateLogin() {
    const username = document.forms["loginForm"]["username"].value.trim();
    const password = document.forms["loginForm"]["password"].value.trim();
    if (!username || !password) {
        alert("All fields are required!");
        return false;
    }
    return true;
}
</script>
</head>
<body class="bg-gradient-to-r from-purple-700 via-indigo-600 to-blue-500 min-h-screen flex items-center justify-center">

<div class="card shadow-2xl p-8 rounded-2xl w-full max-w-md bg-white backdrop-blur-lg">
    <h2 class="text-4xl font-bold text-center text-gray-700 mb-6">Admin Login</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form name="loginForm" method="POST" onsubmit="return validateLogin()">
        <div class="mb-4">
            <label class="block mb-2 font-semibold text-gray-600">Username</label>
            <input type="text" name="username" class="form-control rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-400 w-full" placeholder="Enter username">
        </div>
        <div class="mb-4">
            <label class="block mb-2 font-semibold text-gray-600">Password</label>
            <input type="password" name="password" class="form-control rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-400 w-full" placeholder="Enter password">
        </div>
        <button type="submit" name="login" class="btn btn-gradient w-full py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-lg hover:from-purple-600 hover:to-indigo-600 transition-all">Login</button>
    </form>

    <p class="mt-4 text-center text-gray-500">
        Don't have an account? <a href="register.php" class="text-indigo-600 font-semibold">Register here</a>
    </p>
</div>
</body>
</html>
