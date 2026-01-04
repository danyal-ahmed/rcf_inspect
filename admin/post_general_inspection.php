<?php
session_start();

$_SESSION['id']=$_POST['id'];
$_SESSION['station']=$_POST['station'];
$_SESSION['outlet_code']=$_POST['outlet_code'];
$_SESSION['division']=$_POST['division'];
$_SESSION['sales_area']=$_POST['sales_area'];
$_SESSION['date']=$_POST['date'];
$_SESSION['time']=$_POST['time'];
$_SESSION['station_type']=$_POST['station_type'];
$_SESSION['outlet_category']=$_POST['outlet_category'];
$_SESSION['inspected_by']=$_POST['inspected_by'];

