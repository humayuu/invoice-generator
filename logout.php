<?php
require './config.php';
$database->checkUser('./login.php');

$database->logout('login.php');