<?php
 
$wsdl = "/inspection/sap/MI_MOB_RCNF_EXPENSEService.wsdl"; 

$paramArray = array( "login" => "pisuper", 
                                         "password" => "lotus123", 
                                         "CLIENT" => "500", 
                                            'cache_wsdl' => WSDL_CACHE_NONE ); 

$client = new SoapClient($wsdl, $paramArray); 

$parameters = new stdclass; 

$date_from = date('Y-m-d');
$date_from_new = date('Ymd',strtotime($date_from . ' -730 day'));
$date_to = date('Y-m-d', strtotime($date_from));
$date_to_new = date('Ymd',strtotime($date_to . ' -730 day'));
$parameters->IM_SDATE = $date_from_new; 
$parameters->IM_EDATE = $date_to_new;
$parameters->IM_CONTROLLING_AREA ="PSOC";

try { 
   //$response = $client->MI_MOB_RCNF_EXPENSE_OBService(); 
    //echo 'Calling Function:'; 
    $response = $client->__getFunctions(); 
	$response = $client->MI_MOB_RCNF_EXPENSE($parameters);
	
 $db = "//172.16.28.29:1521/ORA11G";
if($conn = oci_connect('inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
} 
 $var = $response->RETURN_DATA->item;
     if(!empty($var)){
    //print_r($var);
    foreach ($var as $value) {
		
	// getting latest ID, as auto increment does not work in oracle
	$sqlId = oci_parse($conn, "SELECT max(ID) FROM SAP_COST_ELEMENTS");
	$resultId = oci_execute($sqlId);
	$rowId = oci_fetch_row($sqlId);
	$expense_id = $rowId[0]; 	// highest expense id present
	$expense_id++; 	// increments in the expense id
	
         $site_code=0;
         date_default_timezone_set('Asia/Karachi');
         $kostl = $value->KOSTL; // cost center code
         $cost_center_txt = $value->COST_CENTER_TXT; // cost center name
         $kstar = $value->KSTAR; // element code
         $budat = $value->BUDAT; //date of cost
         $wkgbtr= $value->WKGBTR;  // amount
    
	$sql = oci_parse($conn, "INSERT INTO SAP_COST_ELEMENTS
(ID,SITE_CODE,COST_CENTER_CODE,COST_CENTER_NAME,ELEMENT_CODE,COST_DATE,AMOUNT)
			VALUES (:id, :site_code, :cost_center_code, :cost_center_name, :element_code, :cost_date, :amount)");
		oci_bind_by_name($sql, ':id', $expense_id);
		oci_bind_by_name($sql, ':site_code', $site_code);
		oci_bind_by_name($sql, ':cost_center_code', $kostl);
		oci_bind_by_name($sql, ':cost_center_name', $cost_center_txt);
		oci_bind_by_name($sql, ':element_code', $kstar);	
		oci_bind_by_name($sql, ':cost_date', $budat);	
		oci_bind_by_name($sql, ':amount', $wkgbtr);	
	if (!$sql) {
		$e = oci_error($conn);  // For oci_parse errors pass the connection handle
		echo $e;
	}
	$res = oci_execute($sql);
	if($res){
		oci_commit($conn);
		//echo "records inserted";
	}else{
		//echo "records not inserted";
	}
	}
	//}
	}
}
catch (SoapFault $fault) { 
    echo '<pre>'; 
   print_r($fault); 
    echo '</pre>'; 
    exit; 
} 
?> 
