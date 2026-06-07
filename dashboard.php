<?php
require 'config/database.php';
include 'includes/header.php';

$totalJobs = $pdo->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalProposals = $pdo->query("SELECT COUNT(*) FROM proposals")->fetchColumn();

$proposals = $pdo->query("SELECT proposals.*, jobs.title, users.name AS freelancer_name
FROM proposals
JOIN jobs ON proposals.job_id = jobs.id
JOIN users ON proposals.freelancer_id = users.id
ORDER BY proposals.created_at DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Dashboard</h1>
<section class="stats">
    <div class="stat"><strong><?= $totalJobs ?></strong><span>Jobs</span></div>
    <div class="stat"><strong><?= $totalUsers ?></strong><span>Users</span></div>
    <div class="stat"><strong><?= $totalProposals ?></strong><span>Proposals</span></div>
</section>

<h2>Recent Proposals</h2>
<table>
    <thead>
        <tr>
            <th>Job</th>
            <th>Freelancer</th>
            <th>Bid</th>
            <th>Days</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($proposals as $proposal): ?>
        <tr>
            <td><?= htmlspecialchars($proposal['title']) ?></td>
            <td><?= htmlspecialchars($proposal['freelancer_name']) ?></td>
            <td>$<?= number_format($proposal['bid_amount'], 2) ?></td>
            <td><?= (int)$proposal['delivery_days'] ?></td>
            <td><?= htmlspecialchars($proposal['status']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php include 'includes/footer.php'; ?>
