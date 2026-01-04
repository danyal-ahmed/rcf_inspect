<?php
session_start();
$div_id = $_POST['id'];
$_SESSION['div_id'] = $div_id;

echo "Success";
