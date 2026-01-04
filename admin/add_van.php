<!DOCTYPE html>
<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_van']='main_van';
$_SESSION['add_van']='add_van';
 
$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

?>

<html>
<head>
	<title>RC&F Mobile Inspection Portal</title>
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
        Add Van
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="vans.php">Vans</a></li>
        <li class="active">Add Van</li>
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
                  <label>Van Registration No.</label>
                  <input type="text" class="form-control" id="van_reg_num" placeholder="Enter Van Registration No." /><br>
				  <label>Van Description</label>
                  <textarea class="form-control" id="desc" rows="5" placeholder="Enter Van Description"></textarea>
                </div>
				<div class="box-footer">
					<button class="btn btn-primary" onclick="add_van()">Submit</button>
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
unset($_SESSION["main_van"]);
unset($_SESSION["add_van"]); 
?>
<script>
function add_van(){
	var van_reg_num = document.getElementById("van_reg_num").value;
	var desc = document.getElementById("desc").value;

	if(van_reg_num==''){
		alert("Please fill the empty fields");
	}
	else{
		$.post("../db/add_van.php",{van_reg_num:van_reg_num,desc:desc}, function(x){
			//alert(x);
			if(x=='Success'){
				window.location.href="vans.php";
			}
			else{
				alert("Van already exists. Please enter again...");
			}
		}); 
	}
}
</script>

</body>
</html>
