<?php
session_start();
$division_id = $_POST['id'];
$_SESSION['division_id'] = $division_id;

echo "Success";
