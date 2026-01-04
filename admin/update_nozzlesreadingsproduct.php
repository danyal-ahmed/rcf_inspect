		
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
				
			
				$sql_check1 = oci_parse($conn, "select id,product_id from nozzlesreadings1");
				$result1 = oci_execute($sql_check1);
				
				while($row1 = oci_fetch_row($sql_check1)){

					$sql = oci_parse($conn, "update nozzlesreadings set product_id='$row1[1]' where id=$row1[0]");
					$result = oci_execute($sql);							
					
				}
				if($result){
					echo "Records updated";
				}
				else{
				echo "error";
				}

				?>

