<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

//echo "working on it";die;

session_start();
// ini_set('display_errors', 1);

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

//$first_date_value = 350;
//$second_date_value = 370;
//and id = 2182

$first_date_value = 15;
$second_date_value = 30;
$sql = oci_parse($conn, "
                        select * 
                        from users 
                        where is_deleted=0 
                            and deactivate_status=0 
                            and department_id=61 
                            and email IS NOT NULL 
                            and role_id = 49 
                        order by id asc
                        ");
$res = oci_execute($sql);
while($row = oci_fetch_array($sql)){	


    $user_id = $row['ID'];
    $user_email = filter_var($row['EMAIL'], FILTER_SANITIZE_EMAIL);
    //$user_email = $row['EMAIL'];
    echo $row['FULL_NAME']."<br>";
    echo  $user_email ;
    
    $sql2 = oci_parse($conn, "
                        select distinct b.id 
                            from user_station a 
                                inner join stations b  on a.station_id = b.ID 
                            where a.user_id = $user_id 
                                and a.is_deleted = 0 
                                and b.is_deleted = 0
                                and b.is_blocked = 0 
                                and b.status = 'UC' 
    ");
    $res2 = oci_execute($sql2);
    while($row2 = oci_fetch_array($sql2)){	
       $user_stations[] = $row2['ID'];
    }
    if(!empty($user_stations)) {
   // if(isset($user_statusion)) {
        $user_stations = array_unique($user_stations);
    }

    $body = '';

    ///////////////////////////////////////////////////////////////
    // visited within 30 days
    ///////////////////////////////////////////////////////////////
    $query = "
        select distinct b.id 
                            from user_station a 
                                inner join stations b  on a.station_id = b.ID 
                                inner join UCNVRO_REPORT c on b.id = c.station_id
                            where a.user_id = $user_id 
                                and a.is_deleted = 0 
                                and b.is_deleted = 0 
                                and b.is_blocked = 0 
                                and b.status = 'UC'
                                and inspection_date >= TRUNC(SYSDATE) - $second_date_value 
    ";
    //echo $query;
    $sql3 = oci_parse($conn, $query);
    $res3 = oci_execute($sql3);
    while($row3 = oci_fetch_array($sql3)){	
       $user_visited_stations[] = $row3['ID'];
    }


    if(isset($user_visited_stations)) {
        $user_not_visited_stations_1 = array_diff($user_stations, $user_visited_stations);
        unset($user_visited_stations);
    }
    else{
        // if(isset($user_stations)){
        if(!empty($user_stations)) {
            $user_not_visited_stations_1 = $user_stations;
        }
        else{
            echo "STATION NOT ASSIGNED TO THIS USER<br><br>";
            continue;
        }
    }


    ///////////////////////////////////////////////////////////////
    // visited within 15 days
    ///////////////////////////////////////////////////////////////
    $query = "
    select distinct b.id 
                        from user_station a 
                            inner join stations b  on a.station_id = b.ID 
                            inner join UCNVRO_REPORT c on b.id = c.station_id
                        where a.user_id = $user_id 
                            and a.is_deleted = 0 
                            and b.is_deleted = 0
                            and b.is_blocked = 0
                            and b.status = 'UC'
                            and inspection_date >= TRUNC(SYSDATE) - $first_date_value 
    ";
    $sql3 = oci_parse($conn, $query);
    /*
    echo "<br><br>";
    echo $query;
    */
    $res3 = oci_execute($sql3);
    /*
    echo "<br><br>";
    echo "<br><br>";
    */

    while($row3 = oci_fetch_array($sql3)){	
       $user_visited_stations[] = $row3['ID'];
    }

    if(isset($user_visited_stations) && isset($user_stations)) {
        // Find stations not visited
        $user_not_visited_stations_2 = array_diff($user_stations, $user_visited_stations);
        unset($user_visited_stations);
    }






    if(isset($user_not_visited_stations_1) && isset($user_not_visited_stations_2)) {
        $user_not_visited_stations_2 = array_diff($user_not_visited_stations_2, $user_not_visited_stations_1);
        $user_not_visited_stations_2 = implode(', ',$user_not_visited_stations_2);

        
        $user_not_visited_stations_1 = implode(', ',$user_not_visited_stations_1);
    }
    elseif(isset($user_not_visited_stations_1)) {
        $user_not_visited_stations_1 = implode(', ',$user_not_visited_stations_1);
    }
    elseif(isset($user_not_visited_stations_2)) {
        $user_not_visited_stations_2 = implode(', ',$user_not_visited_stations_2);
    }


    /////////////////////////////
    // email creation
    /////////////////////////////
    if(!empty($user_not_visited_stations_1)){
        //echo "select * from stations where id in ($user_not_visited_stations_2)";
        $sql4 = oci_parse($conn, "select * from stations where id in ($user_not_visited_stations_1)");
        $res4 = oci_execute($sql4);

        $body  = '<br>';
        $body .= 'You have not visited the following UC stations since 1 month.<br><br>';
        $body .= '<table with="100%" border="1" cellpadding="5">';
        $body .= '<tr><th align="left">#</th><th align="left">Station Name</th><th align="left">Station Code</ht><th align="left">Locatiion</th><th align="left">Last Visit Date</th></tr>';

        $i=1;
        while($row4 = oci_fetch_array($sql4)){	

            $sql5 = "SELECT *
                        FROM (
                            SELECT *
                            FROM UCNVRO_REPORT
                            WHERE station_id = ".$row4['ID']."
                            ORDER BY inspection_date DESC
                        )
                        WHERE ROWNUM = 1";
            $sql5 = oci_parse($conn, $sql5);
            $res5 = oci_execute($sql5);
            while($res5 = oci_fetch_array($sql5)){	
                $last_visit_date = $res5['INSPECTION_DATE'];
            }
            

            $body .= "<tr>";
            $body .= "<td align='left'>".$i."</td><td align='left'>".$row4['NAME']."</td><td align='left'>".$row4['OUTLET_CODE']."</td><td align='left'>".$row4['LOCATION']."</td><td align='left'>".$last_visit_date."</td>";
            $body .= "</tr>";
            $i++;
        }
        $body .= "</table>";
    }


    echo "<br><br>";

    /////////////////////////////
    // email creation
    /////////////////////////////
    if(!empty($user_not_visited_stations_2)){
        $sql4 = oci_parse($conn, "select * from stations where id in ($user_not_visited_stations_2)");
        $res4 = oci_execute($sql4);

        $body .= '<br>';
        $body .= 'You have not visited the following UC stations since 15 days.<br><br>';
        $body .= '<table with="100%" border="1" cellpadding="5">';
        $body .= '<tr><th align="left">#</th><th align="left">Station Name</th><th align="left">Station Code</ht><th align="left">Locatiion</th></tr>';

        $i=1;
        while($row4 = oci_fetch_array($sql4)){	

            $sql5 = "SELECT *
                        FROM (
                            SELECT *
                            FROM UCNVRO_REPORT
                            WHERE station_id = ".$row4['ID']."
                            ORDER BY inspection_date DESC
                        )
                        WHERE ROWNUM = 1";
            $sql5 = oci_parse($conn, $sql5);
            $res5 = oci_execute($sql5);
            while($res5 = oci_fetch_array($sql5)){	
                $last_visit_date = $res5['INSPECTION_DATE'];
            }


            $body .= "<tr>";
            $body .= "<td align='left'>".$i."</td><td align='left'>".$row4['NAME']."</td><td align='left'>".$row4['OUTLET_CODE']."</td><td align='left'>".$row4['LOCATION']."</td><td align='left'>".$last_visit_date."</td>";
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

    $email->SetFrom('INSPECTION@psopk.com', 'RC&F Administrator'); //Name is optional
    $email->Subject   = 'Reminder: Not visited UC Stations since 15 days/ Three months.';
    $email->Body      = $body;
    $email->clearAddresses(); // Clear previous addresses
    $email->AddAddress('sadia.asghar@psopk.com');
   // $email->AddAddress($user_email);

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


    unset($user_stations);
    unset($user_not_visited_stations_1);
    unset($user_not_visited_stations_2);
}

?> 


