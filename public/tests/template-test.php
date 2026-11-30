<?php

$app = require_once __DIR__ . '/../../src/bootstrap.php';

use Webmin\Template;

$tpl = $app->template;

$data['content'] = [
           'title' => 'Hello World',
           'heading' => 'Hello World!',
           'content' => 'This is the content of the page.'
        ];
echo $tpl->render('main', $data);
