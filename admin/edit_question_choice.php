<!DOCTYPE html>
<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_question']='main_question';
$_SESSION['edit_question_choice']='edit_question_choice';
 
$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$id = $_GET['question_choice_id'];
/*
$inspection_type = oci_parse($conn, "select inspection_type_id from inspection_type where inspection_type_id ='RO HSE Inspections' and is_deleted=0");
$res = oci_execute($inspection_type);
$row = oci_fetch_row($inspection_type);
$inspection_type_id = $row[0];
*/
$sql = oci_parse($conn, "select general_question_choice_id,general_question_id,choice_name from general_question_choices where is_deleted=0 and general_question_choice_id=$id");			
$res = oci_execute($sql);
$row = oci_fetch_row($sql);

$sql3 = oci_parse($conn, "select question_pool_subcategory_id from general_questions where general_question_id=$row[1]");			
$res3 = oci_execute($sql3);
$row3 = oci_fetch_row($sql3);

$sql1 = oci_parse($conn, "select g.general_question_id,g.question_name from 
general_questions g, question_pool_subcategory qs, question_pool_category qc where g.question_pool_subcategory_id=qs.question_pool_subcategory_id and 
qs.question_pool_category_id = qc.question_pool_category_id and qc.inspection_type_id in (33,34) and g.is_disabled=0 
order by g.general_question_id desc");			
$res1 = oci_execute($sql1);

$sql2 = oci_parse($conn, "select qs.question_pool_subcategory_id,qs.subcategory_name 
from question_pool_subcategory qs, question_pool_category qc 
where qs.question_pool_category_id = qc.question_pool_category_id 
and qc.inspection_type_id in (33,34) and qs.is_deleted=0");			
$res2 = oci_execute($sql2);
?>

<html>
<head>
	<title>Retail Mobile Inspection Portal</title>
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
        Edit Question Choice
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="question_choices.php">Question Choices</a></li>
        <li class="active">Edit Question Choice</li>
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
				<label>Question SubCategory</label>
				  <select class="form-control" id="question_subcategory" name="question_subcategory" onchange="subcategoryChange()">
					<option value="">Select</option>
                    <?php while($row2 = oci_fetch_row($sql2)){ ?>
                    <option value="<?php echo $row2[0]; ?>" <?php if($row3[0]==$row2[0]) echo "selected"; ?>><?php echo $row2[1]; ?></option>
					<?php } ?>
                  </select><br>
				  <label>General Question</label>
				  <select class="form-control" id="general_question">
					<option value="">Select</option>
                    <?php while($row1 = oci_fetch_row($sql1)){ ?>
                    <option value="<?php echo $row1[0]; ?>" <?php if($row1[0]==$row[1]) echo "selected"; ?>><?php echo $row1[1]; ?></option>
					<?php } ?>
                  </select><br>
                  <label>Choice Name</label>
                  <input type="text" class="form-control" id="choice_name" value="<?php echo $row[2]; ?>" /><br>
                </div>
				<div class="box-footer">
					<button class="btn btn-primary" onclick="edit_question_choice(<?php echo $id; ?>)">Submit</button>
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

  <!-- Edit the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<?php require_once(dirname(__FILE__).'/scripts/scripts.php');?>
<?php 
unset($_SESSION["main_question"]);
unset($_SESSION["edit_question_choice"]); 
?>
<script>

function subcategoryChange(){
	var subcategory = document.getElementById('question_subcategory');
	var subcategory_option = subcategory.options[subcategory.selectedIndex].value;
	var general_question_details = document.getElementById("general_question");
	$("#general_question").find("option:not(:first)").remove();
	
	$.post("../db/getQuestionsFromSubcategory.php",{subcategory_id:subcategory_option}, function(x){
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.text = data[i].question_name;
			option1.value = data[i].general_question_id;

			try {
				general_question_details.add(option1, null); //Standard 
			}catch(error) {
				general_question_details.add(option1); // IE only
			}
		}
	});	
}

function edit_question_choice(id){
	
	var general_question = document.getElementById("general_question").value;
	var choice_name = document.getElementById("choice_name").value;
	//alert(id+','+general_question+','+choice_name);
	if(choice_name=='' || general_question==''){
		alert("Please fill the empty fields");
	}
	else{
		$.post("../db/edit_question_choice.php",{id:id,general_question:general_question,choice_name:choice_name}, function(x){
			if(x=='Success'){
				window.location.href="question_choices.php";
			}
			else{
				alert("Question choice already exists. Please enter again...");
			}
		}); 
	} 
}
</script>

</body>
</html>
