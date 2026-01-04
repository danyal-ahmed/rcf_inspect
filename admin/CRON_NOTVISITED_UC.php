<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

//echo "working on it";die;

session_start();
ini_set('display_errors', 1);

require_once ('../admin/PHPMailer/src/PHPMailer.php');
require_once ('../admin/PHPMailer/src/SMTP.php');
require_once ('../admin/PHPMailer/src/Exception.php');

$email = new PHPMailer\PHPMailer\PHPMailer(true);

$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$first_date_value = 15;
$second_date_value = 90;


$sql = oci_parse($conn, "
                        select * 
                        from users 
                        where is_deleted=0 
                            and deactivate_status=0 
                            and department_id=61 
                            and role_id in (49)
                            and email IS NOT NULL 
                        order by id asc
                        ");

//role_id=49 for DEs
$res = oci_execute($sql);
while($row = oci_fetch_array($sql)){	


    $user_id = $row['ID'];
    $user_stations = []; 
    $user_email = $row['EMAIL'];
    echo "<b>" . $row['FULL_NAME'] .$row['ID']. "</b><br><br>";
    $sql2 = oci_parse($conn, "
                        select distinct b.id 
                            from user_station a 
                                inner join stations b  on a.station_id = b.ID 
                            where a.user_id = $user_id 
                                and a.is_deleted = 0 
                                and b.is_deleted = 0
                                and b.is_blocked=0
                                and b.status = 'UC' 
    ");
    $res2 = oci_execute($sql2);
    while($row2 = oci_fetch_array($sql2)){	
       $user_stations[] = $row2['ID'];
    }

    if(!empty($user_stations)) {
        $total_assigned_uc_stations = count($user_stations);
        $user_stations = array_unique($user_stations);
    }
    // if (!empty($user_stations)) {
    //     $user_stations = array_unique($user_stations);
    // }

    $body = '';
    ///////////////////////////////////////////////////////////////
    // not visited for 15 days
    ///////////////////////////////////////////////////////////////
    $user_visited_stations=[];
    $sql3 = oci_parse($conn, "
                        select distinct b.id 
                        from user_station a 
                            inner join stations b  on a.station_id = b.ID 
                            inner join ucnvro_inspections c on b.id = c.station_id
                        where a.user_id = $user_id 
                            and a.is_deleted = 0 
                            and b.is_deleted = 0
                            and b.status = 'UC'
                            and inspection_date >= TRUNC(SYSDATE) - $first_date_value 

    ");
 
    $res3 = oci_execute($sql3);

    while($row3 = oci_fetch_array($sql3)){	
       $user_visited_stations[] = $row3['ID'];
    }

    //if(isset($user_visited_stations) && isset($user_stations)) {
    if (!empty($user_stations)) {
        // Find stations not visited
        $user_not_visited_stations_1 = array_diff($user_stations, $user_visited_stations);
        $not_visited_15_count = count($user_not_visited_stations_1);
        unset($user_visited_stations);
    }
    else{
        echo "STATION NOT ASSIGNED TO THIS USER<br><br>";
        continue;
    }


    ///////////////////////////////////////////////////////////////
    // not visited for 90 days
    ///////////////////////////////////////////////////////////////
    $sql3 = oci_parse($conn, "
                        select distinct b.id 
                        from user_station a 
                            inner join stations b  on a.station_id = b.ID 
                            inner join ucnvro_inspections c on b.id = c.station_id
                        where a.user_id = $user_id 
                            and a.is_deleted = 0 
                            and b.is_deleted = 0
                            and b.status = 'UC'
                            and inspection_date >= TRUNC(SYSDATE) - $second_date_value 

    ");
    $res3 = oci_execute($sql3);
    while($row3 = oci_fetch_array($sql3)){	
       $user_visited_stations[] = $row3['ID'];
    }

    if(isset($user_visited_stations)) {
        $user_not_visited_stations_2 = array_diff($user_stations, $user_visited_stations);

        unset($user_visited_stations);
    }
   
    if (isset($user_not_visited_stations_1) && isset($user_not_visited_stations_2)) {
        $user_not_visited_stations_1= array_diff($user_not_visited_stations_1, $user_not_visited_stations_2);
        // Do NOT implode here — keep both as arrays for now
        $not_visited_90_count = count($user_not_visited_stations_2);
    }
    
    // if(isset($user_not_visited_stations_1) && isset($user_not_visited_stations_2)) {
    //     $user_not_visited_stations_1 = array_diff($user_not_visited_stations_1, $user_not_visited_stations_2);
    //     $user_not_visited_stations_1 = implode(', ',$user_not_visited_stations_1);
    //     $user_not_visited_stations_2 = implode(', ',$user_not_visited_stations_2);
    // }
    /////////////////////////////
    // email creation
    /////////////////////////////
    echo "Total Assigned UC Stations: <b>$total_assigned_uc_stations</b><br>";
    echo "Not Visited in 30 Days: <b>$not_visited_15_count</b><br>";
    echo "Not Visited in 90 Days: <b>$not_visited_90_count</b><br><br>";
    if(!empty($user_not_visited_stations_1)){
        $ids = implode(',', array_map('intval', $user_not_visited_stations_1));
    
        $sql4 = oci_parse($conn, "SELECT * FROM stations WHERE id IN ($ids)");
        // $sql4 = oci_parse($conn, "select * from stations where id in ($user_not_visited_stations_1)");
        $res4 = oci_execute($sql4);

        $body  = 'You have not visited the following UC stations since 15 days.<br><br>';
        $body .= '<table with="100%" border="1" cellpadding="5">';
        $body .= '<tr><th align="left">#</th><th align="left">Station Name</th><th align="left">Station Code</th><th align="left">Location</th></tr>';

        $i=1;
        while($row4 = oci_fetch_array($sql4)){	
            $body .= "<tr>";
            $body .= "<td align='left'>".$i."</td><td align='left'>".$row4['NAME']."</td><td align='left'>".$row4['OUTLET_CODE']."</td><td align='left'>".$row4['LOCATION']."</td";
            $body .= "</tr>";
            $i++;
        }
        $body .= "</table>";
    }

    /////////////////////////////
    // email creation
    /////////////////////////////
    if(!empty($user_not_visited_stations_2)){

        $ids2 = implode(',', array_map('intval', $user_not_visited_stations_2));
    
        $sql4 = oci_parse($conn, "SELECT * FROM stations WHERE id IN ($ids2)");
       // $sql4 = oci_parse($conn, "select * from stations where id in ($user_not_visited_stations_2)");
        $res4 = oci_execute($sql4);

        $body .= '<br>';
        $body .= 'You have not visited the following UC stations since 3 months.<br><br>';
        $body .= '<table with="100%" border="1" cellpadding="5">';
        $body .= '<tr><th align="left">#</th><th align="left">Station Name</th><th align="left">Station Code</ht><th align="left">Locatiion</th></tr>';

        $i=1;
        while($row4 = oci_fetch_array($sql4)){	
            $body .= "<tr>";
            $body .= "<td align='left'>".$i."</td><td align='left'>".$row4['NAME']."</td><td align='left'>".$row4['OUTLET_CODE']."</td><td align='left'>".$row4['LOCATION']."</td";
            $body .= "</tr>";
            $i++;
        }
        $body .= "</table>";
    }


    /////////////////////////////
    // send email
    /////////////////////////////
    $email->isHTML(true);

    //$to = $_GET['email'];
    $email->IsSMTP();
    $email->Timeout = 30;
    $email->SMTPAuth = false;
    $email->Host =  "172.16.4.58";
    $email->Port = 25;
    $email->Username = "INSPECTION@psopk.com";
    $email->Password = "System123";

    $email->SetFrom('INSPECTION@psopk.com', 'Inspection'); //Name is optional
    $email->Subject   = 'Reminder: Not visited UC Stations since 15 days/ Three months.';
    $email->Body      = $body;
    $email->AddAddress('sadia.asghar@psopk.com');
   // $email->AddAddress($user_email);

    $email->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

    /*    
    if($email->Send()){
        ;
    } else{ 
        echo "Mail Failed";
    }
    */
   

    echo $email->Body."<br><br>";


    unset($user_stations);
    unset($user_not_visited_stations_1);
    unset($user_not_visited_stations_2);
}

?> 


