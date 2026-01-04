<!DOCTYPE html>
<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_test']='main_test';
$_SESSION['edit_test']='edit_test';
 
$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$van_test_id = $_GET['test_id'];

$sql = oci_parse($conn, "select * from van_tests where is_deleted=0 and van_test_id=$van_test_id");			
$res = oci_execute($sql);
$row = oci_fetch_row($sql);

$sql1 = oci_parse($conn, "select * from van_test_type where is_deleted=0");			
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
        Edit Test
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="tests.php">Tests</a></li>
        <li class="active">Edit Test</li>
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
				  <select class="form-control" id="test_type">
                    <?php while($row1 = oci_fetch_row($sql1)){ ?>
                    <option value="<?php echo $row1[0]; ?>" <?php if($row1[0]==$row[10]) echo 'selected="selected"'; ?>><?php echo $row1[1]; ?></option>
					<?php } ?>
                  </select><br>
				  <label>Product</label>
				  <select class="form-control" id="product">
                    <?php 
					while($row2 = oci_fetch_row($sql2)){ ?>
                    <option value="<?php echo $row2[0]; ?>" <?php if($row2[0]==$row[11]) echo 'selected="selected"'; ?>><?php echo $row2[1]; ?></option>
					<?php } ?>
                  </select><br>
				  <label>Test Name</label>
                  <input type="text" class="form-control" id="test_name" value="<?php echo $row[1]; ?>" /><br>
				  <label>Test Method</label>
				  <input type="text" class="form-control" id="test_method" value="<?php echo $row[2]; ?>" /><br>
				  <label>Benchmark Value1</label>
				  <input type="number" class="form-control" id="benchmark_value1" value="<?php echo $row[3]; ?>" /><br>
				  <label>Benchmark Value2</label>
				  <input type="number" class="form-control" id="benchmark_value2" value="<?php echo $row[4]; ?>" /><br>
				  <label>Accepted Difference</label>
				  <input type="number" class="form-control" id="accepted_difference" value="<?php echo $row[7]; ?>" /><br>
				  <label>Observation</label>
                  <textarea class="form-control" id="observation" rows="5" ><?php echo $row[6]; ?></textarea>
                </div>
				<div class="box-footer">
					<button class="btn btn-primary" onclick="edit_test(<?php echo $van_test_id; ?>)">Update</button>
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
unset($_SESSION["edit_test"]); 
?>
<script>
function edit_test(id){
	var test_type = document.getElementById("test_type").value;
	var product = document.getElementById("product").value;
	var test_name = document.getElementById("test_name").value;
	var test_method = document.getElementById("test_method").value;
	var benchmark_value1 = document.getElementById("benchmark_value1").value;
	var benchmark_value2 = document.getElementById("benchmark_value2").value;
	var accepted_difference = document.getElementById("accepted_difference").value;
	var observation = document.getElementById("observation").value;

	if(test_name=='' || test_method=='' || benchmark_value1=='' || benchmark_value2=='' || accepted_difference=='' || observation==''){
		alert("Please fill the empty fields");
	}
	else{
		$.post("../db/edit_test.php",{id:id,test_type:test_type,product:product,test_name:test_name,test_method:test_method,
		benchmark_value1:benchmark_value1,benchmark_value2:benchmark_value2,
		accepted_difference:accepted_difference,observation:observation}, function(x){
			if(x=='Success'){
				window.location.href="tests.php";
			}
			else{
				alert("Test already exists. Please enter again...");
			}
		}); 
	}
}
</script>

</body>
</html>
