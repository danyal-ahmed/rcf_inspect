<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
//$_SESSION['main_role']='main_role';

$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

//$checkedboxes = array();

$role_id = $_GET['role_id'];

				
$sql1 = oci_parse($conn, "select role from roles where id=$role_id and is_deleted=0");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);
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
        Edit Role
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="roles.php">Roles</a></li>
        <li class="active">Edit Role</li>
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
                  <input type="text" class="form-control" id="role" style="width:50%" value="<?php echo $row1[0]; ?>">
                </div>	
                <?php
				
				function loop_array($array = array(), $parent_id = 0){
$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}
					
					$role_id = $_GET['role_id'];
					
					$checkedboxes = array();
					
					$sql = oci_parse($conn, "select menu_id from roles_accessibility where role_id=$role_id and is_deleted=0");
					$res = oci_execute($sql);
					while($row = oci_fetch_array($sql)){
						$checkedboxes[] = $row[0];
					}

					if(!empty($array[$parent_id])) {
						echo '<ul>';
						foreach ($array[$parent_id] as $items) {?>
							<input type="checkbox" value="<?php echo $items[0]; ?>"  name="accessibility" <?php echo (in_array($items[0],$checkedboxes)) ? 'checked' : '';?>><?php echo $items[1]; ?><br>
							<?php						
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
					<button class="btn btn-primary" onclick="edit(<?php echo $role_id; ?>)">Save</button>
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

<script>

function $_GET(param) {
    var vars = {};
    window.location.href.replace( location.hash, '' ).replace(
        /[?&]+([^=&]+)=?([^&]*)?/gi, // regexp
        function( m, key, value ) { // callback
            vars[key] = value !== undefined ? value : '';
        }
    );
    if ( param ) {
        return vars[param] ? vars[param] : null;
    }
    return vars;
}

function edit(id){
	var role = document.getElementById("role").value;
	if(role==''){
		alert("Please fill the empty field");
	}
	else{
		$.post("../db/edit_role.php",{role:role,id:id}, function(x){
		//alert(x);
			if(x=='Success'){
				$.each($("input[name='accessibility']:checked"), function(){
					value = $(this).val();
					$.post("../db/assign_role.php",{id:id,value:value}, function(x){
						location.reload();
					});
				});
				$.each($("input[name='accessibility']:not(:checked)"), function(){
					value = $(this).val();
					$.post("../db/unassign_role.php",{id:id,value:value}, function(x){
						location.reload();
					});
				});
				//alert("Role details updated successfully");
				//location.reload();
			}
			else{
				alert("Role already exists! Please try again...");
			}
		});	
	}
}
	
$(document).ready(function() {
	var id = $_GET('role_id');
	
	$.post("../db/set_role.php",{id:id}, function(x){
		//alert(x);
	});		
	
});
</script>

</body>
</html>
