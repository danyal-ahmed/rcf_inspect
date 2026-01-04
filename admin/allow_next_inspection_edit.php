<!DOCTYPE html>
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once(dirname(__FILE__) . '/header/header_session.php');
$_SESSION['main_inspections']='main_inspections';
$_SESSION['next_inspection_edit']='next_inspection_edit';

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
  //echo "Successfully connected to Oracle<br>";
} else {
  $err = oci_error();
  echo "Connection failed" . $err['text'];
}

$user_id = trim($_GET['user_id']);

$inspection_type = oci_parse($conn, "select * from users where is_deleted=0 and deactivate_status=0 and id=$user_id ");
$res = oci_execute($inspection_type);
$row = oci_fetch_array($inspection_type);
$user_name = $row['USER_NAME'];
//var_dump($_SESSION);
?>

<html>

<head>
  <title>RC&F Mobile Inspection Portal</title>

  <?php require_once(dirname(__FILE__) . '/includes/includes.php'); ?>

  <link href="../bower_components/select2/dist/css/select2.min.css" rel="stylesheet" />


</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php require_once(dirname(__FILE__) . '/header/header.php'); ?>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <h1>
          Allow Next Inspection Edit
          <small></small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Allow Next Inspection Edit</li>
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

                    <input type="hidden" name="allow_user_id" id="allow_user_id" value="<?php echo $user_id;?>">
                    <br>
                    <label>Username: </label>
                    <?php echo $user_name;?>
                    <br><br>


                    <?php
                    $sql1 = oci_parse($conn, "SELECT a.id, a.user_name, b.inspection_type, b.station_id, b.field_name 
                                                from users a
                                                LEFT JOIN next_inspection_edit b ON a.id = b.user_id AND b.is_deleted = 0
                                                WHERE a.is_deleted = 0
                                                AND a.deactivate_status = 0
                                                AND a.department_id = 61
                                                and a.id = $user_id
                                                ORDER BY a.id ASC                    
                                              "
                                      );
                    $res1 = oci_execute($sql1);
                    while($row = oci_fetch_array($sql1)){
                      if($row['INSPECTION_TYPE'] == 'FIR') {
                        $fir_fields[] = $row['FIELD_NAME'];
                        $fir_station_id = $row['STATION_ID'];
                      }
                      elseif($row['INSPECTION_TYPE'] == 'UCNVRO') {
                        $ucnvro_fields[] = $row['FIELD_NAME'];
                        $ucnvro_station_id = $row['STATION_ID'];
                      }
                    }
                    ?>

                    <?php
                    if($_SESSION['role_id'] == 7 ) { ?>
                    <?php
                    $sql1 = oci_parse($conn, "select * from next_inspection_edit_fields where inspection_type = 'FIR' and is_deleted = 0");
                    $res1 = oci_execute($sql1);
                    $fir_count = oci_fetch_all($sql1, $result_array, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

                    ?>

                    <?php
                    if($fir_count > 0) { ?>
                      <h4><strong>FIR Fields to be Allowed</strong></h4>
                      

                      <br><br>
                      <label>FIR Station</label>
                      <select name="fir_station_id" id="fir_station_id" class="form-control js-select2" style="cursor:pointer">
                        <option value="">Select</option>
                        <?php
                        
                        $sql = oci_parse($conn, "select distinct s.id,s.name from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and s.status is null and us.is_deleted=0 and s.is_deleted=0 and s.is_blocked=0 order by s.name asc");
                        $res = oci_execute($sql);
                        // echo "select distinct s.id,s.name from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and s.status is null and us.is_deleted=0 and s.is_deleted=0 and s.is_blocked=0 order by s.name asc";
                        // die;
                        while($row = oci_fetch_row($sql)){ ?>
                          <option value="<?php echo $row[0];?>" <?php if(isset($fir_station_id) && $fir_station_id == $row[0]) { ?> selected <?php } ?>><?php echo $row[1];?></option>
                          <?php
                        }
                        ?>

                      </select>
                      <br>

                      <?php foreach ($result_array as $row1) { ?>
                        <br>
                        <input type="checkbox" class="fir_fields" name="fir_fields[]" value="<?php echo $row1['FIELD_NAME']; ?>" <?php if(isset($fir_fields) && in_array($row1['FIELD_NAME'], $fir_fields)) { ?> checked <?php } ?>><?php echo $row1['FIELD_NAME']; ?>
                      <?php } ?>
                      <br>
                      <br>
                      <?php
                    }
                    ?>
                    <?php
                          }
                          ?>
                    <hr>

                    <?php
                    // only allow to Super Admin OR Retail Construction Admin
                    if($_SESSION['role_id'] == 7 || $_SESSION['role_id'] == 74) { ?>
                      <?php
                      $sql1 = oci_parse($conn, "select * from next_inspection_edit_fields where inspection_type = 'UCNVRO' and is_deleted = 0");
                      $res1 = oci_execute($sql1);
                      $ucnvro_count = oci_fetch_all($sql1, $result_array, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
                      ?>

                      <?php
                      // echo "select distinct s.id,s.name from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id  and s.status = 'UC' and us.is_deleted=0 and s.is_deleted=0 and s.is_blocked=0 order by s.name asc";

                      if($ucnvro_count > 0) { ?>
                        <h4><strong>UCNVRO Fields to be Allowed</strong></h4>

                        <br><br>
                        <label>UCNVRO Station</label>
                        <select name="ucnvro_station_id" id="ucnvro_station_id" class="form-control js-select2" style="cursor:pointer">
                          <option value="">Select</option>
                          <?php
                          $sql = oci_parse($conn, "select distinct s.id,s.name from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id  and s.status = 'UC' and us.is_deleted=0 and s.is_deleted=0 and s.is_blocked=0 order by s.name asc");
                          $res = oci_execute($sql);

                          while($row = oci_fetch_row($sql)){ ?>
                            <option value="<?php echo $row[0];?>" <?php if(isset($ucnvro_station_id) && $ucnvro_station_id == $row[0]) { ?> selected <?php } ?>><?php echo $row[1];?></option>
                            <?php
                          }
                          ?>

                        </select>
                        <br>

                        <?php
                        foreach ($result_array as $key => $row1) { ?>
                          <br>
                          <input type="checkbox" class="ucnvro_fields" name="ucnvro_fields[]" value="<?php echo $row1['FIELD_NAME']; ?>" <?php if(isset($ucnvro_fields) && in_array($row1['FIELD_NAME'], $ucnvro_fields)) { ?> checked <?php } ?>> <?php echo $row1['FIELD_NAME']; ?>
                        <?php }
                      }
                      ?>

                      <br>
                    <?php } ?>



                  </div>
                  <div class="box-footer">
                    <button class="btn btn-primary" id="submit_button">Submit</button>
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
    <?php require_once(dirname(__FILE__) . '/sidebar/sidebar.php'); ?>
    <?php require_once(dirname(__FILE__) . '/footer/footer.php'); ?>

    <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
    <div class="control-sidebar-bg"></div>
  </div>
  <!-- ./wrapper -->

  <!-- jQuery 3 -->
  <?php require_once(dirname(__FILE__) . '/scripts/scripts.php'); ?>
  <?php
  unset($_SESSION['main_inspections']);
  unset($_SESSION['next_inspection_edit']);
 ?>
  <script>

    $(document).ready(function() {


        $('.js-select2').select2();
        $('.select2-selection').css({
          'border-color': '#ccc',
          'height': '34px',
          'border-radius': '0px',
          'margin-bottom': '12px'
        });
        $('.select2-container').css({
          'width': '100%'
        });


        // Define the allow_edit function
        function allow_edit() {

            var allow_user_id = document.getElementById("allow_user_id").value;
            var fir_station_id = document.getElementById("fir_station_id").value;
            var ucnvro_station_id = document.getElementById("ucnvro_station_id").value;

            var fir_fields = [];
            $('.fir_fields:checked').each(function() {
                fir_fields.push($(this).val());
            });
            
            var ucnvro_fields = [];
            $('.ucnvro_fields:checked').each(function() {
              ucnvro_fields.push($(this).val());
            });



            $.post("../db/allow_next_inspection_edit.php", { 
                allow_user_id: allow_user_id,
                fir_station_id: fir_station_id,
                ucnvro_station_id: ucnvro_station_id,
                fir_fields: fir_fields,
                ucnvro_fields: ucnvro_fields,
            }, function(x) {
                if (x == 'Success') {
                  window.location.href = "next_inspection_edit.php";
                  //alert('Allowed successfully..');
                }   
                else if(x == 'Failed Order')
                {
                  alert("Question Sequence Order already exists. Please enter again...");
                }
                else{
                  alert("Add record error..");
                }
            });
        }

        // Add click event listener to the submit button
        $('#submit_button').click(function(event) {
            allow_edit();
        });
    });


  </script>

  <script src="../bower_components/select2/dist/js/select2.min.js"></script>

</body>

</html>