<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $department = trim($_POST['department'] ?? null);

   
    if ($name === '' || $email === '') {
        header('Location: index.php');
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO students (name, email, department) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $name, $email, $department);
    $ok = $stmt->execute();
    $stmt->close();

    header('Location: index.php');
    exit;
}

exit;
?>
