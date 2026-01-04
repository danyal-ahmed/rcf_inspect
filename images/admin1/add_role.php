<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_role']='main_role';
$_SESSION['add_role']='add_role';

$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}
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
        Add Role
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="roles.php">Roles</a></li>
        <li class="active">Add Role</li>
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
                  <label>Role</label>
                  <input type="text" class="form-control" id="role" placeholder="Enter Role" style="width:50%">
                </div>	
                <?php
				
				function loop_array($array = array(), $parent_id = 0){

					if(!empty($array[$parent_id])) {
					echo '<ul>';
						foreach ($array[$parent_id] as $items) {
							echo '<input type="checkbox" value="'.$items[0].'"  name="accessibility">'.$items[1].'<br>';
							loop_array($array, $items[0]);
						}
						echo '</ul>';
					}
				}
			   
			   
				function display_menus_revised(){
$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

					$sql = oci_parse($conn, "SELECT * FROM menu order by menu_id asc");
					$query = oci_execute($sql);				  
					$array = array();
					echo "<br>";
						while(($rows = oci_fetch_row($sql)) != false){
						
							$array[$rows[2]][] = $rows;
							
						}
						
						loop_array($array);
					   
				}
				?>
				<div class="form-group">
                  <label>Accessibility</label><?php display_menus_revised(); ?>
                </div>
				<br>
				<div class="box-footer">
					<button class="btn btn-primary" onclick="add_role()">Save</button>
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
<script src="../bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- DataTables -->
<script src="../bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="../bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- SlimScroll -->
<script src="../bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="../bower_components/fastclick/lib/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../dist/js/demo.js"></script>
<?php 
unset($_SESSION["main_role"]);
unset($_SESSION["add_role"]); 
?>
<script>
function role(){
	
	$.each($("input[name='user']:checked"), function(){
		value = $(this).val();
		alert(value);
	});
	/*
	$.each($("input[name='user']:not(:checked)"), function(){
		value = $(this).val();
		$.post("../db/unassign_role.php",{id:id,value:value}, function(x){
		});
	});
	window.location.href="role_user_assign.php";*/
}
function add_role(){
	var role_id = "";
	var role = document.getElementById("role").value;

	if(role==''){
		alert("Please fill the empty field");
	}
	else{
		$.post("../db/add_role.php",{role:role}, function(x){
		//alert(x);
			if(x!='Failed'){
				alert("Role added successfully");
				$.each($("input[name='accessibility']:checked"), function(){
					value = $(this).val();
					$.post("../db/roles_accessibility.php",{value:value}, function(x){
						//alert(x);
						
					});

				});
				header("location:roles.php");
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
