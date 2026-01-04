<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
//$_SESSION['main_sales_area']='main_sales_area';

$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

$sales_area_id = $_GET['sales_area_id'];


$sql = oci_parse($conn, "select * from sales_areas where id=$sales_area_id");
$res = oci_execute($sql);
$row = oci_fetch_row($sql);
$division_id = $row[2];

$sql1 = oci_parse($conn, "select * from divisions where is_deleted=0 order by id asc");
$res1 = oci_execute($sql1);

$sql2 = oci_parse($conn, "select name from divisions where id=$division_id");
$res2 = oci_execute($sql2);
$row2 = oci_fetch_row($sql2);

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
        Edit Sales Area
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="sales_areas.php">Sales Areas</a></li>
        <li class="active">Edit Sales Area</li>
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
				  <label>Division</label>
				  <select class="form-control" id="division" style="width:50%">
					<option value="<?php echo $row[2]; ?>"><?php echo $row2[0]; ?></option>
					<?php 
					while($row1 = oci_fetch_row($sql1)){ ?>
					<option value="<?php echo $row1[0]; ?>"><?php echo $row1[1]; ?></option>
					<?php } ?>
				  </select>
				</div>
                <div class="form-group">
					<label>Sales Area</label>
					<input type="text" class="form-control" id="sales_area" style="width:50%" value="<?php echo $row[1]; ?>">
				</div>
				<div class="box-footer">
					<button class="btn btn-primary" onclick="edit_sales_area(<?php echo $sales_area_id; ?>)">Update</button>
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
function edit_sales_area(id){
	var name = document.getElementById("sales_area").value;
	var division = document.getElementById("division").value;
	
	if(name==''){
		alert("Please fill the empty field");
	}
	else{
		$.post("../db/edit_sales_area.php",{name:name,division:division,id:id}, function(x){
		//alert(x);
			if(x=='Success'){
				//alert("Sales Area updated successfully");
				window.location.href="sales_areas.php";
			}
			else{
				alert(x);
			}
		}); 
	}
}
</script>

</body>
</html>
