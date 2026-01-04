<?php
require_once(dirname(__FILE__) . '/header/header_session.php');
$_SESSION['main_inspections'] = 'main_inspections';
$_SESSION['next_inspection_edit'] = 'next_inspection_edit';

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
  $user_id = $_SESSION['user_id'];
  $issuperadmin = $_SESSION['issuperadmin'];
  $isadmin = $_SESSION['isadmin'];
} else {
  $err = oci_error();
  echo "Connection failed" . $err['text'];
}
/*
$sqld = oci_parse($conn, "select department_id from departments where is_deleted=0 and department_name = 'HSE'");
$resd = oci_execute($sqld);
$rowd = oci_fetch_row($sqld); */
$department_id = 61;

$sql = oci_parse($conn, "SELECT a.id, a.user_name, MAX(b.field_name) AS field_name
                          FROM users a
                          LEFT JOIN next_inspection_edit b ON a.id = b.user_id AND b.is_deleted = 0
                          WHERE a.is_deleted = 0
                            AND a.deactivate_status = 0
                            AND a.department_id = $department_id
                          GROUP BY a.id, a.user_name 
                          ORDER BY a.id ASC ");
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
          Next Inspection Edit
          <small></small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Next Inspection Edit</li>
        </ol>
      </section>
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
              <div class="box-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Users</th>
                      <th>Allowed</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    while ($row = oci_fetch_array($sql)) {
                    ?>
                      <tr>
                        <td><?php echo $row['USER_NAME']; ?></td>
                        <td>
                          <?php
                          if(!empty($row['FIELD_NAME'])){
                            echo "Yes";
                          }
                          ?>
                        </td>
                        <td><button class="btn btn-primary" onclick="allow(<?php echo $row['ID']; ?>)">Allow Edit</button></td>
                      </tr>
                    <?php } ?>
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
  unset($_SESSION['main_inspections']);
  unset($_SESSION['next_inspection_edit']);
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

    function allow(id) {
      //alert(id);
      $.post("post_sales_area.php", {
        id: id
      }, function(x) {
        if (x == 'Success') {
          window.location.href = 'allow_next_inspection_edit.php?user_id=' + id;
        }
      });
    }
  </script>
</body>

</html>