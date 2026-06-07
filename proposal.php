<?php
require 'config/database.php';
include 'includes/header.php';

$jobId = (int)($_GET['job_id'] ?? 0);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $coverLetter = trim($_POST['cover_letter'] ?? '');
    $bidAmount = (float)($_POST['bid_amount'] ?? 0);
    $deliveryDays = (int)($_POST['delivery_days'] ?? 0);

    if ($jobId && $coverLetter && $bidAmount > 0 && $deliveryDays > 0) {
        $freelancerId = $_SESSION['user_id'] ?? 2;
        $stmt = $pdo->prepare("INSERT INTO proposals (job_id, freelancer_id, cover_letter, bid_amount, delivery_days) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$jobId, $freelancerId, $coverLetter, $bidAmount, $deliveryDays]);
        $message = 'Proposal submitted successfully.';
    } else {
        $message = 'Please complete all fields.';
    }
}
?>
<h1>Submit Proposal</h1>
<?php if ($message): ?><div class="alert"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<form method="post" class="form-card">
    <label>Cover Letter</label>
    <textarea name="cover_letter" required></textarea>

    <label>Bid Amount</label>
    <input type="number" step="0.01" name="bid_amount" required>

    <label>Delivery Days</label>
    <input type="number" name="delivery_days" required>

    <button class="btn" type="submit">Submit Proposal</button>
</form>
<?php include 'includes/footer.php'; ?>
