<?php

		$menu_array = array();
		
		if(isset($_SESSION['role_id'])){ 
			$role_id = $_SESSION['role_id'];
			$full_name = $_SESSION['full_name'];			
		}
		
    $db = "//172.16.28.29:1521/ORA11G";

    if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
    {
            //echo "Successfully connected to Oracle<br>";
    }else{
      $err = oci_error();
      echo "Connection failed" . $err['text'];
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
          <p><?php echo $full_name; ?></p>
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
		  <?php if((in_array('Add Station',$menu_array))){ ?>
          <li class="<?php 
                if(isset($_SESSION['add_station'])){
                     echo 'active';
                }
          ?>"><a href="add_station.php"><i class="fa fa-circle-o"></i>Add Station</a></li>
		  <?php } ?>
		  <?php if((in_array('Blocked Stations',$menu_array))){ ?>
          <li class="<?php 
                if(isset($_SESSION['blocked_stations'])){
                     echo 'active';
                }
          ?>"><a href="blocked_stations.php"><i class="fa fa-circle-o"></i>Blocked Stations</a></li>
		  <?php } ?>
		  <?php if((in_array('Assign Sales Area Stations',$menu_array))){ ?>
		  <li class="<?php 
                if(isset($_SESSION['station_assign'])){
                     echo 'active';
                }
          ?>"><a href="salesarea_station_assign.php"><i class="fa fa-circle-o"></i>Assign Sales Area Stations</a></li>
		  <?php } ?>
      <?php
          if ((in_array('UC Stations', $menu_array))) { ?>
               <li class="<?php
                              if (isset($_SESSION['uc_stations'])) {
                                   echo 'active';
                              }
                              ?>"><a href="uc_stations.php"><i class="fa fa-circle-o"></i>UC Stations</a></li>
          <?php } ?>

        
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
            <!-- <li class="<?php 
                if(isset($_SESSION['inspections'])){
                     echo 'active';
                }
          ?>"><a href="inspections.php"><i class="fa fa-circle-o"></i>Inspections</a></li>
			<?php if((in_array('Blocked Inspections',$menu_array))){ ?>
            <li class="<?php 
                if(isset($_SESSION['blocked_inspections'])){
                     echo 'active';
                }
          ?>"><a href="blocked_inspections.php"><i class="fa fa-circle-o"></i>Blocked Inspections</a></li>
		  <?php } ?>
		  <?php if((in_array('General Inspections',$menu_array))){ ?>
            <li class="<?php 
                if(isset($_SESSION['general_inspections'])){
                     echo 'active';
                }
          ?>"><a href="general_inspections.php"><i class="fa fa-circle-o"></i>General Inspections</a></li>
		  <?php } ?>
		  <?php if((in_array('Quantity Monitoring',$menu_array))){ ?>
            <li class="<?php 
                if(isset($_SESSION['quantity_monitoring'])){
                     echo 'active';
                }
          ?>"><a href="quantity_monitoring.php"><i class="fa fa-circle-o"></i>Quantity Monitoring</a></li>
		  <?php } ?>
		  <?php if((in_array('Price Monitoring',$menu_array))){ ?>
            <li class="<?php 
                if(isset($_SESSION['price_monitoring'])){
                     echo 'active';
                }
          ?>"><a href="price_monitoring.php"><i class="fa fa-circle-o"></i>Price Monitoring</a></li>
		  <?php } ?> -->
		  <?php if((in_array('FIR Inspections',$menu_array))){ ?>
            <li class="<?php 
                if(isset($_SESSION['fir_inspections'])){
                     echo 'active';
                }
          ?>"><a href="fir_inspections.php"><i class="fa fa-circle-o"></i>FIR Inspections</a></li>
		  <?php } ?>
		  <?php if((in_array('UNVRO Inspection',$menu_array))){ ?>
            <li class="<?php 
                if(isset($_SESSION['ucnvro_inspections'])){
                     echo 'active';
                }
          ?>"><a href="ucnvro_inspections.php"><i class="fa fa-circle-o"></i>UCNVRO Inspections</a></li>
		  <?php } ?>
		  <?php if((in_array('Next Inspection Edit',$menu_array))){ ?>
            <li class="<?php 
                if(isset($_SESSION['next_inspection_edit'])){
                     echo 'active';
                }
          ?>"><a href="next_inspection_edit.php"><i class="fa fa-circle-o"></i>Next Inspection Edit</a></li>
		  <?php } ?>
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
		  <?php if((in_array('Inactive Sales Areas',$menu_array))){ ?>
		  <li class="<?php 
                if(isset($_SESSION['blocked_sales_areas'])){
                     echo 'active';
                }
          ?>"><a href="blocked_sales_areas.php"><i class="fa fa-circle-o"></i>Inactive Sales Areas</a></li>
		  <?php } ?>
          </ul>
        </li>
		<?php } if((in_array('Departments',$menu_array))){ ?>
		<li class="treeview <?php 
                if(isset($_SESSION['main_department'])){
                     echo 'active';
                }
          ?>">
          <a href="#">
            <i class="fa fa-user"></i> <span>Departments</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="<?php 
                if(isset($_SESSION['departments'])){
                     echo 'active';
                }
          ?>"><a href="departments.php"><i class="fa fa-circle-o"></i>Departments</a></li>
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
		  <?php if((in_array('Add Role',$menu_array))){ ?>
          <li class="<?php 
                if(isset($_SESSION['add_role'])){
                     echo 'active';
                }
          ?>"><a href="add_role.php"><i class="fa fa-circle-o"></i>Add Role</a></li>
		  <?php } ?>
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
		  <?php if((in_array('Add User',$menu_array))){ ?>
          <li class="<?php 
                if(isset($_SESSION['add_user'])){
                     echo 'active';
                }
          ?>"><a href="add_user.php"><i class="fa fa-circle-o"></i>Add User</a></li>
		  <?php } if((in_array('Blocked Users',$menu_array))){ ?>
		  <li class="<?php 
                if(isset($_SESSION['blocked_users'])){
                     echo 'active';
                }
          ?>"><a href="blocked_users.php"><i class="fa fa-circle-o"></i>Blocked Users</a></li>
		  <?php } if((in_array('User Devices',$menu_array))){ ?>
		  <li class="<?php 
                if(isset($_SESSION['user_devices'])){
                     echo 'active';
                }
          ?>"><a href="user_devices.php"><i class="fa fa-circle-o"></i>User Devices</a></li>
		  <?php } if((in_array('Blocked User Devices',$menu_array))){ ?>
		  <li class="<?php 
                if(isset($_SESSION['blocked_user_devices'])){
                     echo 'active';
                }
          ?>"><a href="blocked_user_devices.php"><i class="fa fa-circle-o"></i>Blocked User Devices</a></li>
		  <?php } if((in_array('Online Users',$menu_array))){ ?>
		  <li class="<?php 
                if(isset($_SESSION['online_users'])){
                     echo 'active';
                }
          ?>"><a href="online_users.php"><i class="fa fa-circle-o"></i>Online Users</a></li>
		  <?php } ?>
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
			<?php if((in_array('Portal Logs',$menu_array))){ ?>
            <li class="<?php 
                if(isset($_SESSION['logs'])){
                     echo 'active';
                }
          ?>"><a href="logs.php"><i class="fa fa-circle-o"></i>Portal Logs</a></li>
			<?php } if((in_array('Mobile Logs',$menu_array))){ ?>
			<li class="<?php 
                if(isset($_SESSION['mobile_logs'])){
                     echo 'active';
                }
          ?>"><a href="mobile_logs.php"><i class="fa fa-circle-o"></i>Mobile Logs</a></li>
			<?php } ?>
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
		<?php } if((in_array('Assignment',$menu_array))){ ?>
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
			<?php if((in_array('Assign Division Users',$menu_array))){ ?>
            <li class="<?php 
                if(isset($_SESSION['division_assign'])){
                     echo 'active';
                }
          ?>"><a href="division_user_assign.php"><i class="fa fa-circle-o"></i>Assign Division Users</a></li>
		  <?php } if((in_array('Assign Sales Area Users',$menu_array))){ ?>
		  <li class="<?php 
                if(isset($_SESSION['user_assign'])){
                     echo 'active';
                }
          ?>"><a href="salesarea_user_assign.php"><i class="fa fa-circle-o"></i>Assign Sales Area Users</a></li>
		  <?php } if((in_array('Assign User Stations',$menu_array))){ ?>
		  <li class="<?php 
                if(isset($_SESSION['userstation_assign'])){
                     echo 'active';
                }
          ?>"><a href="user_station.php"><i class="fa fa-circle-o"></i>Assign User Stations</a></li>
		  <?php } if((in_array('Assign User Storage',$menu_array))){ ?>
		  <li class="<?php 
                if(isset($_SESSION['userstorage_assign'])){
                     echo 'active';
                }
          ?>"><a href="user_storage.php"><i class="fa fa-circle-o"></i>Assign User Storage</a></li>
		  <?php } ?>
          </ul>
        </li>
		<?php } if((in_array('General Questions',$menu_array))){ ?>
		<li class="treeview <?php 
                if(isset($_SESSION['main_question'])){
                     echo 'active';
                }
          ?>">
          <a href="#">
            <i class="fa fa-user"></i> <span>General Questions</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="<?php 
                if(isset($_SESSION['general_questions'])){
                     echo 'active';
                }
          ?>"><a href="general_questions.php"><i class="fa fa-circle-o"></i>General Questions</a></li>
		  <?php if((in_array('Question Choices',$menu_array))){ ?>
		  <li class="<?php 
                if(isset($_SESSION['question_choices'])){
                     echo 'active';
                }
          ?>"><a href="question_choices.php"><i class="fa fa-circle-o"></i>Question Choices</a></li>
		  <?php } if((in_array('Question Categories',$menu_array))){ ?>
		  <li class="<?php 
                if(isset($_SESSION['question_categories'])){
                     echo 'active';
                }
          ?>"><a href="question_categories.php"><i class="fa fa-circle-o"></i>Question Categories</a></li>
		  <?php } if((in_array('Question SubCategories',$menu_array))){ ?>
		  <li class="<?php 
                if(isset($_SESSION['question_subcategories'])){
                     echo 'active';
                }
          ?>"><a href="question_subcategories.php"><i class="fa fa-circle-o"></i>Question SubCategories</a></li>
		  <?php } ?>
          </ul>
        </li>
		<?php } if((in_array('Storage Locations',$menu_array))){ ?>
		<li class="treeview <?php 
                if(isset($_SESSION['main_storage_location'])){
                     echo 'active';
                }
          ?>">
          <a href="#">
            <i class="fa fa-user"></i> <span>Storage Locations</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="<?php 
                if(isset($_SESSION['storage_locations'])){
                     echo 'active';
                }
          ?>"><a href="storage_locations.php"><i class="fa fa-circle-o"></i>Storage Locations</a></li>
          </ul>
        </li>
		<?php } /*if((in_array('Visit Plans',$menu_array))){ ?>
		<li class="treeview <?php 
                if(isset($_SESSION['main_visit_plan'])){
                     echo 'active';
                }
          ?>">
          <a href="#">
            <i class="fa fa-user"></i> <span>Visit Plans</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="<?php 
                if(isset($_SESSION['visit_plans'])){
                     echo 'active';
                }
          ?>"><a href="visit_plans.php"><i class="fa fa-circle-o"></i>Visit Plans</a></li>
          </ul>
        </li>
		<?php } */
          ?>
        <?php if((in_array('Under Construction Report',$menu_array))){ ?>
	    	<li class="<?php 
                if(isset($_SESSION['under_construction_report'])){
                     echo 'active';
                }
          ?>">
          <a href="under-construction-report.php">
            <i class="fa fa-book"></i> <span>Under Construction Report</span>
          </a>
        </li>
        <?php } ?>

        <?php if((in_array('FIR Consolidated Report',$menu_array))){ ?>
    		<li class="<?php 
                if(isset($_SESSION['fir_report'])){
                     echo 'active';
                }
          ?>">
          <a href="fir-report.php">
            <i class="fa fa-book"></i> <span>FIR Consolidated Report</span>
          </a>
        </li>
        <?php } ?>


        <?php if((in_array('Zero Inspection Report - UC',$menu_array))){ ?>
	    	<li class="<?php 
                if(isset($_SESSION['zero_inspection_report_uc'])){
                     echo 'active';
                }
          ?>">
          <a href="zero-inspection-report-uc.php">
            <i class="fa fa-book"></i> <span>Zero Inspection Report - UC</span>
          </a>
        </li>
        <?php } ?>

        <?php if((in_array('Zero Inspection Report - FIR',$menu_array))){ ?>
    		<li class="<?php 
                if(isset($_SESSION['zero_inspection_report_fir'])){
                     echo 'active';
                }
          ?>">
          <a href="zero-inspection-report-fir.php">
            <i class="fa fa-book"></i> <span>Zero Inspection Report - FIR</span>
          </a>
        </li>
        <?php } ?>

        <?php if((in_array('SAP Expense Report',$menu_array))){ ?>
    		<li class="<?php 
                if(isset($_SESSION['sap_expense_report'])){
                     echo 'active';
                }
          ?>">
          <a href="sap-expense-report.php">
            <i class="fa fa-book"></i> <span>SAP Expense Report</span>
          </a>
        </li>
        <?php } ?>


      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>