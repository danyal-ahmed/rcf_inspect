<?php
session_start();

//ini_set('display_errors', 1);

require_once '../admin/PHPMailer/src/PHPMailer.php';
require_once '../admin/PHPMailer/src/SMTP.php';
require_once '../admin/PHPMailer/src/Exception.php';
$email = new PHPMailer\PHPMailer\PHPMailer(true);

$db = "//172.16.28.29:1521/ORA11G";


if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
    //echo "Successfully connected to Oracle<br>";exit;
} else {
    $err = oci_error();
    echo "Connection failed" . $err['text'];
}

$response = array(
    'status' => 0,
    'message' => 'Form submission failed, please try again.'
);

$user_id = $_POST['user_id'];
$inspected_by_id = $_POST['inspected_by_id'];
$role = $_POST['role'];
$inspection_id = $_POST['inspection_id'];
$inspection_type_id = $_POST['inspection_type_id'];
$comments = $_POST['comments'];
$station_id = $_POST['station_id'];
$outlet_code = $_POST['outlet_code'];
$date = $_POST['date'];
$time = $_POST['time'];

if ($comments == '')
    header('Location: ' . $_SERVER['HTTP_REFERER']);

//for email
$emails = array();
//get divisional engineer role users
if ($role <> 'Divisional Engineer') {
    $sql = oci_parse($conn, "select users.email from users where id=$inspected_by_id and users.email is not null");
    $res = oci_execute($sql);
    oci_fetch_all($sql, $de_emails, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
    foreach ($de_emails as $de_email) {
        array_push($emails, $de_email['EMAIL']);
    }
}

//get department id
$sql = oci_parse($conn, "select d.department_id,d.department_name from departments d where d.department_name='RCF'");
$res = oci_execute($sql);
oci_fetch_all($sql, $department, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

//get GM/DGM users emails
$sql = oci_parse($conn, "select u.email,u.role_id,u.id,u.department_id from users u join roles r on u.role_id=r.id where u.is_deleted=0 and r.role='GM/DGM' and u.department_id=" . $department[0]['DEPARTMENT_ID'] . " and u.email IS NOT NULL AND u.deactivate_status=0 AND u.is_deleted=0");
$res = oci_execute($sql);
oci_fetch_all($sql, $gm_dgms, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
foreach ($gm_dgms as $gm_dgm) {
    array_push($emails, $gm_dgm['EMAIL']);
}

//RETAIL CONSTRUCTION ADMINS emails
$sql = oci_parse($conn, "select u.email,u.id,u.ROLE_ID,r.ROLE from users u join roles r on r.ID=u.ROLE_ID where r.role='Retail Construction Admin' and u.email is not null AND u.deactivate_status=0 AND u.is_deleted=0");
	oci_execute($sql);
	oci_fetch_all($sql, $retail_construction_admins, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
    foreach ($retail_construction_admins as $retail_construction_admin) {
        array_push($emails, $retail_construction_admin['EMAIL']);
    }
$emails = array_unique($emails);
$emails = array_values($emails);
//email processing end

//get logged in user 
$sql = oci_parse($conn, "select * from users where id=" . $user_id . "");
$res = oci_execute($sql);
oci_fetch_all($sql, $user, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
$user = $user[0];

$sql_max = oci_parse($conn, "select max(id) from ucnvro_workflow_history");
$res_max = oci_execute($sql_max);
$row_max = oci_fetch_row($sql_max);
if ($row_max[0] == null) {
    $id = 1;
} else {
    $id = $row_max[0] + 1;
}

$files = array();
if($_FILES["file"]["name"][0] <> ""){
$i = 0;
foreach ($_FILES["file"]["name"] as $key => $name) {
    $name =  str_replace(' ', '_', $name);
    $target_dir = '../../rcf_files/images/inspection_images/';
    $target_file = $target_dir . time() . uniqid() . basename($name);
    $res = move_uploaded_file($_FILES["file"]["tmp_name"][$key], $target_file);
    array_push($files, $target_file);
    $i++;
}
}
$attachments = implode(',', $files);

$sql1 = oci_parse($conn, "INSERT INTO ucnvro_workflow_history (id,inspection_id,inspection_type_id,user_id,comments,role,attachments,date_time)VALUES (:id,:inspection_id,:inspection_type_id,:user_id,:comments,:role,:attachments,:date_time)");

oci_bind_by_name($sql1, ':id', $id);
oci_bind_by_name($sql1, ':inspection_id', $inspection_id);
oci_bind_by_name($sql1, ':inspection_type_id', $inspection_type_id);
oci_bind_by_name($sql1, ':user_id', $user_id);
oci_bind_by_name($sql1, ':comments', $comments);
oci_bind_by_name($sql1, ':role', $role);
oci_bind_by_name($sql1, ':attachments', $attachments);
oci_bind_by_name($sql1, ':date_time', date('Y-m-d H:i:s'));
$res1 = oci_execute($sql1);

//SET INSPECTION STATUS TO 1=QUERY OPEN IF ROLE IS RETAIL CONSTRUCTION ADMIN
if($role == 'Retail Construction Admin'){
$update_status= oci_parse($conn,"update UCNVRO_INSPECTIONS set QUERY_STATUS=1 where UCNVRO_INSPECTION_ID=$inspection_id"); 	
$update_status = oci_execute($update_status);
}

date_default_timezone_set('Asia/Karachi');


//start email body
$body  = 'Following comment is added on the UCNVRO Inspection<br />';
$body .= 'Comment: ' . $comments . '<br />';
$body .= 'User Name: ' . $user['USER_NAME'] . '<br />';
$body .= 'Station Name: ' . $_POST['station_name'] . '<br />';
$body .= 'DateTime: ' . date('Y-m-d H:i:s') . '<br />';
$body .= 'Link: '.$_SERVER['HTTP_REFERER'].'<br />';

//send email
foreach ($emails as $email_address) {

    if(!empty($email_address)) {

        $email->IsSMTP();
        $email->Timeout = 30;
        $email->SMTPAuth = false;
        $email->Host =  "172.16.4.58";
        $email->Port = 25;
        $email->Username = "INSPECTION@psopk.com";
        $email->Password = "System123";
        $email->IsHTML(true);
        $email->SetFrom('INSPECTION@psopk.com', 'RC&F Administrator');
        $email->Subject   = 'Comments Added :: UCNVRO Inspection- ' . $_POST['station_name'] . ' (' . $outlet_code . ') ('.$date.' '.$time.')';
        $email->Body      = $body;
        $email->AddAddress($email_address);
        foreach ($files as $file) {
            $email->AddAttachment($file);
        }

        $email->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        $res = $email->Send();
        $email->ClearAllRecipients();
        $email->ClearAddresses();
    }
}

header('Location: ' . $_SERVER['HTTP_REFERER']);
