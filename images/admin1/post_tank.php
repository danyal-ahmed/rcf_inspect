<?php
session_start();
$tankId = $_POST['id'];
$_SESSION['tankId'] = $tankId;

echo "Success";
?>