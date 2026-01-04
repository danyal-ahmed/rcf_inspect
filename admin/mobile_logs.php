<?php
require_once(dirname(__FILE__) . '/header/header_session.php');
$_SESSION['main_logs'] = 'main_logs';
$_SESSION['mobile_logs'] = 'mobile_logs';

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
  $user_id = $_SESSION['user_id'];

  $sql_id = oci_parse($conn, "select max(id) from logs");
  $res_id = oci_execute($sql_id);
  $row_id = oci_fetch_row($sql_id);
  $id = $row_id[0] + 1;

  $sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Mobile Logs',:user_id,CURRENT_TIMESTAMP,0,'Logs')");
  oci_bind_by_name($sql_logs, ':id', $id);
  oci_bind_by_name($sql_logs, ':user_id', $user_id);
  $res_logs = oci_execute($sql_logs);
} else {
  $err = oci_error();
  echo "Connection failed" . $err['text'];
}
$sqld = oci_parse($conn, "select department_id from departments where is_deleted=0 and department_name = 'RCF'");
$resd = oci_execute($sqld);
$rowd = oci_fetch_row($sqld);
$department_id = $rowd[0];

$sql = oci_parse($conn, "select distinct user_id from mobile_logs where is_deleted=0");
$res = oci_execute($sql);

?>

<!DOCTYPE html>
<html>

<head>
  <?php require_once(dirname(__FILE__) . '/includes/datatables_include.php'); ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php require_once(dirname(__FILE__) . '/header/header.php'); ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <h1>
          Mobile Logs
          <small></small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="#">Logs</a></li>
          <li class="active">Mobile Logs</li>
        </ol>
      </section>
      <div style="padding-left:12px;padding-top:10px">
        <!--<button class="btn btn-danger" onclick="Delete()">Delete</button>-->
      </div>
      <!-- Main content -->
      <section class="content">
        <div class="row">
          <div class="col-xs-12">

            <div class="box">
              <!--
			<div class="box-header">
			  <center>
              <h3 class="box-title">Data Table</h3>
			  </center>
            </div>-->
              <!-- /.box-header -->
              <div class="table-responsive">
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Users</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      while ($row = oci_fetch_row($sql)) {
                        $sql1 = oci_parse($conn, "select id,full_name from users where id=$row[0] and is_deleted=0 and department_id=$department_id order by id asc");
                        $res1 = oci_execute($sql1);
                        while ($row1 = oci_fetch_row($sql1)) {
                      ?>
                          <tr>
                            <td><?php echo $row1[1]; ?></td>
                            <td><button class="btn btn-primary" id="<?php echo $row1[0]; ?>" onclick="history(<?php echo $row1[0]; ?>)">History</button>
                              <!--<button class="btn btn-danger" onclick="remove(<?php echo $row1[0]; ?>)">Delete History</button>-->
                            </td>
                          </tr>
                      <?php }
                      } ?>
                    </tbody>
                    <!--
                <tfoot>
                <tr>
                  <th>Rendering engine</th>
                  <th>Browser</th>
                  <th>Platform(s)</th>
                  <th>Engine version</th>
                  <th>CSS grade</th>
                </tr>
                </tfoot>-->
                  </table>
                </div>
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
  unset($_SESSION["main_logs"]);
  unset($_SESSION["mobile_logs"]);
  ?>
  <script>
    $(function() {
      $('#example1').DataTable()
      $('#example2').DataTable({
        'paging': true,
        'lengthChange': false,
        'searching': false,
        'ordering': true,
        'info': true,
        'autoWidth': false
      })
    })

    function history(id) {
      //document.getElementById(id).style.background='#000000';
      //window.location.href='email.php';
      window.location.href = 'mobile_logs_history.php?user_id=' + id;
    }

    function remove(id) {
      //alert(id);

      $.post("../db/delete_logusers.php", {
        id: id
      }, function(x) {
        if (x == 'Success') {
          location.reload();
        }
      });
    }

    function Delete() {
      $.each($("input[name='table_checkbox']:checked"), function() {
        value = $(this).val();
        $.post("../db/delete_logusers.php", {
          id: value
        }, function(x) {
          location.reload();
        });
      });

    }
  </script>
</body>

</html>