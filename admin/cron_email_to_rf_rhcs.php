<?php
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

//echo "working on it";die;

session_start();
// ini_set('display_errors', 1);

require_once ('../admin/PHPMailer/src/PHPMailer.php');
require_once ('../admin/PHPMailer/src/SMTP.php');
require_once ('../admin/PHPMailer/src/Exception.php');

$email = new PHPMailer\PHPMailer\PHPMailer(true);

// $db = "//172.16.28.150:1521/ORA11G";


// if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
require_once(dirname(__FILE__).'/ora-connection.php');

if($conn)
{}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

// $sql = oci_parse($conn, "
//                         select u.email, u.user_name, u.full_name, a.*, s.id as station_id, s.name, s.outlet_code, ud.division_id, ss.salesarea_id
//                         from fir_inspections a
//                             inner join users u on a.user_id = u.id
//                             inner join stations s on a.station_id = s.id 
//                             inner join user_division ud on ud.user_id = u.id
//                             inner join salesarea_station ss on ss.station_id = a.station_id 
//                         where a.is_open=1 
//                             and a.is_deleted=0 
//                             and a.is_blocked = 0 
//                             and s.is_deleted = 0
//                             and ud.is_deleted = 0
//                             and ss.is_deleted = 0
                            
//                             and
//                               (
//                                 NON_COMPLIANCE_COUNT_PSO > 0 
//                                 or 
//                                 NON_COMPLIANCE_COUNT_DEALER > 0
//                               )

                           

//                         ");

$sql = oci_parse($conn, "
                           SELECT distinct
                        u.email,
                        u.user_name,
                        u.full_name,
                        a.*,
                        s.id AS station_id,
                        s.name,
                        s.outlet_code,
                        sa.division_id,
                        ss.salesarea_id
                    FROM
                             fir_inspections a
                        INNER JOIN users             u ON a.user_id = u.id
                        INNER JOIN stations          s ON a.station_id = s.id
                    
                        INNER JOIN salesarea_station ss ON ss.station_id = a.station_id
                            INNER JOIN user_station    us ON a.station_id = us.station_id
                            INNER JOIN sales_areas sa on ss.salesarea_id=sa.id
                            INNER JOIN divisions d on d.id=sa.division_id
                    WHERE
                            a.is_open = 1
                        AND a.is_deleted = 0
                        AND a.is_blocked = 0
                        AND s.is_deleted = 0
                        AND u.deactivate_status=0
                        AND u.is_deleted=0
                        AND us.is_deleted = 0
                        AND ss.is_deleted = 0
                        AND ( NON_COMPLIANCE_COUNT_PSO > 0
                              OR NON_COMPLIANCE_COUNT_DEALER > 0 ) 
                        and a.inspection_date <= TRUNC(SYSDATE) - 15
                           

                        ");
                                            
$res = oci_execute($sql);
while($row = oci_fetch_array($sql)){	

    // 
	$current_date = date("d-M-y");
    $division_id = $row['DIVISION_ID'];
    $salesarea_id = $row['SALESAREA_ID'];
    $station_name = $row['NAME'];
    $outlet_code = $row['OUTLET_CODE'];
    $station_id  =  $row['STATION_ID'];

    $full_name = $row['FULL_NAME'];

    $is_zm_de_approved = $row['IS_ZM_DE_APPROVED'];
    $is_zm_so_approved = $row['IS_ZM_SO_APPROVED'];
    $fir_inspection_id = $row['FIR_INSPECTION_ID'];
    $inspection_by = $row['USER_NAME'];	
    
    $inspection_date = date('Y-m-d', strtotime($row['INSPECTION_DATE']));
    $inspection_time = $row['INSPECTION_TIME'];
    $inspection_url = 'https://rmapso.com.pk:8443/rcfinspections/admin/fir_inspection.php?inspection_id='.$fir_inspection_id.'&station='.urlencode($station_name).'&outlet_code='.$outlet_code.'&inspected_by='.$inspection_by.'&date='.$inspection_date.'&time='.$inspection_time;


    if($row['NON_COMPLIANCE_COUNT_PSO'] > 0 ) {
        $de_outlet_name[] = $station_name;
        $de_name[] = $full_name;
        $non_compliance_count_pso[] = $row['NON_COMPLIANCE_COUNT_PSO'];
        $de_inspection_url[] = $inspection_url;
    }
    


    // get sales officers emails
    // $sql2 = oci_parse($conn, "
    //                            select u.id,u.user_name, u.full_name, u.email,u.role_id 
    //                                 from users u, salesarea_user su 
    //                             where u.id=su.user_id and su.salesarea_id=$salesarea_id and su.is_deleted=0 
    //                                 and u.is_deleted = 0
    //                                 AND u.role_id = 2
    //                             order by su.id desc 
    // ");
    
    $sql2 = oci_parse($conn, "
          select distinct u.id,u.user_name, u.full_name, u.email,u.role_id 
                from users u,   user_station    us 
                               where
                               us.station_id=$station_id
                               and us.user_id=u.id
                               and us.is_deleted=0
                               and u.is_deleted = 0
                               and u.deactivate_status=0
                               AND u.role_id = 2
    ");
  

    $res2 = oci_execute($sql2);
    unset($so_full_names);
    while($row2 = oci_fetch_array($sql2)){	
        if(!empty($row2['FULL_NAME'])){
            $so_full_names[] = $row2['FULL_NAME'];
        }
    }
    $so_full_names = implode(', ',$so_full_names);
    ///////////////////////////////////////////



    if($row['NON_COMPLIANCE_COUNT_DEALER'] > 0 ) {
        $so_outlet_name[] = $station_name;
        $so_name[] = $so_full_names;
        $non_compliance_count_dealer[] = $row['NON_COMPLIANCE_COUNT_DEALER'];
         $so_inspection_url[] = $inspection_url;
    }


    //get facilities admin users 
    $sql2 = oci_parse($conn, "select u.email,u.role_id,r.id,u.department_id from users u join roles r on u.role_id=r.id where u.is_deleted=0 and r.role='Facilities Admin' and u.department_id=61 and u.email IS NOT NULL AND u.deactivate_status=0 AND u.is_deleted=0");
    $res2 = oci_execute($sql2);
    unset($f_admin_emails);
    while($row2 = oci_fetch_array($sql2)){	
        if(!empty($row2['EMAIL'])){
            $f_admin_emails[] = $row2['EMAIL'];
        }
    }
    ///////////////////////////////////////////

    //get cs head emails
    $sql2 = oci_parse($conn, "select u.email, u.full_name, u.role_id,r.id,u.department_id from users u join roles r on u.role_id=r.id where u.is_deleted=0 and r.role='CS Head' and u.department_id=21 and u.email IS NOT NULL AND u.deactivate_status=0 AND u.is_deleted=0");
    $res2 = oci_execute($sql2);
    unset($cs_head_emails);
    while($row2 = oci_fetch_array($sql2)){	
        if(!empty($row2['EMAIL'])){
            $cs_head_emails[] = $row2['EMAIL'];
        }
    }
    ///////////////////////////////////////////


    echo "<br><br>";

}

if(isset($f_admin_emails)) {
    $f_admin_emails = array_unique($f_admin_emails);
}

if(isset($cs_head_emails)) {
    $cs_head_emails = array_unique($cs_head_emails);
}



$i=0;
if(isset($f_admin_emails) && isset($de_outlet_name)) {
    foreach($f_admin_emails as $value){

        $body  = 'Non compliance with more than 15 days have passed<br><br>';
        $body .= '<table with="100%" border="1" cellpadding="5">';
        $body .= '<tr><th align="left">Outlet Name</th><th align="left">DE<th align="left">Count of Non-Compliance</ht><th align="left">Inspection</th></tr>';

        $j=0;
        foreach($de_outlet_name as $value2) {
            $body .= "<tr>";
            $body .= "<td>".$de_outlet_name[$j]."</td><td>".$de_name[$j]."</td><td align='left'>".$non_compliance_count_pso[$j]."</td><td align='left'><a href=$de_inspection_url[$j] target='_blank'>View</a></td>";
            $body .= "</tr>";
            $j++;
        }
        $body .= "</table>";


        //$to = $_GET['email'];
        $email->IsSMTP();
        $email->Timeout = 30;
        $email->SMTPAuth = false;
        $email->Host =  "172.16.4.58";
        $email->isHTML(true);
       // $email->Host = "172.16.28.6";
        $email->Port = 25;
        $email->Username = "INSPECTION@psopk.com";
        $email->Password = "System123";

        $email->SetFrom('INSPECTION@psopk.com', 'RC&F Administrator'); //Name is optional
        $email->Subject   = 'Reminder: Pending Compliances for FIR Inspections';
        $email->Body      = $body;

        //  $email->AddAddress($value);
        // print_r($value);
        $email->clearAddresses(); // Clear previous addresses
        $email->AddAddress('sadia.asghar@psopk.com');
        $email->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
  
        if($email->Send()){
            ;
        } else{ 
            echo "Mail Failed";
        }
      

        echo $email->Body."<br><br>";
        $i++;
    }
}

echo "<br><br><br>";


$i=0;
if(isset($cs_head_emails) && isset($so_outlet_name)) {
    foreach($cs_head_emails as $value){

        $body  = 'Non compliance with more than 15 days have passed<br><br>';
        $body .= '<table with="100%" border="1" cellpadding="5">';
        $body .= '<tr align="left"><th>Outlet Name</th><th align="left">TM<th align="left">Count of Non-Compliance</ht><th align="left">Inspection</th></tr>';

        $j=0;
        foreach($so_outlet_name as $value2) {
            $body .= "<tr>";
            $body .= "<td>".$so_outlet_name[$j]."</td><td>".$so_name[$j]."</td><td align='left'>".$non_compliance_count_dealer[$j]."</td><td align='left'><a href=$so_inspection_url[$j] target='_blank'>View</a></td>";
            $body .= "</tr>";
            $j++;
        }
        $body .= "</table>";


        //$to = $_GET['email'];
        $email->IsSMTP();
        $email->Timeout = 30;
        $email->SMTPAuth = false;
        $email->isHTML(true);
       // $email->Host = "172.16.28.6";
        $email->Host =  "172.16.4.58";
        $email->Port = 25;
        $email->Username = "INSPECTION@psopk.com";
        $email->Password = "System123";

        $email->SetFrom('INSPECTION@psopk.com', 'RC&F Administrator'); //Name is optional
        $email->Subject   = 'Reminder: Pending Compliances for FIR Inspections';
        $email->Body      = $body;

        // $email->AddAddress($value);
        // print_r($value);
        
        $email->AddAddress('sadia.asghar@psopk.com');
        $email->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

  
        if($email->Send()){
            ;
        } else{ 
            echo "Mail Failed";
        }
        

        echo $email->Body."<br><br>";

        $i++;
    }
}


?> 


