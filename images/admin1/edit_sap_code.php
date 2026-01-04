<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
//$_SESSION['main_station']='main_station';
$station_id = $_SESSION['stationId'];

$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

$sql = oci_parse($conn, "select * from stations where id=$station_id and is_deleted=0");
$res = oci_execute($sql); 
$row = oci_fetch_array($sql);

?>
<!DOCTYPE html>
<html>
<head>
	<title>Retail Mobile Inspection Portal</title>
	<?php require_once(dirname(__FILE__).'/includes/includes.php');?>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once(dirname(__FILE__).'/header/header.php');?>		  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Edit SAP Code
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="stations.php">Stations</a></li>
        <li class="active">Edit Station</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-primary">
            <!-- /.box-header -->
            <!-- form start -->
            
            <div class="box-body">
				<div class="col-md-6">
				<div class="form-group">
                  <label>Retail Outlet Code</label>
                  <input type="number" class="form-control" id="outlet_code" style="width:30%" value="<?php echo $row['OUTLET_CODE'];?>">
                </div>
				<div class="form-group">
                  <label>Note</label>
                  <textarea class="form-control" id="note"></textarea>
                </div>
				<div class="box-footer">
				<?php 
					
				?>
					<button class="btn btn-primary" onclick="update(<?php echo $row['OUTLET_CODE'];?>)">Update</button>
				</div>
				</div>
              <!-- /.box-body -->

			</div>
          </div>
          <!-- /.box -->
        </div>

      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php require_once(dirname(__FILE__).'/sidebar/sidebar.php'); ?>
  <?php require_once(dirname(__FILE__).'/footer/footer.php');?>

  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<?php require_once(dirname(__FILE__).'/scripts/scripts.php');?>
<?php
	unset($_SESSION["main_station"]);
?>

<script>

function update(id){
	var previous_code = id;
	var current_code = document.getElementById("outlet_code").value;
	var note = document.getElementById("note").value;

	if(outlet_code==''){
		alert("Please fill the empty fields");
	}
	else{
		$.post("../db/edit_sap_code.php",{previous_code:previous_code,current_code:current_code,note:note}, function(x){
		//alert(x);
			if(x=='Success'){
				alert("SAP code updated successfully");
				window.location.href="edit_sap_code.php";
				
			}
			else{
				alert("Retail code already exists. Please enter again...");
			}
		}); 
	}
}

</script>

</body>
</html>
