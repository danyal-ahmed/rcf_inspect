<!DOCTYPE html>
<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_visit_plan']='main_visit_plan';
$_SESSION['edit_visit_plan']='edit_visit_plan';
 
$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$id = $_GET['visit_plan_id'];

$sql = oci_parse($conn, "select * from visit_plans where is_deleted=0 and visit_plan_id=$id");			
$res = oci_execute($sql);
$row = oci_fetch_row($sql);

$loc_type = '';
$loc_code = '';

if($row[2]!=0){
	$loc_type = 'station';
	$sql2 = oci_parse($conn, "select * from stations where is_deleted=0 and id=$row[2]");
	$res2 = oci_execute($sql2);
	$row2 = oci_fetch_row($sql2);
	$loc_code = $row2[2];
}
else if($row[3]!=0){
	$loc_type = 'storage';
	$sql2 = oci_parse($conn, "select * from storage_locations where is_deleted=0 and storage_location_id=$row[3]");
	$res2 = oci_execute($sql2);
	$row2 = oci_fetch_row($sql2);
	$loc_code = $row2[2];
}

$sql1 = oci_parse($conn, "select * from users where is_deleted=0");			
$res1 = oci_execute($sql1);

$sql2 = oci_parse($conn, "select * from products where is_deleted=0");			
$res2 = oci_execute($sql2);

?>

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
        Edit Visit Plan
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="visit_plans.php">Visit Plans</a></li>
        <li class="active">Edit Visit Plan</li>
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
                  <label>Username</label>
				  <select class="form-control" id="username">
                    <?php while($row1 = oci_fetch_row($sql1)){ ?>
                    <option value="<?php echo $row1[0]; ?>" <?php if($row1[0]==$row[1]) echo "selected"; ?>><?php echo $row1[1]; ?></option>
					<?php } ?>
                  </select><br>
				  <label>Location Code</label>
                  <input type="text" class="form-control" id="loc_code" value="<?php echo $loc_code; ?>" /><br>
				  <label>Location Type</label>
				  <input type="text" class="form-control" id="loc_type" value="<?php echo $loc_type; ?>" /><br>
				  <label>Visit Date</label>
				  <input type="text" class="form-control" id="visit_date" value="<?php echo $row[4]; ?>" /><br>
				  <label>Visit Time</label>
				  <input type="text" class="form-control" id="visit_time" value="<?php echo $row[5]; ?>" /><br>
                </div>
				<div class="box-footer">
					<button class="btn btn-primary" onclick="edit_visit_plan(<?php echo $id; ?>)">Update</button>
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

  <!-- Edit the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<?php require_once(dirname(__FILE__).'/scripts/scripts.php');?>
<?php 
unset($_SESSION["main_visit_plan"]);
unset($_SESSION["edit_visit_plan"]); 
?>
<script>
function edit_visit_plan(id){
	var loc_code = document.getElementById("loc_code").value;
	var loc_type = document.getElementById("loc_type").value;
	var visit_date = document.getElementById("visit_date").value;
	var visit_time = document.getElementById("visit_time").value;
	var userid = document.getElementById("username").value;

	if(loc_code=='' || loc_type=='' || visit_date=='' || visit_time=='' || userid==''){
		alert("Please fill the empty fields");
	}
	else{
		$.post("../db/edit_visit_plan.php",{id:id,loc_code:loc_code,loc_type:loc_type,visit_date:visit_date,
		visit_time:visit_time,userid:userid}, function(x){
			//alert(x);
			if(x=='Success'){
				window.location.href="visit_plans.php";
			}
			else{
				alert("Visit Plan already exists. Please enter again...");
			}
		}); 
	}
}
</script>

</body>
</html>
