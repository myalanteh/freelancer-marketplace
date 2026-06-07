<?php
require 'config/database.php';
include 'includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'freelancer';
    $password = $_POST['password'] ?? '';

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $hash, $role]);
        $message = 'Account created successfully. You can now login.';
    } else {
        $message = 'Please enter valid account details.';
    }
}
?>
<h1>Create Account</h1>
<?php if ($message): ?><div class="alert"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<form method="post" class="form-card">
    <label>Name</label>
    <input type="text" name="name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Role</label>
    <select name="role">
        <option value="freelancer">Freelancer</option>
        <option value="client">Client</option>
    </select>

    <label>Password</label>
    <input type="password" name="password" required>

    <button class="btn" type="submit">Register</button>
</form>
<?php include 'includes/footer.php'; ?>
