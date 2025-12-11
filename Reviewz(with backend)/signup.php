<?php

session_start();

$usersFile = __DIR__ . '/users.json';

// Ensure users.json exists
if (!file_exists($usersFile)) {
    file_put_contents($usersFile, json_encode([], JSON_PRETTY_PRINT));
}

// Read users.json and return array
function read_users($file) {
    $json = @file_get_contents($file);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}

// Write users array to file
function write_users($file, $users) {
    file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // If accessed directly, redirect to signup page
    header('Location: signup.html');
    exit;
}

// Collect fields from POST
// These are the exact names expected: email, username, password
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Basic validation
if ($email === '' || $username === '' || $password === '') {
    $_SESSION['error'] = "All fields are required.";
    header('Location: signup.html');
    exit;
}

if (strlen($password) < 6) {
    $_SESSION['error'] = "Password must be at least 6 characters.";
    header('Location: signup.html');
    exit;
}

// Loading existing users
$users = read_users($usersFile);

// Checking duplicate email (case-insensitive)
foreach ($users as $u) {
    if (isset($u['email']) && strcasecmp($u['email'], $email) === 0) {
        $_SESSION['error'] = "An account with this email already exists.";
        header('Location: signup.html');
        exit;
    }
}

// Hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// Create new user record
$newUser = [
    'email' => $email,
    'username' => $username,
    'password' => $hash,
    'created_at' => date('c')
];

// Append and save
$users[] = $newUser;
write_users($usersFile, $users);

// Set session and go to profile
$_SESSION['user'] = ['email' => $email, 'username' => $username];

// Clearinng possible error
unset($_SESSION['error']);

header('Location: profile.php');
exit;
