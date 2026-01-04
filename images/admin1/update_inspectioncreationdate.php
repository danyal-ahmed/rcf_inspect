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
				
			
				$sql = oci_parse($conn, "select * from inspectiotest");
				$result = oci_execute($sql);
				
				while($row = oci_fetch_row($sql)){
				
					$sql1 = oci_parse($conn, "update inspections set creation_date='$row[1]' where inspection_id=$row[0]");
					$result1 = oci_execute($sql1);											
					
				}
				if($result1){
					echo "Records updated";
				}
else{
echo "error";
}

?>
