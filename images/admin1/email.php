<html>
<head>
<title>PHPMailer - Mail() basic test</title>
</head>
<body >

<?php
//ini_set("smtp_port","25");
$body = "You have been successfully registered for this Program.";

$to="talal.haider@exdnow.com";
$subject="ACCA End User Training";
$from = "Academy@exdnow.com";	
$header = "From: ".$from;

if(mail($to,$subject,$body,$header)){
	echo "success";
}
else{
	echo "Failed";
}

/*
 require 'PhpMailer/class.phpmailer.php';

//Create a new PHPMailer instance
    $mail = new PHPMailer;   
    $mail->isSMTP();
// change this to 0 if the site is going live
    $mail->SMTPDebug = 2;
    $mail->Debugoutput = 'html';
    $mail->Host = 'smtp.gmail.com';
    $mail->Port = 587;
    $mail->SMTPSecure = 'tls';

 //use SMTP authentication
    $mail->SMTPAuth = true;
//Username to use for SMTP authentication
    $mail->Username = "xxxxxx@gmail.com";
    $mail->Password = "******";
    $mail->setFrom('xxx@ww.com', 'Somebody');
    $mail->addReplyTo('xxx@ww.com', 'Somebody');
    $mail->addAddress('xxx@ww.com', 'Somebody');
    $mail->Subject = 'New contact from somebody';
    // $message is gotten from the form
    $mail->msgHTML($message);
$mail->AltBody = $filteredmessage;
    if (!$mail->send()) {
        echo "We are extremely sorry to inform you that your message
could not be delivered,please try again.";
    } else {
        echo "Your message was successfully delivered,you would be contacted shortly.";
        } */
?> 

</body>
</html>
