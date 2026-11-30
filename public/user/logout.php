<?php

$app = require_once __DIR__ . '/../../src/bootstrap.php';

use Webmin\User;

$user = new User();
if ($user->isLoggedIn()) {
    $user->logout();
}
header("Location: /user/login.php");
exit();
