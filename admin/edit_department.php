<!DOCTYPE html>
<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_dept']='main_dept';
$_SESSION['edit_dept']='edit_dept';
 
$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$department_id = $_GET['department_id'];

$sql = oci_parse($conn, "select * from departments where is_deleted=0 and department_id=$department_id");			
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
        Edit Department
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="departments.php">Departments</a></li>
        <li class="active">Edit Department</li>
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
                  <label>Department Name</label>
                  <input type="text" class="form-control" id="dept_name" value="<?php echo $row[1]; ?>" />
                </div>
				<div class="box-footer">
					<button class="btn btn-primary" onclick="edit_dept(<?php echo $department_id; ?>)">Update</button>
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
unset($_SESSION["main_dept"]);
unset($_SESSION["edit_dept"]); 
?>
<script>
function edit_dept(department_id){
	var dept_name = document.getElementById("dept_name").value;
	
	if(dept_name==''){
		alert("Please fill the empty fields");
	}
	else{
		$.post("../db/edit_department.php",{id:department_id,name:dept_name}, function(x){
			//alert(x);
			if(x=='Success'){
				window.location.href="departments.php";
			}
			else{
				alert("Department already exists. Please try again...");
			}
		}); 
	}
}
</script>

</body>
</html>
