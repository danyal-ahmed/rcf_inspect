<?php

/**
 * A class file to connect to database
 */
class DB_CONNECT {

    // constructor
    function __construct() {
        // connecting to database
        $this->connect();
    }

    // destructor
    function __destruct() {
        // closing db connection
        $this->close();
    }

    /** 
     * Function to connect with database
     */
    function connect() {
        $db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;
/*
	if($con = oci_connect('Inspection', 'DBadmin54321', $db))
	{
	        echo "Successfully connected to Oracle<br>";
	     
	}
	else
	{
		$err = OCIError();
		echo "Connection failed" . $err[text];

	}*/
$con = oci_connect('Inspection', 'DBadmin54321', $db);
	return $con;
    }

    function close() {
        // closing db connection
		//pg_close();
    }


}

