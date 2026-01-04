<?php 



				$db = "//172.16.28.29:1521/ORA11G";

				if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
				{
						//echo "Successfully connected to Oracle<br>";
				}else{
					$err = oci_error();
					echo "Connection failed" . $err['text'];
				}

				$res="";
				
			
				$sql = oci_parse($conn, "select inspection_id,inspectiondate from inspections");
				$result = oci_execute($sql);
				
				while($row = oci_fetch_row($sql)){
					
					$testdate = date('d-m-Y', strtotime($row[1]));
					
					$sql2 = oci_parse($conn, "update inspections set test_date='$testdate' where inspection_id=$row[0]");
					$result2 = oci_execute($sql2);							
					
				}
				if($result2){
					echo "Records updated";
				}
else{
echo "error";
}

?>
