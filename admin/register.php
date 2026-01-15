<?php
include("../config/db.php");

$success = $error = "";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    // Server-side validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Check if username/email exists
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username=? OR email=?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Username or email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO admins (username,email,password) VALUES (?,?,?)");
            $insert->bind_param("sss", $username, $email, $hashed);

            if ($insert->execute()) {
                $success = "Admin registered successfully! <a href='login.php'>Login here</a>.";
            } else {
                $error = "Registration failed, please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register Admin | Donation System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
function validateForm() {
    const username = document.forms["regForm"]["username"].value.trim();
    const email = document.forms["regForm"]["email"].value.trim();
    const password = document.forms["regForm"]["password"].value;
    const confirm = document.forms["regForm"]["confirm"].value;

    if (!username || !email || !password || !confirm) {
        alert("All fields are required!");
        return false;
    }
    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!email.match(emailPattern)) {
        alert("Invalid email format!");
        return false;
    }
    if (password !== confirm) {
        alert("Passwords do not match!");
        return false;
    }
    if (password.length < 6) {
        alert("Password must be at least 6 characters!");
        return false;
    }
    return true;
}
</script>
</head>
<body class="bg-gradient-to-r from-indigo-500 to-purple-600 min-h-screen flex items-center justify-center">

<div class="card shadow-lg p-8 rounded-xl w-full max-w-md bg-white">
    <h2 class="text-3xl font-bold text-center text-gray-700 mb-6">Create Admin Account</h2>

    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php elseif($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form name="regForm" method="POST" onsubmit="return validateForm()">
        <div class="mb-4">
            <label class="block mb-2 text-gray-600 font-semibold">Username</label>
            <input type="text" name="username" class="form-control rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-400 w-full" placeholder="Enter username">
        </div>
        <div class="mb-4">
            <label class="block mb-2 text-gray-600 font-semibold">Email</label>
            <input type="email" name="email" class="form-control rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-400 w-full" placeholder="Enter email">
        </div>
        <div class="mb-4">
            <label class="block mb-2 text-gray-600 font-semibold">Password</label>
            <input type="password" name="password" class="form-control rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-400 w-full" placeholder="Enter password">
        </div>
        <div class="mb-4">
            <label class="block mb-2 text-gray-600 font-semibold">Confirm Password</label>
            <input type="password" name="confirm" class="form-control rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-400 w-full" placeholder="Confirm password">
        </div>
        <button type="submit" name="register" class="btn btn-gradient w-full py-2 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-bold rounded-lg hover:from-purple-600 hover:to-indigo-500 transition-all">Register</button>
    </form>

    <p class="mt-4 text-center text-gray-500">
        Already have an account? <a href="login.php" class="text-indigo-600 font-semibold">Login here</a>
    </p>
</div>

</body>
</html>
