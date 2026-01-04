<!DOCTYPE html>
<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_question']='main_question';
$_SESSION['add_question_category']='add_question_category';
 
$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$sql = oci_parse($conn, "select * from inspection_type where inspection_type_id in (33,34) and is_deleted=0");
$res = oci_execute($sql);

?>

<html>
<head>
	<title>RC&F Mobile Inspection Portal</title>
	<?php require_once(dirname(__FILE__).'/includes/includes.php');?>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once(dirname(__FILE__).'/header/header.php');?>		  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Add Question Category
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="question_categories.php">Question Categories</a></li>
        <li class="active">Add Question Category</li>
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
				  <label>Inspection Type</label>
				  <select class="form-control" id="inspection_type">
					<?php while($row = oci_fetch_row($sql)){ ?>
                    <option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
					<?php } ?>
                  </select><br>
                  <label>Category Name</label>
                  <input type="text" class="form-control" id="category_name" placeholder="Enter Category Name" />
                </div>
				<div class="box-footer">
					<button class="btn btn-primary" onclick="add_question_category()">Submit</button>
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
  <?php require_once(dirname(__FILE__).'/sidebar/sidebar.php'); ?>
  <?php require_once(dirname(__FILE__).'/footer/footer.php');?>

  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<?php require_once(dirname(__FILE__).'/scripts/scripts.php');?>
<?php 
unset($_SESSION["main_question"]);
unset($_SESSION["add_question_category"]); 
?>
<script>
function add_question_category(){
	var inspection_type = document.getElementById("inspection_type").value;
	var category_name = document.getElementById("category_name").value;

	if(category_name==''){
		alert("Please fill the empty fields");
	}
	else{
		$.post("../db/add_question_category.php",{inspection_type:inspection_type,category_name:category_name}, function(x){
			if(x=='Success'){
				window.location.href="question_categories.php";
			}
			else{
				alert("Question Category already exists. Please enter again...");
			}
		}); 
	}
}
</script>

</body>
</html>
