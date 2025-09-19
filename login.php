<?php
session_start();

$users = [
    1 => ['id' => 1, 'email' => 'panimdim@gmail.com', 'password' => 'pass123', 'name' => 'Mark'],
    2 => ['id' => 2, 'email' => 'hasim@gmail.com', 'password' => 'secret', 'name' => 'Hasim'],
];

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$loggedInUser = null;
foreach ($users as $user) {
    if ($user['email'] === $email && $user['password'] === $password) {
        $loggedInUser = $user;
        break;
    }
}

if ($loggedInUser) {
    $_SESSION['user'] = $loggedInUser;

    header('Location: profile.php?user=' . $loggedInUser['id']);
    exit;
} else {
    header('Location: index.php?error=Invalid credentials');
    exit;
}
