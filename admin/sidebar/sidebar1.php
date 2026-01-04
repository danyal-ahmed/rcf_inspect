<?php

		$menu_array = array();
		
		if(isset($_SESSION['role_id'])){ 
			$role_id = $_SESSION['role_id']; 
		}
		
		$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.28.151)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))";

		if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
		{
				//echo "Successfully connected to Oracle<br>";
		}else{
			$err = OCIError();
			echo "Connection failed" . $err[text];
		} 

		$sql = oci_parse($conn, "select menu_id from roles_accessibility where role_id = $role_id and is_deleted=0");
		$res = oci_execute($sql);
		
		while($row = oci_fetch_row($sql)){
			$sql1 = oci_parse($conn, "select name from menu where menu_id = $row[0]");
			$res1 = oci_execute($sql1);
			$row1 = oci_fetch_row($sql1);
			$menu_array[] = $row1[0];
		}
?> 

 <!-- Left side column. contains the logo and sidebar -->  
  <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="../images/pso.png" class="img-circle" alt="PSO Image">
        </div>
        <div class="pull-left info">
          <p>Admin</p>
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>
      <!-- search form -->
	  <!--
      <form action="#" method="get" class="sidebar-form">
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="Search...">
          <span class="input-group-btn">
                <button type="submit" name="search" id="search-btn" class="btn btn-flat">
                  <i class="fa fa-search"></i>
                </button>
          </span>
        </div>
      </form>-->
      <!-- /.search form -->
      <!-- sidebar menu: : style can be found in sidebar.less -->
	<ul class="sidebar-menu" data-widget="tree">
		
        <!--<li class="header">MAIN NAVIGATION</li>-->
		<?php if((in_array('Dashboard',$menu_array))){ ?>
		<li class="<?php 
                if(isset($_SESSION['dashboard'])){
                     echo 'active';
                }
          ?>">
          <a href="dashboard.php">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
          </a>
        </li>
		<?php } if((in_array('Stations',$menu_array))){ ?>
		<li class="treeview <?php 
                if(isset($_SESSION['main_station'])){
                     echo 'active';
                }
          ?>">
          <a href="#">
            <i class="fa fa-user"></i> <span>Stations</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="<?php 
                if(isset($_SESSION['stations'])){
                     echo 'active';
                }
          ?>"><a href="stations.php"><i class="fa fa-circle-o"></i>Stations</a></li>
          <li class="<?php 
                if(isset($_SESSION['add_station'])){
                     echo 'active';
                }
          ?>"><a href="add_station.php"><i class="fa fa-circle-o"></i>Add Station</a></li>
		  <li class="<?php 
                if(isset($_SESSION['station_assign'])){
                     echo 'active';
                }
          ?>"><a href="salesarea_station_assign.php"><i class="fa fa-circle-o"></i>Assign Sales Area Stations</a></li>
          </ul>
        </li>
		<?php } if((in_array('Inspections',$menu_array))){ ?>
		<li class="treeview <?php 
                if(isset($_SESSION['main_inspections'])){
                     echo 'active';
                }
          ?>">
          <a href="#">
            <i class="fa fa-user"></i> <span>Inspections</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="<?php 
                if(isset($_SESSION['inspections'])){
                     echo 'active';
                }
          ?>"><a href="inspections.php"><i class="fa fa-circle-o"></i>Inspections</a></li>
          
            <li class="<?php 
                if(isset($_SESSION['blocked_inspections'])){
                     echo 'active';
                }
          ?>"><a href="blocked_inspections.php"><i class="fa fa-circle-o"></i>Blocked Inspections</a></li>
          </ul>
        </li>
		<?php } if((in_array('Divisions',$menu_array))){ ?>
		<li class="treeview <?php 
                if(isset($_SESSION['main_division'])){
                     echo 'active';
                }
          ?>">
          <a href="#">
            <i class="fa fa-user"></i> <span>Divisions</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="<?php 
                if(isset($_SESSION['divisions'])){
                     echo 'active';
                }
          ?>"><a href="divisions.php"><i class="fa fa-circle-o"></i>Divisions</a></li>
          </ul>
        </li>
		<?php } if((in_array('Sales Areas',$menu_array))){ ?>
		<li class="treeview <?php 
                if(isset($_SESSION['main_sales_area'])){
                     echo 'active';
                }
          ?>">
          <a href="#">
            <i class="fa fa-user"></i> <span>Sales Areas</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="<?php 
                if(isset($_SESSION['sales_areas'])){
                     echo 'active';
                }
          ?>"><a href="sales_areas.php"><i class="fa fa-circle-o"></i>Sales Areas</a></li>
		  <li class="<?php 
                if(isset($_SESSION['blocked_sales_areas'])){
                     echo 'active';
                }
          ?>"><a href="blocked_sales_areas.php"><i class="fa fa-circle-o"></i>Inactive Sales Areas</a></li>
          </ul>
        </li>
		<?php } if((in_array('Roles',$menu_array))){ ?>
		<li class="treeview <?php 
                if(isset($_SESSION['main_role'])){
                     echo 'active';
                }
          ?>">
          <a href="#">
            <i class="fa fa-user"></i> <span>Roles</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="<?php 
                if(isset($_SESSION['roles'])){
                     echo 'active';
                }
          ?>"><a href="roles.php"><i class="fa fa-circle-o"></i>Roles</a></li>
          <li class="<?php 
                if(isset($_SESSION['add_role'])){
                     echo 'active';
                }
          ?>"><a href="add_role.php"><i class="fa fa-circle-o"></i>Add Role</a></li>
          </ul>
        </li>
		<?php } if((in_array('Users',$menu_array))){ ?>
		<li class="treeview <?php 
			if(isset($_SESSION['main_user'])){
				 echo 'active';
			}
          ?>">
          <a href="#">
            <i class="fa fa-user"></i> <span>Users</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="<?php 
                if(isset($_SESSION['users'])){
                     echo 'active';
                }
          ?>"><a href="users.php"><i class="fa fa-circle-o"></i>Users</a></li>
          <li class="<?php 
                if(isset($_SESSION['add_user'])){
                     echo 'active';
                }
          ?>"><a href="add_user.php"><i class="fa fa-circle-o"></i>Add User</a></li>
		<!--  <li class="<?php 
                if(isset($_SESSION['station_assign'])){
                     echo 'active';
                }
          ?>"><a href="station_user_assign.php"><i class="fa fa-circle-o"></i>Assign Station Users</a></li>-->
		  <li class="<?php 
                if(isset($_SESSION['blocked_users'])){
                     echo 'active';
                }
          ?>"><a href="blocked_users.php"><i class="fa fa-circle-o"></i>Blocked Users</a></li>
		  <li class="<?php 
                if(isset($_SESSION['user_devices'])){
                     echo 'active';
                }
          ?>"><a href="user_devices.php"><i class="fa fa-circle-o"></i>User Devices</a></li>
		  <li class="<?php 
                if(isset($_SESSION['blocked_user_devices'])){
                     echo 'active';
                }
          ?>"><a href="blocked_user_devices.php"><i class="fa fa-circle-o"></i>Blocked User Devices</a></li>
          </ul>
        </li>
		<?php } if((in_array('Logs',$menu_array))){ ?>
		<li class="treeview <?php 
                if(isset($_SESSION['main_logs'])){
                     echo 'active';
                }
          ?>">
          <a href="#">
            <i class="fa fa-user"></i> <span>Logs</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="<?php 
                if(isset($_SESSION['logs'])){
                     echo 'active';
                }
          ?>"><a href="logs.php"><i class="fa fa-circle-o"></i>Portal Logs</a></li>
			<li class="<?php 
                if(isset($_SESSION['mobile_logs'])){
                     echo 'active';
                }
          ?>"><a href="mobile_logs.php"><i class="fa fa-circle-o"></i>Mobile Logs</a></li>
          </ul>
        </li>
		<?php } if((in_array('Products',$menu_array))){ ?>
		<li class="treeview <?php 
                if(isset($_SESSION['main_product'])){
                     echo 'active';
                }
          ?>">
          <a href="#">
            <i class="fa fa-user"></i> <span>Products</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="<?php 
                if(isset($_SESSION['products'])){
                     echo 'active';
                }
          ?>"><a href="products.php"><i class="fa fa-circle-o"></i>Products</a></li>
          </ul>
        </li>
		<?php } if((in_array('Products',$menu_array))){ ?>
		<li class="treeview <?php 
                if(isset($_SESSION['main_assignment'])){
                     echo 'active';
                }
          ?>">
          <a href="#">
            <i class="fa fa-user"></i> <span>Assignment</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="<?php 
                if(isset($_SESSION['division_assign'])){
                     echo 'active';
                }
          ?>"><a href="division_user_assign.php"><i class="fa fa-circle-o"></i>Assign Division Users</a></li>
		  <li class="<?php 
                if(isset($_SESSION['user_assign'])){
                     echo 'active';
                }
          ?>"><a href="salesarea_user_assign.php"><i class="fa fa-circle-o"></i>Assign Sales Area Users</a></li>
		  <li class="<?php 
                if(isset($_SESSION['userstation_assign'])){
                     echo 'active';
                }
          ?>"><a href="user_station.php"><i class="fa fa-circle-o"></i>Assign User Stations</a></li>
          </ul>
        </li>
		<?php } ?>
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>