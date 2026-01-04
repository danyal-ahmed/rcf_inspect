<?php
session_start();

$role_id = $_POST['id'];
$_SESSION['role_id'] = $role_id;

echo "Success";
