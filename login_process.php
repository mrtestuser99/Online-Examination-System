<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$role = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'student';
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$stmt = $conn->prepare('SELECT id, username, password, role FROM students WHERE username = ? AND role = ? LIMIT 1');
$stmt->bind_param('ss', $username, $role);
$stmt->execute();
$account = $stmt->get_result()->fetch_assoc();
$stmt->close();

$valid = false;
if ($account) {
    $stored = (string)$account['password'];
    $valid = password_verify($password, $stored) || hash_equals($stored, $password);
    if ($valid && !password_get_info($stored)['algo']) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $update = $conn->prepare('UPDATE students SET password = ? WHERE id = ?');
        $update->bind_param('si', $newHash, $account['id']);
        $update->execute();
        $update->close();
    }
}

if (!$valid) {
    header('Location: index.php?error=' . rawurlencode('The username or password is incorrect.') . '&role=' . $role);
    exit;
}

session_regenerate_id(true);
unset($_SESSION['student_id'], $_SESSION['admin_id']);
if ($role === 'admin') {
    $_SESSION['admin_id'] = (int)$account['id'];
    $_SESSION['admin_username'] = $account['username'];
    header('Location: admin_dashboard.php');
} else {
    $_SESSION['student_id'] = (int)$account['id'];
    $_SESSION['username'] = $account['username'];
    header('Location: exams.php');
}
exit;
