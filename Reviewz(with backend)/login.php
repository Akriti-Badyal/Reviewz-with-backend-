<?php

session_start();

$usersFile = __DIR__ . '/users.json';


if (!file_exists($usersFile)) {
    file_put_contents($usersFile, json_encode([], JSON_PRETTY_PRINT));
}

function read_users($file) {
    $json = @file_get_contents($file);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

// Expecting POST fields: email, password
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($email === '' || $password === '') {
    $_SESSION['error'] = "Please provide both email and password.";
    header('Location: login.html');
    exit;
}

$users = read_users($usersFile);

// Finding user by email
$found = null;
foreach ($users as $u) {
    if (isset($u['email']) && strcasecmp($u['email'], $email) === 0) {
        $found = $u;
        break;
    }
}

if (!$found) {
    $_SESSION['error'] = "No account found with that email.";
    header('Location: login.html');
    exit;
}

// Verify password
if (!isset($found['password']) || !password_verify($password, $found['password'])) {
    $_SESSION['error'] = "Incorrect password.";
    header('Location: login.html');
    exit;
}

// Successful login
$_SESSION['user'] = ['email' => $found['email'], 'username' => $found['username']];
unset($_SESSION['error']);
header('Location: profile.php');
exit;
