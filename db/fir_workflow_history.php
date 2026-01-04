<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
ini_set('display_errors', 1);

/*
require_once('../admin/PHPMailer/class.phpmailer.php');
$email = new PHPMailer(true);
*/

require_once ('../admin/PHPMailer/src/PHPMailer.php');
require_once ('../admin/PHPMailer/src/SMTP.php');
require_once ('../admin/PHPMailer/src/Exception.php');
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

if(isset($_POST['inspection_draft']))   $inspection_draft = $_POST['inspection_draft'];
if(isset($_POST['inspection_forward'])) $inspection_forward = $_POST['inspection_forward'];

if(isset($_POST['de_inspection_approve']))  $de_inspection_approve = $_POST['de_inspection_approve'];
if(isset($_POST['de_inspection_reject']))   $de_inspection_reject = $_POST['de_inspection_reject'];
if(isset($_POST['so_inspection_approve']))  $so_inspection_approve = $_POST['so_inspection_approve'];
if(isset($_POST['so_inspection_reject']))  $so_inspection_reject = $_POST['so_inspection_reject'];


$answer_id = $_POST['answer_id'];
$is_complied = $_POST['is_complied'];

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

//get station division 
$sql = oci_parse($conn, "select sa.DIVISION_ID from SALES_AREAS sa join SALESAREA_STATION ss on ss.SALESAREA_ID=sa.ID where ss.STATION_ID=$station_id");
$res = oci_execute($sql);
oci_fetch_all($sql, $division, 0, -1, OCI_FETCHSTATEMENT_BY_COLUMN);

//get zonal manager emails
$sql = oci_parse($conn, "select u.email,u.id,ud.USER_ID,u.ROLE_ID,r.ROLE from users u join USER_DIVISION ud on ud.USER_ID=u.ID join roles r on r.ID=u.ROLE_ID where ud.DIVISION_ID=" . $division['DIVISION_ID'][0] . " and r.role='Zonal Manager' AND u.deactivate_status=0 AND u.is_deleted=0");
$res = oci_execute($sql);
oci_fetch_all($sql, $zonal_managers, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
foreach ($zonal_managers as $zonal_manager) {
    array_push($emails, $zonal_manager['EMAIL']);
}

//get department id
$sql = oci_parse($conn, "select d.department_id,d.department_name from departments d where d.department_name='RCF'");
$res = oci_execute($sql);
oci_fetch_all($sql, $department, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

//get GM/DGM users emails
$sql = oci_parse($conn, "select u.email,u.role_id,r.id,u.department_id from users u join roles r on u.role_id=r.id where u.is_deleted=0 and r.role='GM/DGM' and u.department_id=" . $department[0]['DEPARTMENT_ID'] . " and u.email IS NOT NULL AND u.deactivate_status=0 AND u.is_deleted=0");
$res = oci_execute($sql);
oci_fetch_all($sql, $gm_dgms, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
foreach ($gm_dgms as $gm_dgm) {
    array_push($emails, $gm_dgm['EMAIL']);
}

//get facilities admin users 
$sql = oci_parse($conn, "select u.email,u.role_id,r.id,u.department_id from users u join roles r on u.role_id=r.id where u.is_deleted=0 and r.role='Facilities Admin' and u.department_id=" . $department[0]['DEPARTMENT_ID'] . " and u.email IS NOT NULL AND u.deactivate_status=0 AND u.is_deleted=0");
$res = oci_execute($sql);
oci_fetch_all($sql, $facilities_admins, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
foreach ($facilities_admins as $facilities_admin) {
    array_push($emails, $facilities_admin['EMAIL']);
}

$emails = array_unique($emails);
$emails = array_values($emails);


//get facilities admin users 
$sql = oci_parse($conn, "select * from users where id=" . $user_id . "");
$res = oci_execute($sql);
oci_fetch_all($sql, $user, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
$user = $user[0];
//email processing end 

$sql_max = oci_parse($conn, "select max(id) from fir_workflow_history");
$res_max = oci_execute($sql_max);
$row_max = oci_fetch_row($sql_max);
if ($row_max[0] == null) {
    $id = 1;
} else {
    $id = $row_max[0] + 1;
}

$files = array();
if ($_FILES["file"]["name"][0] <> "") {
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

$time = date('Y-m-d H:i:s');

////////////////////////////////
// commented related code
////////////////////////////////
$current_status = 'Comments';
if($role == 'Divisional Engineer' || $role == 'Sales Officer') {
    $current_status = 'In Process';
}

if(isset($inspection_forward)){
    $current_status = 'Forwarded';
}
elseif(isset($de_inspection_approve)){
    $current_status = 'RF related Compliance Approved';
}
elseif(isset($so_inspection_approve)){
    $current_status = 'Dealer related Compliance Approved';
}
elseif(isset($de_inspection_reject)){
    $current_status = 'RF related Compliance Rejected';
}
elseif(isset($so_inspection_reject)){
    $current_status = 'Dealer related Compliance Rejected';
}

$sql1 = oci_parse($conn, "INSERT INTO fir_workflow_history (id,inspection_id,inspection_type_id,user_id,comments,role,attachments,date_time,current_status)VALUES (:id,:inspection_id,:inspection_type_id,:user_id,:comments,:role,:attachments,:date_time,:current_status)");

oci_bind_by_name($sql1, ':id', $id);
oci_bind_by_name($sql1, ':inspection_id', $inspection_id);
oci_bind_by_name($sql1, ':inspection_type_id', $inspection_type_id);
oci_bind_by_name($sql1, ':user_id', $user_id);
oci_bind_by_name($sql1, ':comments', $comments);
oci_bind_by_name($sql1, ':role', $role);
oci_bind_by_name($sql1, ':attachments', $attachments);
oci_bind_by_name($sql1, ':date_time', $time);
oci_bind_by_name($sql1, ':current_status', $current_status);
$res1 = oci_execute($sql1);

date_default_timezone_set('Asia/Karachi');


//start email body
$body  = 'Following comment is added on the FIR Inspection<br />';
$body .= 'Comment: ' . $comments . '<br />';
$body .= 'User Name: ' . $user['USER_NAME'] . '<br />';
$body .= 'Station Name: ' . $_POST['station_name'] . '<br />';
$body .= 'DateTime: ' . date('Y-m-d H:i:s') . '<br />';
$body .= 'Link: ' . $_SERVER['HTTP_REFERER'] . '<br />';

$station_name = $_POST['station_name'];
//send email


unset($emails);
$emails[] = 'sadia.asghar@psopk.com';

///////////////////////////////////////////////////////////////////////
// send only the simple comments email when only draft submited
// on the other case will send a combined email
if(isset($inspection_draft)) {

    foreach ($emails as $email_address) {
        $email->Mailer = "mail";
        $email->IsSMTP();
        $email->Timeout = 30;
        $email->SMTPAuth = false;
        //$email->Host = "172.16.4.37";
        $email->Host = "172.16.4.58";
        $email->Port = 25;
        $email->Username = "INSPECTION@psopk.com";
        $email->Password = "System123";

        $email->IsHTML(true);
        $email->SetFrom('retail.inspection@psopk.com', 'RC&F Administrator');
        $email->Subject   = 'Comments Added :: FIR Inspection-  ' . $station_name . ' (' . $outlet_code . ') ('.$date.' '.$time.')';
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


///////////////////////////////////////////////////////////////////
// Workflow history comlience related code
///////////////////////////////////////////////////////////////////

//if(isset($answer_id) && sizeof($answer_id) > 0) {
    

	/////////////////////////////////////////////////////////////////
	// If inspection draft
	/////////////////////////////////////////////////////////////////
    if(isset($inspection_draft) || isset($inspection_forward) ) {

        foreach($answer_id as $value) {
            
            $sql = oci_parse($conn, "UPDATE answers a
                                        SET a.is_complied = '".$is_complied[$value]."' 
                                        WHERE a.answer_pool_id IN (
                                            SELECT b.answer_pool_id
                                            FROM answer_pool b
                                            WHERE b.inspection_id = $inspection_id
                                        )
                                        AND a.answer_id = $value
                                        AND (a.is_complied = 0 or a.is_complied = 1)
                                        "
                            );
            $res01 = oci_execute($sql);
        }


        $sql = oci_parse($conn, "select a.* from answers a, answer_pool b where a.answer_pool_id = b.answer_pool_id and b.inspection_id=$inspection_id and b.inspection_type_id = 33 and a.is_complied = 0 ");
        $res = oci_execute($sql);
        
        $non_compliance_count['pso']    = 0;
        $non_compliance_count['dealer'] = 0;
        
        while ($row = oci_fetch_row($sql)) {
            
            //if($row[4] == 'NO' || $row[4] == 'N/A' ){
            if($row[4] == 'NO'){                
                if($row[6] == 'PSO RESPONSIBILITY'){
                    $non_compliance_count['pso']++;
                }
                elseif($row[6] == 'DEALER RESPONSIBILITY'){
                    $non_compliance_count['dealer']++;
                }
            }
        }
        
        //echo $non_compliance_count['pso']."----".$non_compliance_count['dealer'];die;
    }


	/////////////////////////////////////////////////////////////////
	// If Inspection forwarded
	/////////////////////////////////////////////////////////////////
    if(isset($inspection_forward) ) {

        if($role == 'Divisional Engineer') {
            $sql2 = oci_parse($conn, "update fir_inspections set is_de_forwarded=1 where fir_inspection_id=$inspection_id");
            $res2 = oci_execute($sql2);

            $sql2 = oci_parse($conn, "update fir_inspections set is_zm_de_approved=NULL where fir_inspection_id=$inspection_id");
            $res2 = oci_execute($sql2);
        }
        elseif($role == 'Sales Officer') {
            $sql2 = oci_parse($conn, "update fir_inspections set is_so_forwarded=1 where fir_inspection_id=$inspection_id");
            $res2 = oci_execute($sql2);

            $sql2 = oci_parse($conn, "update fir_inspections set is_zm_so_approved=NULL where fir_inspection_id=$inspection_id");
            $res2 = oci_execute($sql2);
        }
        elseif($role == 'Super Admin') {

        }


        ////////////////////////////////////////////        
        // send email to zonal manager and facilities admin and GM/DGM
        ////////////////////////////////////////////        

        /*
        // get zonal manger email address
        $sql_zonal_manager = oci_parse($conn, "
                                              select u.email 
                                                from users u,
                                                    user_division ud,
                                                    roles r
                                                where 
                                                    u.id=ud.user_id 
                                                and r.id=u.role_id 
                                                and ud.division_id=".$division['DIVISION_ID'][0]."
                                                and ud.is_deleted=0 
                                                and u.is_deleted=0 
                                                and u.department_id=".$department[0]['DEPARTMENT_ID']."
                                                and r.role = 'Zonal Manager'
                                                order by ud.id desc
        ");
        
        $res_zonal_manager = oci_execute($sql_zonal_manager);
        $row_zonal_manager = oci_fetch_row($sql_zonal_manager);

        
        if(!empty($row_zonal_manager[0])) {
            $zonal_manager_email = $row_zonal_manager[0];
        */

            //start email body
            $body .= '<br><br>';
            //$body .= 'Compliance in the FIR Inspection<br />';
            //$body .= 'User Name: ' . $user['USER_NAME'] . '<br />';
            //$body .= 'Station Name: ' . $station_name . '<br />';
            //$body .= 'DateTime: ' . date('Y-m-d H:i:s') . '<br /><br>';
            if($role == 'Divisional Engineer' || $role == 'Super Admin') {
                $body .= '<strong>Count of Non-Compliance (PSO): ' . $non_compliance_count['pso'] . '</strong><br /><br>';
            }
            elseif($role == 'Sales Officer' || $role == 'Super Admin') {
                $body .= '<strong>Count of Non-Compliance (Dealer): ' . $non_compliance_count['dealer'] . '</strong><br /><br>';
            }
            //$body .= 'Link: ' . $_SERVER['HTTP_REFERER'] . '<br />';


            //$emails[] = $zonal_manager_email;

            foreach ($emails as $email_address) {
                $email->Mailer = "mail";
                $email->IsSMTP();
                $email->Timeout = 30;
                $email->SMTPAuth = false;
                //$email->Host = "172.16.4.37";
                $email->Host = "172.16.4.58";
                $email->Port = 25;
                $email->Username = "INSPECTION@psopk.com";
                $email->Password = "System123";

                $email->IsHTML(true);
                $email->SetFrom('INSPECTION@psopk.com', 'RC&F Administrator');
                $email->Subject   = 'Compliance  :: FIR Inspection-  ' . $station_name . ' (' . $outlet_code . ') (' . $main_date . ' ' . $time . ')';
                $email->Body      = $body;
                $email->AddAddress($email_address);

                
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
        //}
    }

//}



/////////////////////////////////////////////////////////////////
// get the total of non compliance for pso or dealer
/////////////////////////////////////////////////////////////////
$sql = oci_parse($conn, "select a.* from answers a, answer_pool b where a.answer_pool_id = b.answer_pool_id and b.inspection_id=$inspection_id and b.inspection_type_id = 33 and a.is_complied = 0 ");
$res = oci_execute($sql);

$non_compliance_count['pso']    = 0;
$non_compliance_count['dealer'] = 0;

while ($row = oci_fetch_row($sql)) {
    
    //if($row[4] == 'NO' || $row[4] == 'N/A' ){
    if($row[4] == 'NO'){
        if($row[6] == 'PSO RESPONSIBILITY'){
            $non_compliance_count['pso']++;
        }
        elseif($row[6] == 'DEALER RESPONSIBILITY'){
            $non_compliance_count['dealer']++;
        }
    }
}
//echo $non_compliance_count['pso']."----".$non_compliance_count['dealer'];die;




$inspection_approved_or_rejected = 0;

/////////////////////////////////////////////////////////////////
// If DE Inspection Approved
/////////////////////////////////////////////////////////////////
if(isset($de_inspection_approve) ) {

    $inspection_approved_or_rejected = 1;

    $sql2 = oci_parse($conn, "update fir_inspections set is_zm_de_approved=1 where fir_inspection_id=$inspection_id");
    $res2 = oci_execute($sql2);

    $sql2 = oci_parse($conn, "update fir_inspections set is_de_forwarded=0 where fir_inspection_id=$inspection_id");
    $res2 = oci_execute($sql2);
    

    $email_subject   = 'Compliance Approved (PSO) :: FIR Inspection-  ' . $station_name . ' (' . $outlet_code . ') (' . $main_date . ' ' . $time . ')';
    //start email body
    $body .= '<br><br>';
    //$body  = 'Compliance Approved (PSO) in the FIR Inspection<br />';
    //$body .= 'User Name: ' . $user['USER_NAME'] . '<br />';
    //$body .= 'Station Name: ' . $station_name . '<br />';
    //$body .= 'DateTime: ' . date('Y-m-d H:i:s') . '<br /><br>';
    $body .= '<strong>Count of Non-Compliance (PSO): ' . $non_compliance_count['pso'] . '</strong><br /><br>';
    //$body .= 'Link: ' . $_SERVER['HTTP_REFERER'] . '<br />';
}


/////////////////////////////////////////////////////////////////
// If DE Inspection Rejected
/////////////////////////////////////////////////////////////////
if(isset($de_inspection_reject) ) {

    $inspection_approved_or_rejected = 1;

    $sql2 = oci_parse($conn, "update fir_inspections set is_zm_de_approved=0 where fir_inspection_id=$inspection_id");
    $res2 = oci_execute($sql2);

    $sql2 = oci_parse($conn, "update fir_inspections set is_de_forwarded=0 where fir_inspection_id=$inspection_id");
    $res2 = oci_execute($sql2);

    $email_subject   = 'Compliance Rejected (PSO) :: FIR Inspection-  ' . $station_name . ' (' . $outlet_code . ') (' . $main_date . ' ' . $time . ')';
    //start email body
    $body .= '<br><br>';
    //$body  = 'Compliance Rejected (PSO) in the FIR Inspection<br />';
    //$body .= 'User Name: ' . $user['USER_NAME'] . '<br />';
    //$body .= 'Station Name: ' . $station_name . '<br />';
    //$body .= 'DateTime: ' . date('Y-m-d H:i:s') . '<br /><br>';
    $body .= '<strong>Count of Non-Compliance (PSO): ' . $non_compliance_count['pso'] . '</strong><br /><br>';
    //$body .= 'Link: ' . $_SERVER['HTTP_REFERER'] . '<br />';
}


/////////////////////////////////////////////////////////////////
// If SO Inspection Approved
/////////////////////////////////////////////////////////////////
if(isset($so_inspection_approve) ) {

    $inspection_approved_or_rejected = 1;

    $sql2 = oci_parse($conn, "update fir_inspections set is_zm_so_approved=1 where fir_inspection_id=$inspection_id");
    $res2 = oci_execute($sql2);

    $sql2 = oci_parse($conn, "update fir_inspections set is_so_forwarded=0 where fir_inspection_id=$inspection_id");
    $res2 = oci_execute($sql2);

    $email_subject   = 'Compliance Approved (Dealer) :: FIR Inspection-  ' . $station_name . ' (' . $outlet_code . ') (' . $main_date . ' ' . $time . ')';
    //start email body
    $body .= '<br><br>';
    //$body  = 'Compliance Approved (Dealer) in the FIR Inspection<br />';
    //$body .= 'User Name: ' . $user['USER_NAME'] . '<br />';
    //$body .= 'Station Name: ' . $station_name . '<br />';
    $//body .= 'DateTime: ' . date('Y-m-d H:i:s') . '<br /><br>';
    $body .= '<strong>Count of Non-Compliance (Dealer): ' . $non_compliance_count['dealer'] . '</strong><br /><br>';
    ////$body .= 'Link: ' . $_SERVER['HTTP_REFERER'] . '<br />';
}


/////////////////////////////////////////////////////////////////
// If SO Inspection Rejected
/////////////////////////////////////////////////////////////////
if(isset($so_inspection_reject) ) {

    $inspection_approved_or_rejected = 1;

    $sql2 = oci_parse($conn, "update fir_inspections set is_zm_so_approved=0 where fir_inspection_id=$inspection_id");
    $res2 = oci_execute($sql2);

    $sql2 = oci_parse($conn, "update fir_inspections set is_so_forwarded=0 where fir_inspection_id=$inspection_id");
    $res2 = oci_execute($sql2);

    $email_subject   = 'Compliance Rejected (Dealer) :: FIR Inspection-  ' . $station_name . ' (' . $outlet_code . ') (' . $main_date . ' ' . $time . ')';
    //start email body
    $body .= '<br><br>';
    //$body  = 'Compliance Rejected (Dealer) in the FIR Inspection<br />';
    //$body .= 'User Name: ' . $user['USER_NAME'] . '<br />';
    //$body .= 'Station Name: ' . $station_name . '<br />';
    //$body .= 'DateTime: ' . date('Y-m-d H:i:s') . '<br /><br>';
    $body .= '<strong>Count of Non-Compliance (Dealer): ' . $non_compliance_count['dealer'] . '</strong><br /><br>';
    //$body .= 'Link: ' . $_SERVER['HTTP_REFERER'] . '<br />';
}

///////////////////////////////////////////////////////////////////


// save the current count of non complance in fir_inspection table
$sql2 = oci_parse($conn, "update fir_inspections set non_compliance_count_pso = '".$non_compliance_count['pso']."', non_compliance_count_dealer = '".$non_compliance_count['dealer']."' where fir_inspection_id=$inspection_id");
//echo  "update fir_inspections set non_compliance_count_pso = '".$non_compliance_count['pso']."', non_compliance_count_dealer = '".$non_compliance_count['dealer']."' where fir_inspection_id=$inspection_id";die;
$res2 = oci_execute($sql2);



// send email
if($inspection_approved_or_rejected == 1) {


    // check that if inspection to be closed or not
    $sql = oci_parse($conn, "select is_zm_de_approved, is_zm_so_approved from fir_inspections where fir_inspection_id=$inspection_id");
    $res = oci_execute($sql);
    $row = oci_fetch_row($sql);
    if($row[0] == 1 && $row[1] == 1) {
        $sql2 = oci_parse($conn, "update fir_inspections set is_open=0 where fir_inspection_id=$inspection_id");
        $res2 = oci_execute($sql2);
    }

    foreach ($emails as $email_address) {
        $email->Mailer = "mail";
        $email->IsSMTP();
        $email->Timeout = 30;
        $email->SMTPAuth = false;
        //$email->Host = "172.16.4.37";
        $email->Host = "172.16.4.58";
        $email->Port = 25;
        $email->Username = "INSPECTION@psopk.com";
        $email->Password = "System123";

        $email->IsHTML(true);
        $email->SetFrom('INSPECTION@psopk.com', 'RC&F Administrator');
        $email->Subject   = $email_subject;
        $email->Body      = $body;
        $email->AddAddress($email_address);

        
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
