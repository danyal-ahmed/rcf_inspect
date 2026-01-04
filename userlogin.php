<?php

//Database Connection
$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.28.151)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))";
   //$conn = oci_connect('Inspection', 'DBadmin54321', $db);

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
    //echo "Successfully connected to Oracle<br>";
}
else
{
	$err = OCIError();
	//echo "Connection failed" . $err[text];
}
/*  success response  */

$response=array();
$username = $_GET["username"];
$password = $_GET["password"];
$macaddress = $_GET["macaddress"];
$devicename = $_GET["device"];
$longitude = $_GET["longitude"];
$latitude = $_GET["latitude"];
$address = $_GET["address"];
if ($address == null)
{
	$address = "";
}
//$address = "Jail Road, Lahore";
$mac_status = '0';
$has_offline = '0';
$message;

//echo $username.",".$password.",".$macaddress.",".$address."<br/>";
$sql =  "SELECT * FROM DEPARTMENTS WHERE DEPARTMENT_NAME='HSE'";
$query = oci_parse($conn, $sql); 
oci_execute($query);
$nrows = oci_fetch_all($query, $results, null, null, OCI_FETCHSTATEMENT_BY_ROW);

 foreach ($results as $res) {
$department_id=$res['DEPARTMENT_ID'];

 
}
$department_id=$res['DEPARTMENT_ID'];


$sql = oci_parse($conn, "SELECT * FROM users WHERE user_name='$username' AND password='$password' AND is_deleted=0 AND deactivate_status=0 AND department_id='$department_id'");
oci_execute($sql);

if(($row = oci_fetch_row($sql)) != false )
{
	$user_id = $row[0];
	$user_mode = $row[2];
	
	if ($user_mode == 'Offline')
	{
		$has_offline = '1';
	}
	else
	{
		$has_offline = '0';
	}
	
	$sql8 = oci_parse($conn, "SELECT max(userlocation_id) FROM userlocation");
	$result8 = oci_execute($sql8);
	$row8 = oci_fetch_row($sql8);
	$userlocation_id_nextval = $row8[0];
	$userlocation_id_nextval++;
	
	$sql3 = oci_parse($conn, "INSERT INTO userlocation
	(userlocation_id, id, longitude, latitude, address) 
	VALUES (:userlocation_id, :user_id, :longitude, :latitude, :address)");
	oci_bind_by_name($sql3, ':userlocation_id', $userlocation_id_nextval);
	oci_bind_by_name($sql3, ':user_id', $user_id);
	oci_bind_by_name($sql3, ':longitude', $longitude);
	oci_bind_by_name($sql3, ':latitude', $latitude);
	oci_bind_by_name($sql3, ':address', $address);
	oci_execute($sql3);
	
	$sql1 = oci_parse($conn, "SELECT * FROM macaddress WHERE user_id='$user_id' AND is_deleted=0");
	oci_execute($sql1);
		
	if(($row1 = oci_fetch_row($sql1)) != false)
	{

		$sql6 = oci_parse($conn, "SELECT * FROM macaddress WHERE user_id='$user_id' AND deactivate_status=0");
		oci_execute($sql6);
		
		if(($row6 = oci_fetch_row($sql6)) != false)
		{
				
			$mac = $row6[3];
			if ($macaddress == $mac)
			{
				//echo "Mac address is ok";
				$mac_status = '1';
				//$mac_status = $mac_status; 
				$alldata['mac_status']=$mac_status;
				//$mac_status= $has_offline;
				$alldata['has_offline']=$has_offline;

			//	echo $mac_status;
			}
			else
			{
				//echo "Mac is already present. Contact Administrator";
				$sql4 = oci_parse($conn, "UPDATE macaddress SET deactivate_status=1 WHERE user_id='$user_id'");
				oci_execute($sql4);
				
				$sql5 = oci_parse($conn, "UPDATE users SET deactivate_status=1 WHERE id='$user_id'");
				oci_execute($sql5);
		
				$mac_status = '2';
				$alldata['mac_status']=$mac_status;
				// echo $mac_status;
			}
		}
		else
		{
			//echo "Access Denied";
			$mac_status = '0';
			$alldata['mac_status']=$mac_status;
		// 	echo $mac_status;
		}
	}
	else
	{
		$sql7 = oci_parse($conn, "SELECT max(mac_id) FROM macaddress");
		$result7 = oci_execute($sql7);
		$row7 = oci_fetch_row($sql7);
		$macaddress_id_nextval = $row7[0];
		$macaddress_id_nextval++;
		
		$sql2 = oci_parse($conn, "INSERT INTO macaddress
		(mac_id, user_id, device_name, mac, is_deleted, deactivate_status, creation_date, update_date, created_by, updated_by, longitude, latitude, address) 
		VALUES (:macaddress_id, :user_id, :devicename, :macaddress, 0, 0, CURRENT_DATE, CURRENT_DATE, :user_id, :user_id, :longitude, :latitude, :address)");
		oci_bind_by_name($sql2, ':macaddress_id', $macaddress_id_nextval);
		oci_bind_by_name($sql2, ':user_id', $user_id);
		oci_bind_by_name($sql2, ':devicename', $devicename);
		oci_bind_by_name($sql2, ':macaddress', $macaddress);
		oci_bind_by_name($sql2, ':longitude', $longitude);
		oci_bind_by_name($sql2, ':latitude', $latitude);
		oci_bind_by_name($sql2, ':address', $address);
		$result = oci_execute($sql2);

		if (!$result) {
            $err = oci_error($query);
            echo htmlentities($err['message']);
            die;
		}
		
	//	return 1;
		//echo "Mac address inserted";
		$mac_status = '1';
		$alldata['mac_status']=$mac_status;
		$alldata['has_offline']=$has_offline;
		//$mac_status = $mac_status . $has_offline;
		// echo $mac_status;
	}
	
}
else
{
	//echo "Access Denied";
	$mac_status = '3';
	$alldata['mac_status']=$mac_status;
	// echo $mac_status;
}
echo json_encode($alldata);
oci_close($conn);
?>
