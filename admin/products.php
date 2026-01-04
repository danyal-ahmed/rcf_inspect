<?php
require_once(dirname(__FILE__) . '/header/header_session.php');
$_SESSION['main_product'] = 'main_product';
$_SESSION['products'] = 'products';

$role_id = $_SESSION['role_id'];

$role = $_SESSION['role'];

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
  $user_id = $_SESSION['user_id'];
  $issuperadmin = $_SESSION['issuperadmin'];
  $isadmin = $_SESSION['isadmin'];

  $sql_id = oci_parse($conn, "select max(id) from logs");
  $res_id = oci_execute($sql_id);
  $row_id = oci_fetch_row($sql_id);
  $id = $row_id[0] + 1;

  $sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Products',:user_id,CURRENT_TIMESTAMP,0,'Products')");
  oci_bind_by_name($sql_logs, ':id', $id);
  oci_bind_by_name($sql_logs, ':user_id', $user_id);
  $res_logs = oci_execute($sql_logs);
} else {
  $err = oci_error();
  echo "Connection failed" . $err['text'];
}

$sql = oci_parse($conn, "select * from products where is_deleted=0 order by id asc");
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
          Products
          <small></small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="#">Products</a></li>
          <li class="active">Products</li>
        </ol>
      </section>
      <div style="padding-left:12px;padding-top:10px">
        <?php
        if ($issuperadmin == 1) { ?>
          <button class="btn btn-success topBtn" onclick="product()"><span class="glyphicon glyphicon-plus"></span> Add Product</button>
          <button class="btn btn-danger topBtn" onclick="Delete()">Delete</button><?php } else if ($isadmin == 1) {
                                                                                  if ($role !== 'RC&F Admin') {  ?>
            <button class="btn btn-success topBtn" onclick="product()"><span class="glyphicon glyphicon-plus"></span> Add Product</button><?php }
                                                                                                                                      } ?>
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
                        <th></th>
                        <th>Product</th>
                        <th width="25%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      while ($row = oci_fetch_array($sql)) { ?>
                        <tr>
                          <td><input type="checkbox" name="table_checkbox" value="<?php echo $row[0]; ?>"></td>
                          <td><?php echo $row[1]; ?></td>
                          <td>
                            <?php if ($issuperadmin == 1) { ?><button class="btn btn-warning topBtn" onclick="edit(<?php echo $row[0]; ?>)"><span class="glyphicon glyphicon-edit"></span></button>
                              <button class="btn btn-danger topBtn" onclick="remove(<?php echo $row[0]; ?>)"><span class="glyphicon glyphicon-remove"></span></button>
                              <button class="btn btn-success topBtn" onclick="product_price(<?php echo $row[0]; ?>)">Set Price</button><?php } else if ($isadmin == 1) { ?>
                              <!-- <button class="btn btn-warning topBtn" onclick="edit(<?php //echo $row[0]; ?>)"><span class="glyphicon glyphicon-edit"></span></button> -->
                              <?php } ?>
                          </td>
                        </tr>
                      <?php } ?>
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
                <!-- /.box-body -->
              </div>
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

    <div id="add_product_modal" class="modal fade" role="dialog">
      <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <center>
              <h3 class="modal-title">Add Product</h3>
            </center>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label>Product Name</label>
              <input type="text" class="form-control" id="name" placeholder="Enter Product Name" style="width:50%">
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-primary" onclick="add_product()">Submit</button>
          </div>
        </div>

      </div>
    </div>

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
  unset($_SESSION["main_product"]);
  unset($_SESSION["products"]);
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

    function product() {
      $("#add_product_modal").modal();
    }

    function add_product() {
      var name = document.getElementById("name").value;

      if (name == '') {
        alert("Please fill the empty field");
      } else {
        $.post("../db/add_product.php", {
          name: name
        }, function(x) {
          //alert(x);
          if (x == 'Success') {
            //alert("Product added successfully");
            location.reload();
          } else {
            alert("Product already exists. Please enter again...");
          }
        });
      }
    }

    function edit(id) {
      window.location = 'edit_product.php?product_id=' + id;
    }

    function remove(id) {
      //alert(id);

      $.post("../db/delete_products.php", {
        id: id
      }, function(x) {
        if (x == 'Success') {
          location.reload();
        }
      });
    }

    function product_price(id) {
      window.location.href = "product_price.php?product_id=" + id;
    }

    function Delete() {

      var listTable = $('#example1').dataTable();  
      var rowcollection =  listTable.$("input[name='table_checkbox']:checked", {"page": "all"});

      rowcollection.each(function(index, elem) {
        value = $(elem).val();
        $.post("../db/delete_products.php", {
          id: value
        }, function(x) {
          location.reload();
        });

      });


    }
  </script>
</body>

</html>