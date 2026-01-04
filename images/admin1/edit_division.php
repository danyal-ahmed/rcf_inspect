<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
//$_SESSION['main_station']='main_station';
//$_SESSION['add_station']='add_station';

$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}
/*
if(isset($_SESSION['division_id'])){
	$division_id = $_SESSION['division_id'];
}
else{*/
	$division_id = $_GET['division_id'];
//}

$sql = oci_parse($conn, "select * from divisions where id=$division_id");
$res = oci_execute($sql);
$row = oci_fetch_row($sql);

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
        Edit Division
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="divisions.php">Divisions</a></li>
        <li class="active">Edit Division</li>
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
            <br>
            <div class="box-body">
			  <div class="col-md-6">						
                <div class="form-group">
					<label>Division Code</label>
					<input type="text" class="form-control" id="division_code" style="width:50%" value="<?php echo $row[1]; ?>">
				</div>
				<div class="box-footer">
					<button class="btn btn-primary" onclick="edit_division(<?php echo $division_id; ?>)">Update</button>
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
function edit_division(id){
	var name = document.getElementById("division_code").value;
	
	if(name==''){
		alert("Please fill the empty field");
	}
	else{
		$.post("../db/edit_division.php",{name:name,id:id}, function(x){
		//alert(x);
			if(x=='Success'){
				//alert("Division updated successfully");
				window.location.href="divisions.php";
			}
			else{
				alert("Division already exists. Please enter again...");
			}
		}); 
	}
}
</script>

</body>
</html>
