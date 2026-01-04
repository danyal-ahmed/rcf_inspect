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
				
			
				$sql = oci_parse($conn, "select * from calculation");
				$result = oci_execute($sql);
				
				while($row = oci_fetch_array($sql)){
					
					$f = $row['COL_F'];
					$e = $row['COL_E'];
					$d = $row['COL_D'];
					
					//$ed = ($e/$d)*100;
					$average = (($f-$e)/$d)*(100);					
					//$average = number_format($avg1, 2, '.', ',');
					//$average='1';  
					echo $average."<br>";		
					$sql1 = oci_parse($conn, "update calculation set col_average=$average where id=$row[ID]");
					$result1 = oci_execute($sql1);											
					
				}
				if($result1){
					echo "Records updated";
				}
else{
echo "error";
}

?>
