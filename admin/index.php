<?php

?>
<!DOCTYPE html>
<html>
<head>
	<title>RC&F Mobile Inspection Portal</title>
	<?php require_once(dirname(__FILE__).'/includes/includes.php');?>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <b>Inspection</b>
  </div>
  <!-- /.login-logo -->
  
<div class="alert alert-warning alert-dismissible" id="warning_div" style="display: none;">
	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
	<!--<h4><i class="icon fa fa-warning"></i> Alert!</h4>-->
	Incorrect username or password. <br>
	Please try again...
</div>
<div class="alert alert-danger alert-dismissible" id="connection_div" style="display: none;">
	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
	<!--<h4><i class="icon fa fa-warning"></i> Alert!</h4>-->
	Connection Failed.<br>
	Please try again...
</div>
  <div class="login-box-body">
    <p class="login-box-msg"><b>Admin Login</b></p>

      <div class="form-group has-feedback">
        <input type="text" id="user_name" class="form-control" placeholder="Email" onkeypress="return searchKeyPress(event);">
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
        <input type="password" id="password" class="form-control" placeholder="Password" onkeypress="return searchKeyPress(event);">
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
      <div class="row">
        <div class="col-xs-8">
          <div class="checkbox icheck">
            <label>
              <input type="checkbox"> Remember Me
            </label>
          </div>
        </div>
        <!-- /.col -->
        <div class="col-xs-4">
          <button id="loginBtn" onclick="login()" class="btn btn-primary btn-block btn-flat">Sign In</button>
        </div>
        <!-- /.col -->
      </div>
	<!--
    <div class="social-auth-links text-center">
      <p>- OR -</p>
      <a href="#" class="btn btn-block btn-social btn-facebook btn-flat"><i class="fa fa-facebook"></i> Sign in using
        Facebook</a>
      <a href="#" class="btn btn-block btn-social btn-google btn-flat"><i class="fa fa-google-plus"></i> Sign in using
        Google+</a>
    </div>

    <a href="#">I forgot my password</a><br>
    <a href="register.html" class="text-center">Register a new membership</a>
	-->
  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->

			  
<!-- jQuery 3 -->
<script src="../bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="../plugins/iCheck/icheck.min.js"></script>
<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' // optional
    });
  });
  
 function searchKeyPress(e)
 {
	e = e || window.event;
	if (e.keyCode == 13)
	{
		document.getElementById('loginBtn').click();
		return false;
	}
	return true;
 }
 
  function login(){
	var user_name = document.getElementById("user_name").value;
	var password = document.getElementById("password").value;
	
	$.post("../db/login_authentication.php",{user_name:user_name,password:password}, function(x){  
		//alert(x);
		if(x.includes("Connection Failed")==true){
			document.getElementById("connection_div").style.display = 'block';
		}
		else if(x=='Success'){
			window.location.href="dashboard.php";
		}
		else{
			document.getElementById("warning_div").style.display = 'block';
		}
	});
  }
</script>
</body>
</html>
