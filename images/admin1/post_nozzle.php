<?php
session_start();
$nozzleId = $_POST['id'];
$_SESSION['nozzleId'] = $nozzleId;

echo "Success";
?>