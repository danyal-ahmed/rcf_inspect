<?php
session_start();
$sales_area_id = $_POST['id'];
$_SESSION['sales_area_id'] = $sales_area_id;

echo "Success";
