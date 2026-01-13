<?php
require './config.php';

$table = 'invoice_tbl';
$id = 'invoice_id = ' . (int) $_GET['id'];
$redirect = './invoice.php';


$database->statusUpdate($table, $id, $redirect);
