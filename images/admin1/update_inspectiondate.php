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
				
			
				$sql = oci_parse($conn, "select * from inspections where deactivate_status=0");
				$result = oci_execute($sql);
				
				while($row = oci_fetch_row($sql)){
				
					$sql1 = oci_parse($conn, "select inspectiondate from inspections where inspection_id=$row[0]");
					$result1 = oci_execute($sql1);
					$row1 = oci_fetch_row($sql1);
					
					$parts = explode(" ",$row1[0]);
					$date = $parts[0];
					$time = $parts[1];
					
					$sql2 = oci_parse($conn, "update inspections set inspectiondate='$date', inspectiontime='$time' where inspection_id=$row[0]");
					$result2 = oci_execute($sql2);							
					
				}
				if($result2){
					echo "Records updated";
				}
else{
echo "error";
}

?>
