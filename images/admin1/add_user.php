<!DOCTYPE html>
<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_user']='main_user';
$_SESSION['add_user']='add_user';

	/*
	if(!isset($_SESSION['user_name'])){
		header("Location: index.php");
	}*/
  
$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

$sql = oci_parse($conn, "select * from roles where is_deleted=0 order by id asc");
$res = oci_execute($sql);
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
        Add User
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="users.php">Users</a></li>
        <li class="active">Add User</li>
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
                  <label>User Roles</label>
                  <select class="form-control" id="user_role">
                    <option>Select</option>
					<?php 
					while($row = oci_fetch_row($sql)){ ?>
						<option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option><?php
					}
					?>
                  </select>
                </div>						
                <div class="form-group">
                  <label>Full Name</label>
                  <input type="text" class="form-control" id="full_name" placeholder="Enter User Name">
                </div>
				<div class="form-group">
                  <label>User ID</label>
                  <input type="text" class="form-control" id="user_name" placeholder="Enter User ID">
                </div>
				<div class="form-group">
                  <label>User Mode</label>
                  <select class="form-control" id="user_mode">
                    <option>Online</option>
                    <option>Offline</option>
                  </select>
                </div>
				<div class="form-group">
                  <label for="contact">Contact</label>
                  <input type="text" class="form-control" id="contact" placeholder="Enter Contact Number" maxlength="11">
                </div>				
                <div class="form-group">
                  <label for="password">Password</label>
                  <input type="password" class="form-control" id="password" placeholder="Password">
                </div>

                <div class="form-group">
                  <label for="confirm_password">Confirm Password</label>
                  <input type="password" class="form-control" id="confirm_password" placeholder="Confirm Password">
                </div>
				<div class="box-footer">
					<button class="btn btn-primary" onclick="add_user()">Submit</button>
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
unset($_SESSION["main_user"]);
unset($_SESSION["add_user"]); 
?>
<script>
function add_user(){
	var user_role = document.getElementById("user_role").value;
	var full_name = document.getElementById("full_name").value;
	var user_name = document.getElementById("user_name").value;
	var user_mode = document.getElementById("user_mode").value;
	var contact = document.getElementById("contact").value;
	var password = document.getElementById("password").value;
	var confirm_password = document.getElementById("confirm_password").value;

	if(user_role=='Select' || full_name=='' || user_name=='' || user_mode=='' || password=='' || confirm_password==''){
		alert("Please fill the empty fields");
	}
	else if(contact!='' && contact.length<11){
		alert("Contact number entered is invalid! Please enter again");
	}
	else if(password!=confirm_password){
		alert("Passwords don't match! Please enter again");
	}
	else{
		$.post("../db/add_user.php",{user_role:user_role,full_name:full_name,user_name:user_name,user_mode:user_mode,
		contact:contact,password:password,confirm_password:confirm_password}, function(x){
		alert(x);
			if(x=='Success'){
				//alert("User added successfully");
				window.location.href="users.php";
			}
			else{
				alert("User ID already exists. Please enter again...");
			}
		}); 
	}
}
</script>

</body>
</html>
