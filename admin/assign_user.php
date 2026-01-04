<?php
require_once(dirname(__FILE__) . '/header/header_session.php');

$_SESSION['main_assignment'] = 'main_assignment';

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
  $user_id = $_SESSION['user_id'];

  $sql_id = oci_parse($conn, "select max(id) from logs");
  $res_id = oci_execute($sql_id);
  $row_id = oci_fetch_row($sql_id);
  $id = $row_id[0] + 1;

  $sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Sales Area User Assignment',:user_id,CURRENT_TIMESTAMP,0,'Assignment')");
  oci_bind_by_name($sql_logs, ':id', $id);
  oci_bind_by_name($sql_logs, ':user_id', $user_id);
  $res_logs = oci_execute($sql_logs);
} else {
  $err = oci_error();
  echo "Connection failed" . $err['text'];
}

$checkedboxes = array();
$users = array();

$salesarea_id = $_GET['salesarea_id'];

/* $sqld = oci_parse($conn, "select department_id from departments where is_deleted=0 and department_name = 'HSE'");
$resd = oci_execute($sqld);
$rowd = oci_fetch_row($sqld); */
$department_id = 61;

$sql = oci_parse($conn, "select id,user_name,full_name,role_id from users where is_deleted=0 and deactivate_status=0 and department_id=$department_id order by id desc");
$res = oci_execute($sql);

$sql_check = oci_parse($conn, "select u.id,u.user_name,u.full_name,u.role_id from users u, salesarea_user su where u.id=su.user_id and su.salesarea_id=$salesarea_id and u.deactivate_status=0 and u.is_deleted=0 and su.is_deleted=0 and u.department_id=$department_id order by su.id desc");
$res_check = oci_execute($sql_check);
/*
$sql_check = oci_parse($conn, "select u.id,u.user_name,u.full_name,u.role_id from (select distinct u.id,u.user_name,u.full_name,u.role_id from users u, salesarea_user su where u.id=su.user_id and su.salesarea_id=$salesarea_id and su.is_deleted=0 ) order by su.id desc");
$res_check = oci_execute($sql_check);*/

$sql1 = oci_parse($conn, "select user_id from salesarea_user where salesarea_id=$salesarea_id and is_deleted=0");
$res1 = oci_execute($sql1);
while ($row1 = oci_fetch_row($sql1)) {
  $checkedboxes[] = $row1[0];
}
?>
<!DOCTYPE html>
<html>

<head>
  <?php require_once(dirname(__FILE__) . '/includes/datatables_include.php'); ?>

  <style>
    * {
      box-sizing: border-box;
    }

    #myInput {
      width: 100%;
      font-size: 16px;
      padding: 7px 15px 7px 15px;
      border: 1px solid #ddd;
      margin-bottom: 12px;
    }

    table,
    th,
    td {
      border: 1px solid #ECECEC;
      border-collapse: collapse;
    }

    th,
    td {
      padding: 15px;
    }
  </style>

</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php require_once(dirname(__FILE__) . '/header/header.php'); ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <h1>
          Users
          <small></small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="salesarea_user_assign.php">Assign Sales Area Users</a></li>
          <li><a href="#">Users</a></li>
        </ol>
      </section>
      <div style="padding-left:12px;padding-top:10px">
        <button class="btn btn-success" onclick="save()">Save</button>
      </div>
      <!-- Main content -->
      <section class="content">
        <div class="row">
          <div class="col-xs-12">

            <div class="box">
              <br>
              <div class="col col-lg-4">
              </div>
              <div class="col col-lg-5">
              </div>
              <div class="col col-lg-3">
                <!-- <input type="text" id="myInput" placeholder="Search" title="Type in a name"> -->
              </div>
              <!--
			<div class="box-header">
			  <center>
              <h3 class="box-title">Data Table</h3>
			  </center>
            </div>-->
              <!-- /.box-header -->
              <div class="box-body">
                <table id="myTable" class="table table-bordered table-striped" style="width:100%">
                  <thead>
                    <tr>
                      <th>User ID</th>
                      <th>Username</th>
                      <th>Role</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $btnCount = 1;
                    while ($row_check = oci_fetch_row($sql_check)) {
                      $users[] = $row_check[0];

                      $sql2 = oci_parse($conn, "select role from roles where id=$row_check[3] and is_deleted=0");
                      $res2 = oci_execute($sql2);
                      $row2 = oci_fetch_row($sql2); ?>
                      <tr>
                        <td><?php echo $row_check[1]; ?></td>
                        <td><?php echo $row_check[2]; ?></td>
                        <td><?php echo $row2[0]; ?></td>
                        <td><button id="btnId<?php echo $btnCount; ?>" class="btn btn-success" value="<?php echo $row_check[0]; ?>" onclick="unassign_user('<?php echo $salesarea_id; ?>','<?php echo $row_check[0]; ?>','<?php echo "assign"; ?>','<?php echo "btnId" . $btnCount; ?>')">Assign</button></td>
                      </tr>
                    <?php $btnCount++;
                    }  ?>
                    <?php
                    $btnCount = 1;
                    while ($row = oci_fetch_row($sql)) {
                      if (in_array($row[0], $users)) {
                      } else {
                        $sql2 = oci_parse($conn, "select role from roles where id=$row[3] and is_deleted=0");
                        $res2 = oci_execute($sql2);
                        $row2 = oci_fetch_row($sql2); ?>
                        <tr>
                          <td><?php echo $row[1]; ?></td>
                          <td><?php echo $row[2]; ?></td>
                          <td><?php echo $row2[0]; ?></td>
                          <td><button id="btnIdUn<?php echo $btnCount; ?>" class="btn btn-danger" value="<?php echo $row[0]; ?>" onclick="assign_user('<?php echo $salesarea_id; ?>','<?php echo $row[0]; ?>','<?php echo "unassign"; ?>','<?php echo "btnIdUn" . $btnCount; ?>')">UnAssign</button></td>
                        </tr>
                    <?php $btnCount++;
                      }
                    }  ?>
                  </tbody>
                </table>
              </div>
              <!-- /.box-body -->
            </div>
            <!-- /.box -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <?php require_once(dirname(__FILE__) . '/sidebar/sidebar.php'); ?>

    <?php require_once(dirname(__FILE__) . '/footer/footer.php'); ?>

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
  <!-- page script -->
  <?php
  unset($_SESSION["main_assignment"]);
  ?>
  <script>
    $("#myInput").keyup(function() {
      var value = this.value.toLowerCase().trim();

      $("table tr").each(function(index) {
        if (!index) return;
        $(this).find("td").each(function() {
          var id = $(this).text().toLowerCase().trim();
          var not_found = (id.indexOf(value) == -1);
          $(this).closest('tr').toggle(!not_found);
          return not_found;
        });
      });
    });


    $(function() {
      //$('#example1').DataTable()
      $('#myTable').DataTable({
        'paging': false,
        'lengthChange': false,
        'searching': true,
        'ordering': false,
        'info': true,
        'autoWidth': true,
        'scrollX': true
      })
    });

    var value;
    var result = "";

    function assign_user(id, value, text, btnId) {

      //alert(btnId);
      $.post("../db/assign_user.php", {
        id: id,
        value: value
      }, function(x) {
        //alert(x);
        document.getElementById(btnId).innerText = 'Assign';
        document.getElementById(btnId).className = "btn btn-success";
      });
    }

    function unassign_user(id, value, text, btnId) {

      $.post("../db/unassign_user.php", {
        id: id,
        value: value
      }, function(x) {
        //alert(x);
        document.getElementById(btnId).innerText = 'UnAssign';
        document.getElementById(btnId).className = "btn btn-danger";
      });
    }

    function save() {
      window.location.href = "salesarea_user_assign.php";
    }
  </script>
</body>

</html>