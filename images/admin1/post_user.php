<?php
session_start();
$userId = $_POST['id'];
$_SESSION['userId'] = $userId;

echo "Success";
?>