<?php
require './config.php';

$table = 'invoice_tbl';
$id = 'invoice_id = ' . (int) $_GET['id'];
$redirect = './invoice.php';


$database->delete($table, $id, $redirect);
