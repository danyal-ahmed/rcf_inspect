<?php
require_once 'vendor/autoload.php';

require_once 'admin/PHPMailer/src/PHPMailer.php';
require_once 'admin/PHPMailer/src/SMTP.php';
require_once 'admin/PHPMailer/src/Exception.php';

$email = new PHPMailer\PHPMailer\PHPMailer(true);


$to = 'Tests10@psopk.com';
$email->IsSMTP();
$email->Timeout = 30;
$email->SMTPAuth = false;
//$email->SMTPSecure = 'ssl';

$email->SMTPDebug = 2;
$email->Debugoutput = 'html';                             // Enable verbose debug output

// $email->Host = "172.16.28.6";
// $email->Port = 25;
// $email->Username = "retail.inspection@psopk.com";
// $email->Password = "standardss";
 
//$email->Host = "172.16.4.37";
$email->Host = "172.16.4.37";
$email->Port = 25;
$email->Username = "retail.inspection@psopk.com";
$email->Password = "standardss";

$email->SetFrom('retail.inspection@psopk.com', 'Retail Inspection'); //Name is optional
$email->Subject   = 'General Inspection Report';
$email->Body      = 'Test email body';
$email->AddAddress( $to );


$email->SMTPOptions = array(
    'ssl' => array(
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true
    )
);


if($email->Send()){
	echo "<script>alert('Mail Sent');</script>";
	echo "<script>window.close();</script>";
} else{ 
	echo "Mail Failed";
}



?>