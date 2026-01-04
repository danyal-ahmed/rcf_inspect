<!DOCTYPE html>
<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_test']='main_test';
$_SESSION['edit_test_type']='edit_test_type';
 
$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$test_type_id = $_GET['test_type_id'];

$sql = oci_parse($conn, "select * from van_test_type where is_deleted=0 and van_test_type_id=$test_type_id");			
$res = oci_execute($sql);
$row = oci_fetch_row($sql);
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
        Edit Test Type
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="test_types.php">Test Types</a></li>
        <li class="active">Edit Test Type</li>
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
                  <label>Test Type</label>
                  <input type="text" class="form-control" id="test_type" value="<?php echo $row[1]; ?>" />
                </div>
				<div class="box-footer">
					<button class="btn btn-primary" onclick="edit_test_type(<?php echo $test_type_id; ?>)">Submit</button>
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
unset($_SESSION["main_test"]);
unset($_SESSION["edit_test_type"]); 
?>
<script>
function edit_test_type(id){
	var test_type = document.getElementById("test_type").value;

	if(test_type==''){
		alert("Please fill the empty fields");
	}
	else{
		$.post("../db/edit_test_type.php",{id:id,test_type:test_type}, function(x){
			if(x=='Success'){
				window.location.href="test_types.php";
			}
			else{
				alert("Test Type already exists. Please enter again...");
			}
		}); 
	}
}
</script>

</body>
</html>
