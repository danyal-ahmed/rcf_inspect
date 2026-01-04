<?php
session_start();
$van_id = $_POST['id'];
$_SESSION['van_id'] = $van_id;

echo "Success";
