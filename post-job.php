<?php
require 'config/database.php';
include 'includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $budget = (float)($_POST['budget'] ?? 0);
    $skills = trim($_POST['skills'] ?? '');

    if ($title && $description && $budget > 0) {
        $clientId = $_SESSION['user_id'] ?? 1;
        $stmt = $pdo->prepare("INSERT INTO jobs (client_id, title, description, budget, skills) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$clientId, $title, $description, $budget, $skills]);
        $message = 'Job posted successfully.';
    } else {
        $message = 'Please complete all required fields.';
    }
}
?>
<h1>Post a Job</h1>
<?php if ($message): ?><div class="alert"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<form method="post" class="form-card">
    <label>Job Title</label>
    <input type="text" name="title" required>

    <label>Description</label>
    <textarea name="description" required></textarea>

    <label>Budget</label>
    <input type="number" step="0.01" name="budget" required>

    <label>Required Skills</label>
    <input type="text" name="skills" placeholder="PHP, WordPress, MySQL">

    <button class="btn" type="submit">Publish Job</button>
</form>
<?php include 'includes/footer.php'; ?>
