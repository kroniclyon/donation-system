<?php
session_start();
include("../config/db.php");

// Redirect if not logged in
if(!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

// Stats
$total_campaigns = $conn->query("SELECT COUNT(*) AS total FROM campaigns")->fetch_assoc()['total'];
$total_donations = $conn->query("SELECT SUM(amount) AS total FROM donors")->fetch_assoc()['total'] ?? 0;
$total_donors = $conn->query("SELECT COUNT(*) AS total FROM donors")->fetch_assoc()['total'];

// Campaigns
$campaigns = $conn->query("SELECT * FROM campaigns ORDER BY created_at DESC");

// Donors
$donors = $conn->query("SELECT donors.*, campaigns.title AS campaign_title 
                        FROM donors 
                        LEFT JOIN campaigns ON donors.campaign_id = campaigns.id 
                        ORDER BY donated_at DESC LIMIT 20");

// Chart Data
$chart_labels = [];
$chart_amounts = [];
$result = $conn->query("SELECT title, SUM(collected_amount) AS total FROM campaigns GROUP BY id");
while($r = $result->fetch_assoc()){
    $chart_labels[] = $r['title'];
    $chart_amounts[] = $r['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Donation System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
.card:hover { transform: translateY(-5px); transition: all 0.3s ease-in-out; }
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gradient-to-r from-purple-700 via-indigo-600 to-blue-500 min-h-screen">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-transparent px-6 py-4 backdrop-blur-md">
    <a class="navbar-brand text-white font-bold text-xl" href="#">Donation Admin</a>
    <div class="ms-auto">
        <span class="text-white mr-4">Hello, <?php echo $_SESSION['admin']; ?></span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-8">

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="card shadow-lg p-6 rounded-xl bg-white text-center">
            <h5 class="text-gray-600 font-semibold mb-2">Total Campaigns</h5>
            <h2 class="text-3xl font-bold text-indigo-600"><?php echo $total_campaigns; ?></h2>
        </div>
        <div class="card shadow-lg p-6 rounded-xl bg-white text-center">
            <h5 class="text-gray-600 font-semibold mb-2">Total Donations</h5>
            <h2 class="text-3xl font-bold text-green-600">₦<?php echo number_format($total_donations,2); ?></h2>
        </div>
        <div class="card shadow-lg p-6 rounded-xl bg-white text-center">
            <h5 class="text-gray-600 font-semibold mb-2">Total Donors</h5>
            <h2 class="text-3xl font-bold text-purple-600"><?php echo $total_donors; ?></h2>
        </div>
    </div>

    <!-- Campaigns Table -->
    <div class="card shadow-lg p-4 rounded-xl bg-white backdrop-blur-md mb-8">
        <div class="d-flex justify-content-between mb-4">
            <h4 class="font-bold text-gray-700">Campaigns</h4>
            <a href="add_campaign.php" class="btn btn-gradient bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold hover:from-purple-600 hover:to-indigo-600 transition-all">Add Campaign</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Goal</th>
                        <th>Collected</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row=$campaigns->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td>₦<?php echo number_format($row['goal_amount']); ?></td>
                        <td>₦<?php echo number_format($row['collected_amount']); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $row['status']=='active'?'success':'secondary'; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date("d M Y",strtotime($row['created_at'])); ?></td>
                        <td>
                            <a href="edit_campaign.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete_campaign.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this campaign?')">Delete</a>
                            <a href="../index.php#campaign<?php echo $row['id']; ?>" class="btn btn-sm btn-info text-white">View</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Donors Table -->
    <div class="card shadow-lg p-4 rounded-xl bg-white backdrop-blur-md mb-8">
        <h4 class="font-bold text-gray-700 mb-4">Recent Donors</h4>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Amount</th>
                        <th>Campaign</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($d=$donors->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $d['id']; ?></td>
                        <td><?php echo htmlspecialchars($d['name']); ?></td>
                        <td><?php echo htmlspecialchars($d['email']); ?></td>
                        <td><?php echo htmlspecialchars($d['phone']); ?></td>
                        <td>₦<?php echo number_format($d['amount'],2); ?></td>
                        <td><?php echo htmlspecialchars($d['campaign_title']); ?></td>
                        <td><?php echo date("d M Y",strtotime($d['donated_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if($donors->num_rows==0): ?>
                        <tr><td colspan="7" class="text-center text-gray-500">No donors yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Donations Chart -->
    <div class="card shadow-lg p-4 rounded-xl bg-white backdrop-blur-md mb-12">
        <h4 class="font-bold text-gray-700 mb-4">Donations by Campaign</h4>
        <canvas id="donationChart" class="w-full h-64"></canvas>
    </div>

</div>

<script>
const ctx = document.getElementById('donationChart').getContext('2d');
const data = {
    labels: [<?php echo "'" . implode("','",$chart_labels) . "'"; ?>],
    datasets: [{
        label: 'Total Donations (₦)',
        data: [<?php echo implode(",",$chart_amounts); ?>],
        backgroundColor: 'rgba(79,70,229,0.7)',
        borderColor: 'rgba(79,70,229,1)',
        borderWidth: 1,
        borderRadius: 6
    }]
};
new Chart(ctx, { type:'bar', data:data, options:{responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} } });
</script>

</body>
</html>
