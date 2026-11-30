<?php

$app = require_once __DIR__ . '/../../src/bootstrap.php';

use Webmin\Template;
use Webmin\User;
use Webmin\Database;

$tpl = $app->template;

// redirect to login page if not logged in
$user = new User();
if (!$user->isLoggedIn()) {
    header("Location: /user/login.php");
    exit();
}

$data = ['form' => [
    'action' => htmlspecialchars($_SERVER["PHP_SELF"])],
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $db = $app->db;
    $user = new User($db);

    // Process form submission
    $user->password = trim($_POST['password'] ?? '');

    // Validate inputs
    $user->validatePassword();
    // return form data and errors to template
    $data['form'] = array_merge($data['form'], [
        'password' => $user->password,
        'passwordErr' => $user->passwordErr,
        'passwordInvalid' => !empty($user->passwordErr) ? 'true' : 'false',
    ]);

    // If no errors, proceed with password reset logic (e.g., update in database)
    if (empty($user->passwordErr)) {
        $userData = $user->getSessionUser();
        $user->updatePassword($userData['user_id'], $user->password);

        // Redirect to account page after successful password reset
        header("Location: /user/account.php");
        exit();
    }
}

echo $tpl->render('user/reset-password', $data);
