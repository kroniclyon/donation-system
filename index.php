<?php
include("config/db.php");

// Stats for counters
$total_campaigns = $conn->query("SELECT COUNT(*) AS total FROM campaigns")->fetch_assoc()['total'];
$total_donors = $conn->query("SELECT COUNT(*) AS total FROM donors")->fetch_assoc()['total'];
$total_donations = $conn->query("SELECT SUM(amount) AS total FROM donors")->fetch_assoc()['total'] ?? 0;

// Handle donation submission
$success = $error = "";
if(isset($_POST['donate'])){
    $campaign_id = intval($_POST['campaign_id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $amount = floatval($_POST['amount']);
    $anonymous = isset($_POST['anonymous']) ? 1 : 0;

    if(!$campaign_id || !$name || !$email || !$amount || $amount <= 0){
        $error = "Please fill all fields correctly.";
    } else {
        $stmt = $conn->prepare("INSERT INTO donors (name,email,phone,amount,campaign_id,anonymous) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("sssiii",$name,$email,$phone,$amount,$campaign_id,$anonymous);
        if($stmt->execute()){
            $conn->query("UPDATE campaigns SET collected_amount = collected_amount + $amount WHERE id=$campaign_id");
            $success = "Thank you for your donation!";
        } else { $error="Donation failed. Try again."; }
    }
}

// Fetch active campaigns
$campaigns = $conn->query("SELECT * FROM campaigns WHERE status='active' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Donate | Donation System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
.card:hover { transform: translateY(-5px); transition: all 0.3s ease-in-out; }
.counter { font-size: 2rem; font-weight: bold; color:white; }
</style>
<script src="https://cdn.jsdelivr.net/npm/countup.js@2.0.8/dist/countUp.umd.js"></script>
</head>
<body class="bg-gradient-to-r from-purple-700 via-indigo-600 to-blue-500 min-h-screen">

<!-- Hero Section -->
<section class="text-center text-white py-20 relative">
    <h1 class="text-6xl font-bold mb-6">Make a Difference Today</h1>
    <p class="text-xl mb-8">Support our campaigns and help change lives across communities.</p>
    <a href="#campaigns" class="btn btn-gradient bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold px-8 py-3 rounded-lg hover:from-purple-600 hover:to-indigo-600 transition-all">View Campaigns</a>
</section>

<!-- Stats Counters -->
<section class="py-12 text-center">
    <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="counter bg-white text-success rounded-2xl p-6 shadow-lg">Total Campaigns: <span id="campaignCounter"><?php echo $total_campaigns; ?></span></div>
        <div class="counter bg-white text-success rounded-2xl p-6 shadow-lg">Total Donors: <span id="donorCounter"><?php echo $total_donors; ?></span></div>
        <div class="counter bg-white text-success rounded-2xl p-6 shadow-lg">Total Donations: ₦<span id="donationCounter"><?php echo number_format($total_donations); ?></span></div>
    </div>
</section>

<!-- Campaigns Grid -->
<section id="campaigns" class="container mx-auto px-4 pb-12">
    <?php if($error): ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
    <?php elseif($success): ?>
        <div class="alert alert-success text-center"><?php echo $success; ?></div>
    <?php endif; ?>

    <h2 class="text-4xl font-bold text-white mb-8 text-center">Active Campaigns</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php while($c = $campaigns->fetch_assoc()): 
            $percent = min(100, round(($c['collected_amount']/$c['goal_amount'])*100));
            if($percent<=25) $color='bg-red-500';
            elseif($percent<=50) $color='bg-orange-500';
            elseif($percent<=75) $color='bg-yellow-500';
            else $color='bg-green-500';
        ?>
        <div class="card rounded-2xl shadow-2xl bg-white p-6 flex flex-col justify-between">
            <h3 class="text-2xl font-bold mb-2 text-indigo-600"><?php echo htmlspecialchars($c['title']); ?></h3>
            <p class="text-gray-700 mb-4"><?php echo nl2br(htmlspecialchars($c['description'])); ?></p>
            <p class="text-gray-500 mb-2">Goal: ₦<?php echo number_format($c['goal_amount']); ?> | Collected: ₦<?php echo number_format($c['collected_amount']); ?></p>
            <div class="progress mb-4 h-4 rounded-full overflow-hidden">
                <div class="progress-bar <?php echo $color; ?>" role="progressbar" style="width: <?php echo $percent; ?>%;" aria-valuenow="<?php echo $percent; ?>" aria-valuemin="0" aria-valuemax="100"><?php echo $percent; ?>%</div>
            </div>
            <button type="button" class="btn btn-gradient bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-lg hover:from-purple-600 hover:to-indigo-600 transition-all" data-bs-toggle="modal" data-bs-target="#donateModal<?php echo $c['id']; ?>">Donate</button>
        </div>

        <!-- Donation Modal -->
        <div class="modal fade" id="donateModal<?php echo $c['id']; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-xl">
                    <div class="modal-header bg-indigo-600 text-white">
                        <h5 class="modal-title">Donate to <?php echo htmlspecialchars($c['title']); ?></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST">
                        <div class="modal-body">
                            <input type="hidden" name="campaign_id" value="<?php echo $c['id']; ?>">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Amount (₦)</label>
                                <input type="number" name="amount" step="0.01" class="form-control" required>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" name="anonymous" class="form-check-input" id="anon<?php echo $c['id']; ?>">
                                <label class="form-check-label" for="anon<?php echo $c['id']; ?>">Donate Anonymously</label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary rounded-lg" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="donate" class="btn btn-gradient bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-purple-600 hover:to-indigo-600 transition-all">Donate</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php endwhile; ?>
    </div>
</section>

<!-- Footer -->
<footer class="bg-indigo-800 text-white py-8 mt-12">
    <div class="container mx-auto text-center">
        <p>© 2026 Donation System. All rights reserved.</p>
        <div class="flex justify-center mt-4 space-x-4">
            <a href="#" class="hover:text-gray-300">Facebook</a>
            <a href="#" class="hover:text-gray-300">Twitter</a>
            <a href="#" class="hover:text-gray-300">Instagram</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Animated Counters
const campaignCounter = new CountUp('campaignCounter', <?php echo $total_campaigns; ?>);
const donorCounter = new CountUp('donorCounter', <?php echo $total_donors; ?>);
const donationCounter = new CountUp('donationCounter', <?php echo $total_donations; ?>);
campaignCounter.start(); donorCounter.start(); donationCounter.start();
</script>
</body>
</html>
