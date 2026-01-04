<?php
session_start();
$stationId = $_POST['id'];
$_SESSION['stationId'] = $stationId;

echo "Success";
?>