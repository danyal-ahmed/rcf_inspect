<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
//$_SESSION['main_station']='main_station';

$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

$nozzle_id = $_GET['nozzle_id'];
$sql = oci_parse($conn, "select * from nozzles where id=$nozzle_id");
$res = oci_execute($sql); 
$row = oci_fetch_array($sql);

$sql1 = oci_parse($conn, "select id,name from products where id=$row[PRODUCT_ID]");
$res1 = oci_execute($sql1); 
$row1 = oci_fetch_array($sql1);

$sql2 = oci_parse($conn, "select id,name from products where is_deleted=0 order by id asc");
$res2 = oci_execute($sql2);

$sql3 = oci_parse($conn, "select nozzle_reading from nozzlesreadings where nozzle_id=$nozzle_id");
$res3 = oci_execute($sql3);
$row3 = oci_fetch_array($sql3);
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
        Edit Nozzle
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="stations.php">Stations</a></li>
        <li><a href="tanks.php">Tanks</a></li>
        <li><a href="nozzles.php">Nozzles</a></li>
        <li class="active">Edit Nozzle</li>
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
				  <label>Nozzle Name</label>
				  <input type="text" class="form-control" id="nozzle_name" style="width:50%" value="<?php echo $row['NAME'];?>">
				</div>
				<div class="form-group">
				  <label>Nozzle Number</label>
				  <input type="text" class="form-control" id="nozzle_number" style="width:30%" value="<?php echo $row['NOZZLE_NUMBER'];?>">
				</div>
				<div class="form-group">
				  <label>Opening Balance</label>
				  <input type="number" class="form-control" id="opening_balance" style="width:30%" value="<?php echo $row['OPENING_BALANCE'];?>">
				</div>
				<div class="form-group">
				  <label>Product</label>
				  <select class="form-control" id="nozzle_product" style="width:30%">
					<option value="<?php echo $row1['ID'];?>"><?php echo $row1['NAME'];?></option>
					<?php 
					while($row2 = oci_fetch_row($sql2)){ 
						if($row2[1]!=$row1['NAME']){?>
						<option value="<?php echo $row2[0]; ?>"><?php echo $row2[1]; ?></option>
					<?php } 
					} ?>
				  </select>
				</div>
				<div class="form-group">
				  <label>Unit</label>
				  <select class="form-control" id="nozzle_unit" style="width:30%">
					<option value="<?php echo $row['UNIT'];?>"><?php echo $row['UNIT'];?></option>
					<?php if('ltr'!=$row['UNIT']){?>
					<option value="ltr">ltr</option><?php } else if('mm'!=$row['UNIT']){?>
					<option value="mm">mm</option><?php } ?>
				  </select>
				</div>
				<div class="form-group">
				  <label>Current Volume</label>
				  <input type="number" class="form-control" id="current_reading" style="width:30%" value="<?php echo $row3['NOZZLE_READING'];?>">
				</div>				
				<div class="form-group" >
				  <label>Maximum Quantity</label>
				  <input type="number" class="form-control" id="max_quantity" style="width:30%" value="<?php echo $row['MAX_QUANTITY'];?>">
				</div>
				<div class="box-footer">
					<button class="btn btn-primary" onclick="edit_nozzle()">Submit</button>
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

<script>

function edit_nozzle(){
	var nozzle_name = document.getElementById("nozzle_name").value;
	var nozzle_number = document.getElementById("nozzle_number").value;
	var opening_balance = document.getElementById("opening_balance").value;
	var nozzle_product = document.getElementById("nozzle_product").value;
	var nozzle_unit = document.getElementById("nozzle_unit").value;
	var current_reading = document.getElementById("current_reading").value;
	var max_quantity = document.getElementById("max_quantity").value;
	
	if(nozzle_name=='' || nozzle_number=='' || opening_balance=='' || nozzle_product=='' || nozzle_unit=='' || current_reading=='' || max_quantity==''){
		alert("Please fill the empty fields");
	}
	else{
		$.post("../db/edit_nozzle.php",{nozzle_name:nozzle_name,nozzle_number:nozzle_number,opening_balance:opening_balance,nozzle_product:nozzle_product,
		nozzle_unit:nozzle_unit,current_reading:current_reading,max_quantity:max_quantity}, function(x){
		//alert(x);
			if(x=='Success'){
				//alert("Nozzle Updated successfully");
				window.location.href="nozzles.php";
			}
			else{
				alert("Failed");
			}
		}); 
	}
}
</script>

</body>
</html>
