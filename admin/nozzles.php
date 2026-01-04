``<?php
  require_once(dirname(__FILE__) . '/header/header_session.php');
  //$_SESSION['main_station']='main_station';

  $role_id = $_SESSION['role_id'];

  $db = "//172.16.28.29:1521/ORA11G";

  if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
    $user_id = $_SESSION['user_id'];
    $issuperadmin = $_SESSION['issuperadmin'];
    $isadmin = $_SESSION['isadmin'];

    $sql_id = oci_parse($conn, "select max(id) from logs");
    $res_id = oci_execute($sql_id);
    $row_id = oci_fetch_row($sql_id);
    $id = $row_id[0] + 1;

    $sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Nozzles',:user_id,CURRENT_TIMESTAMP,0,'Nozzles')");
    oci_bind_by_name($sql_logs, ':id', $id);
    oci_bind_by_name($sql_logs, ':user_id', $user_id);
    $res_logs = oci_execute($sql_logs);
  } else {
    $err = oci_error();
    echo "Connection failed" . $err['text'];
  }

  if (isset($_SESSION['tankId'])) {
    $tank_id = $_SESSION['tankId'];
  } else {
    $tank_id = $_GET['tank_id'];
  }

  $sql_station = oci_parse($conn, "select station_id from tanks where id = $tank_id ");
  $res_station = oci_execute($sql_station);
  $row_station = oci_fetch_array($sql_station);
  $station_id = $row_station['STATION_ID'];

  $sql_station = oci_parse($conn, "select send_to_qa from stations where is_deleted=0 and is_blocked=0 and id = $station_id ");
  $res_station = oci_execute($sql_station);
  $row_station = oci_fetch_array($sql_station);
  $send_to_qa = $row_station['SEND_TO_QA'];



  $sql = oci_parse($conn, "select * from (select * from nozzles where tank_id=$tank_id and is_deleted=0 order by id desc)");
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
          Nozzles
          <small></small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="stations.php">Stations</a></li>
          <li><a href="tanks.php">Tanks</a></li>
          <li class="active">Nozzles</li>
        </ol>
      </section>
      <div style="padding-left:12px;padding-top:10px">
        <?php
        $check_role = oci_parse($conn, "select role from roles where id=$role_id");
        $res_check_role = oci_execute($check_role);
        $row_check_role = oci_fetch_array($check_role);
        $role = strtoupper($row_check_role[0]);
        if ($role == 'ADMIN') { ?>
          <button class="btn btn-danger" onclick="Delete()">Delete Nozzles</button> <?php } ?>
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
              <div class="box-body">
                <div class="table-responsive">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Nozzle Name</th>
                        <th>Nozzle Number</th>
                        <th>Product</th>
                        <th>Unit</th>
                        <th>Opening Balance</th>
                        <th>Current Volume</th>
                        <th>Previous Volume</th>
                        <th>Max Quantity</th>
                        <th width="25%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      while ($row = oci_fetch_array($sql)) {
                        $sql1 = oci_parse($conn, "select name from products where id=$row[PRODUCT_ID]");
                        $res1 = oci_execute($sql1);
                        $row1 = oci_fetch_array($sql1);

                        $sql2 = oci_parse($conn, "select nozzle_reading from nozzlesreadings where nozzle_id=$row[ID] order by inspection_id desc");
                        $res2 = oci_execute($sql2);
                        $row2 = oci_fetch_array($sql2);
                        $row_previousreading = oci_fetch_array($sql2); ?>
                        <tr>
                          <td><input type="checkbox" name="table_checkbox" value="<?php echo $row[0]; ?>"></td>
                          <td><?php echo $row['NAME']; ?></td>
                          <td><?php echo $row['NOZZLE_NUMBER']; ?></td>
                          <td><?php echo $row1['NAME']; ?></td>
                          <td><?php echo $row['UNIT']; ?></td>
                          <td><?php echo $row['OPENING_BALANCE']; ?></td>
                          <td><?php echo $row2['NOZZLE_READING']; ?></td>
                          <td><?php echo $row_previousreading['NOZZLE_READING']; ?></td>
                          <td><?php echo $row['MAX_QUANTITY']; ?></td>
                          <td>
                            <?php if ($issuperadmin == 1) { ?>

                              <?php
                              if ($send_to_qa == 0) { ?>

                                <button class="btn btn-warning" onclick="edit(<?php echo $row[0]; ?>)"><span class="glyphicon glyphicon-edit"></span></button>
                                <button class="btn btn-danger" onclick="remove(<?php echo $row[0]; ?>)"><span class="glyphicon glyphicon-remove"></span></button> <?php } ?>
                            <?php } ?>
                          </td>
                        </tr>
                      <?php } ?>
                    </tbody>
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

    function edit(id) {
      //alert(id);
      $.post("post_nozzle.php", {
        id: id
      }, function(x) {
        if (x == 'Success') {
          window.location.href = "edit_nozzle.php?nozzle_id=" + id;
          //$("#edit_tank_modal").modal();
        }
      });
    }

    function remove(id) {
      //alert(id);

      $.post("../db/delete_nozzle.php", {
        id: id
      }, function(x) {
        if (x == 'Success') {
          //alert("Station deleted successfully");
          location.reload();
        }
      });
    }

    function Delete() {

      $.each($("input[name='table_checkbox']:checked"), function() {
        value = $(this).val();
        $.post("../db/delete_nozzle.php", {
          id: value
        }, function(x) {
          location.reload();
        });

      });

    }
  </script>
</body>

</html>