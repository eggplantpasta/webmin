<?php

use Webmin\Session;

$app = require_once __DIR__ . '/../../src/bootstrap.php';

$session = new Session();

if (!$session->isLoggedIn()) {
    header('Location: /user/login.php');
    exit();
}

$data['user'] = $session->getUser();

echo $app->template->render('user/account', $data);
