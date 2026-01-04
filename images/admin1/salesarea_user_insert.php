<?php

				$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

				if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
				{
						//echo "Successfully connected to Oracle<br>";
				}else{
					$err = OCIError();
					echo "Connection failed" . $err[text];
				}

				$res="";
				
			
				$sql_check1 = oci_parse($conn, "select user_id,station_id from user_station where is_deleted=0");
				$result1 = oci_execute($sql_check1);
				
				while($row1 = oci_fetch_row($sql_check1)){
				
$sql_id = oci_parse($conn, "select max(id) from salesarea_user");
oci_execute($sql_id);
$row_id=oci_fetch_row($sql_id);
$id=$row_id[0]+1;

				$sql_check2 = oci_parse($conn, "select salesarea_id from salesarea_station where station_id=$row1[1]");
				$result2 = oci_execute($sql_check2);
				$row2 = oci_fetch_row($sql_check2);

				if($row2[0]!=null){
				$sql_check3 = oci_parse($conn, "select * from salesarea_user where salesarea_id=$row2[0] and user_id=$row1[0] and is_deleted=0");
				$result3 = oci_execute($sql_check3);
				$row3 = oci_fetch_row($sql_check3);
				
				if($row3[0]==null){
				$sqlresult = oci_parse($conn, "insert into salesarea_user(id,user_id,salesarea_id,is_deleted) values (:id,:user_id,:salesarea_id,0)");
				oci_bind_by_name($sqlresult, ':id', $id);
				oci_bind_by_name($sqlresult, ':user_id', $row1[0]);
				oci_bind_by_name($sqlresult, ':salesarea_id', $row2[0]);
				$result = oci_execute($sqlresult);
				}			
				}	
				}
				if($result){
					echo "Records updated";
				}
else{
echo "error";
}

?>
