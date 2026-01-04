<!DOCTYPE html>
<?php
require_once(dirname(__FILE__) . '/header/header_session.php');
$_SESSION['main_question'] = 'main_question';
$_SESSION['edit_question_subcategory'] = 'edit_question_subcategory';

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
  //echo "Successfully connected to Oracle<br>";
} else {
  $err = oci_error();
  echo "Connection failed" . $err['text'];
}

$id = $_GET['question_subcategory_id'];

$sql = oci_parse($conn, "select * from question_pool_subcategory where is_deleted=0 and question_pool_subcategory_id=$id");
$res = oci_execute($sql);
$row = oci_fetch_row($sql);

$sql1 = oci_parse($conn, "select * from question_pool_category where is_deleted=0 and inspection_type_id in (33,34)");
$res1 = oci_execute($sql1);
?>

<html>

<head>
  <title>Retail Mobile Inspection Portal</title>
  <?php require_once(dirname(__FILE__) . '/includes/includes.php'); ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php require_once(dirname(__FILE__) . '/header/header.php'); ?>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <h1>
          Edit Question SubCategory
          <small></small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="question_subcategories.php">Question SubCategories</a></li>
          <li class="active">Edit Question SubCategory</li>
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
                    <label>Question Category Name</label>
                    <select class="form-control" id="category_id">
                      <?php while ($row1 = oci_fetch_row($sql1)) { ?>
                        <option value="<?php echo $row1[0]; ?>" <?php if ($row1[0] == $row[2]) echo "selected"; ?>><?php echo $row1[1]; ?></option>
                      <?php } ?>
                    </select><br>
                    <label>SubCategory Name</label>
                    <input type="text" class="form-control" id="subcategory_name" value="<?php echo $row[1]; ?>" />
                    <br>
                    <label>Start and Finish Date Allowed</label>
                    <br>
                    <input type="radio" name="date_range_status" value="0" <?php if(isset($row[9]) && $row[9] == 0) { ?> checked <?php } ?>/> No
                    <br>
                    <input type="radio"  name="date_range_status" value="1" <?php if(isset($row[9]) && $row[9] == 1) { ?> checked <?php } ?>/> Yes

                  </div>
                  <div class="box-footer">
                    <button class="btn btn-primary" onclick="edit_question_subcategory(<?php echo $id; ?>)">Submit</button>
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

    <!-- Edit the sidebar's background. This div must be placed
       immediately after the control sidebar -->
    <div class="control-sidebar-bg"></div>
  </div>
  <!-- ./wrapper -->

  <!-- jQuery 3 -->
  <?php require_once(dirname(__FILE__) . '/scripts/scripts.php'); ?>
  <?php
  unset($_SESSION["main_question"]);
  unset($_SESSION["edit_question_subcategory"]);
  ?>
  <script>
    function edit_question_subcategory(id) {
      var category_id = document.getElementById("category_id").value;
      var subcategory_name = document.getElementById("subcategory_name").value;

      const radios = document.getElementsByName('date_range_status');
      for (let i = 0; i < radios.length; i++) {
          if (radios[i].checked) {
              var date_range_status = radios[i].value;
          }
      }

      if (subcategory_name == '') {
        alert("Please fill the empty fields");
      } else {
        $.post("../db/edit_question_subcategory.php", {
          id: id,
          category_id: category_id,
          subcategory_name: subcategory_name,
          date_range_status: date_range_status

        }, function(x) {
          //alert(x);
          if (x == 'Success') {
            window.location.href = "question_subcategories.php";
          } else {
            alert("Question SubCategory already exists. Please enter again...");
          }
        });
      }
    }
  </script>

</body>

</html>