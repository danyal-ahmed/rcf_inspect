  <header class="main-header">
 
    <!-- Logo -->
    <a href="dashboard.php" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini" style="font-size:13px"><b>RC&F</b></span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg" style="font-size:18px"><b>RC&F</b> Inspection Portal</span>
    </a>

    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>
	<h5 style="color: #fff;
	display: inline-block;
    font-size: 24px;
    font-weight: bold;
    left: 0;
    margin: 10px auto;
    right: 0;
    text-align: center;
    top: 10px;
    width: 68%;"> RC&F Mobile Inspection Portal</h5>
      <!-- Navbar Right Menu -->
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <!--<h3><span style="color:white; text-align:center">Retail Mobile Inspection</h3>-->
          
          <li class="dropdown user user-menu">
		  <?php
			$role = $_SESSION['role'];
			$full_name = $_SESSION['full_name'];
		  ?>
		  <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="../images/user.png" class="user-image" alt="Admin Image">
              <span class="hidden-xs"><?php echo $full_name; ?></span>
            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                <img src="../images/user.png" class="img-circle" alt="Admin Image">

                <p><?php echo $role; ?></p>
              </li>

              <!-- Menu Footer-->
              <li class="user-footer"><!--
                <div class="pull-left">
                  <a href="#" class="btn btn-default btn-flat">Profile</a>
                </div>-->
                <div class="pull-right">
                  <a href="../db/logout.php" class="btn btn-default btn-flat">Sign out</a>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </div>

    </nav>
  </header>


  <style>

@media screen and (max-width:469px)
  {

    .content-header {

    margin-top: 12px;
    }

    
    .user-panel {

    margin-top: 20px;
    }
  }

  @media screen and (max-width:768px)
  {

    .topBtn {

      margin-top: 3px !important;
    }
  }

  </style>