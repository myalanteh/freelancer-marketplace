<?php
require 'config/database.php';
include 'includes/header.php';

$stmt = $pdo->query("SELECT jobs.*, users.name AS client_name FROM jobs JOIN users ON jobs.client_id = users.id ORDER BY jobs.created_at DESC");
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Available Jobs</h1>
<div class="job-list">
<?php foreach ($jobs as $job): ?>
    <div class="job-card">
        <h2><?= htmlspecialchars($job['title']) ?></h2>
        <p><?= htmlspecialchars($job['description']) ?></p>
        <p><strong>Budget:</strong> $<?= number_format($job['budget'], 2) ?></p>
        <p><strong>Skills:</strong> <?= htmlspecialchars($job['skills']) ?></p>
        <p><strong>Client:</strong> <?= htmlspecialchars($job['client_name']) ?></p>
        <a class="btn small" href="proposal.php?job_id=<?= $job['id'] ?>">Submit Proposal</a>
    </div>
<?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>
