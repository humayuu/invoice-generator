<?php
require './Auth.php';

$host = 'localhost';
$dbName = 'invoice_generator_db';
$user = 'root';
$password = '';


$database = new Auth($host, $dbName, $user, $password);
