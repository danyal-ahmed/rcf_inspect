<?php
session_start();
$editStationId = $_POST['id'];
$_SESSION['editStationId'] = $editStationId;

echo "Success";
?>