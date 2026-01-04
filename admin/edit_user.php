<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
//$_SESSION['main_user']='main_user';
$user_id = $_GET['user_id'];
$issuperadmin = $_SESSION['issuperadmin'];
$isadmin = $_SESSION['isadmin'];
	
$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$sql = oci_parse($conn, "select * from roles where is_deleted=0 order by id asc");
$res = oci_execute($sql);

$sql1 = oci_parse($conn, "select role_id from users where id=$user_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_row($sql1);

$sql2 = oci_parse($conn, "select id,role from roles where id=$row1[0] and is_deleted=0");
$res2 = oci_execute($sql2);
$row2 = oci_fetch_array($sql2);

$sql3 = oci_parse($conn, "select user_mode from users where id=$user_id");
$res3 = oci_execute($sql3);
$row3 = oci_fetch_array($sql3);

$sql4 = oci_parse($conn, "select * from users where id=$user_id and is_deleted=0");
$res4 = oci_execute($sql4);
$row4 = oci_fetch_array($sql4);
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
        Edit User
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="users.php">Users</a></li>
        <li class="active">Edit User</li>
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
                    <option value="<?php echo $row2['ID']; ?>"><?php echo $row2['ROLE']; ?></option>
                    <?php 
					while($row = oci_fetch_row($sql)){
						if($row[1]!=$row2['ROLE']){?>
						<option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option><?php }
					}
					?>
                  </select>
                </div>
				<?php 
					$sql1 = oci_parse($conn, "select * from departments where is_deleted=0 order by department_id asc");
					$res1 = oci_execute($sql1); ?>
				<div class="form-group">
				<?php if($issuperadmin == 1){ ?>
                  <label>Department</label>
                  <select class="form-control" id="department_id">
                    <?php
					while($row1 = oci_fetch_row($sql1)){ ?>
						<option value="<?php echo $row1[0]; ?>" <?php if($row1[0]==$row4['DEPARTMENT_ID']){ echo "selected"; } ?>><?php echo $row1[1]; ?></option><?php }
					?>
                  </select>
				  <br>
				  <?php } ?>

                  <label for="exampleInputEmail1">Full Name</label>
                  <input type="text" class="form-control" id="full_name" value="<?php echo $row4['FULL_NAME']; ?>">
                
				  <br>
                  <label>User ID</label>
                  <input type="text" class="form-control" id="user_name" value="<?php echo $row4['USER_NAME']; ?>">


				  <br>

				  <?php if($issuperadmin == 1 || $isadmin == 1 || $role == 'Zonal Manager'){ ?>
                  <label>Email</label>
                  <input type="email" class="form-control" id="email" value="<?php echo $row4['EMAIL']; ?>">
				  <br>
				  <?php }
				  else { ?>
                  <input type="hidden" class="form-control" id="email" value="<?php echo $row4['EMAIL']; ?>">
				  <?php } ?>
				  
                  <label>User Mode</label>
                  <select class="form-control" id="user_mode">
					<option value="<?php echo $row3['USER_MODE']; ?>"><?php echo $row3['USER_MODE']; ?></option><?php 
					if('Online'!=$row3['USER_MODE']){?>
					<option>Online</option><?php } else if('Offline'!=$row3['USER_MODE']){ ?>
                    <option>Offline</option><?php } ?>
                  </select>
                
				  <br>
                  <label for="contact">Contact</label>
                  <input type="text" class="form-control" id="contact" value="<?php echo $row4['CONTACT']; ?>" maxlength="11">
                
				  <br>
                  <label for="password">Password</label>
                  <input type="password" class="form-control" id="password" value="<?php echo $row4['PASSWORD']; ?>">
				  
				  <br>
                  <label for="confirm_password">Confirm Password</label>
                  <input type="password" class="form-control" id="confirm_password" value="<?php echo $row4['PASSWORD']; ?>">
				  
				  <br>
                  <input type="radio" id="issuperadmin" name="radAnswer" <?php if($row4['ISSUPERADMIN']==1){ echo "checked"; } ?> <?php if($isadmin==1){ echo "disabled"; } ?>>
				  <label for="confirm_password">Super Admin</label>
				  
				  <br>
                  <input type="radio" id="isadmin" name="radAnswer" <?php if($row4['ISADMIN']==1){ echo "checked"; } ?> <?php if($isadmin==1){ echo "disabled"; } ?>>
				  <label for="confirm_password">Admin</label>
				  
                </div>
				<div class="box-footer">
					<button class="btn btn-primary" onclick="edit_user()">Update</button>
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
var passwordChange= 0;

$('#password').bind('input', function() {
    passwordChange= 1;
});

function edit_user(){
	var current_is_admin = '<?php echo $isadmin ?>';
	var current_is_superadmin = '<?php echo $issuperadmin ?>';
	var user_role = document.getElementById("user_role").value;
	var user_name = document.getElementById("user_name").value;
	var full_name = document.getElementById("full_name").value;
	var user_mode = document.getElementById("user_mode").value;
	var contact = document.getElementById("contact").value;
	var email = document.getElementById("email").value;
	var password = document.getElementById("password").value;
	var confirm_password = document.getElementById("confirm_password").value;
	var issuperadmin = 0;
	var isadmin  =  0;

	var department_id = 61;
	if(current_is_superadmin == 1)
	var department_id = document.getElementById("department_id").value;





	
	if(document.getElementById("issuperadmin").checked == true){
		issuperadmin  =  1;
	}
	
	if(document.getElementById("isadmin").checked == true){
		isadmin  =  1;
	}
	//alert(department_id);
	
	if(user_role=='' || user_name=='' || full_name=='' || user_mode=='' || password=='' || confirm_password==''){
		alert("Please fill the empty fields");
	}
	else if(contact!='' && contact.length<11){
		alert("Contact number entered is invalid! Please enter again");
	}
	else if(password!=confirm_password){
		alert("Passwords don't match! Please enter again");
	}
	else{
		$.post("../db/edit_user.php",{user_role:user_role,department_id:department_id,user_name:user_name,full_name:full_name,user_mode:user_mode,contact:contact,password:password,confirm_password:confirm_password,issuperadmin:issuperadmin,isadmin:isadmin,passwordChange:passwordChange,email:email}, function(x){
		//alert(x);
			if(x=='Success'){
				window.location.href="users.php";
			}
			else{
				alert("Error in updating records! Please try again...");
			}
		}); 
	}
}
</script>

</body>
</html>
