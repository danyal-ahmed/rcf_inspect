<!DOCTYPE html>
<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_question']='main_question';
$_SESSION['add_question_choice']='add_question_choice';
 
$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>"; 
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

// $sql2 = oci_parse($conn, "select qs.question_pool_subcategory_id,qs.subcategory_name 
// from question_pool_subcategory qs, question_pool_category qc 
// where qs.question_pool_category_id = qc.question_pool_category_id 
// and qc.inspection_type_id in (33,34) and qs.is_deleted=0 and qc.is_deleted=0 ");


$sql2 = oci_parse($conn, "select qs.question_pool_subcategory_id,qs.subcategory_name, g.question_pool_subcategory_id 
from question_pool_subcategory qs, question_pool_category qc , general_questions g 
where g.question_type='multiple_choice' and
qs.question_pool_category_id = qc.question_pool_category_id 
and qs.question_pool_subcategory_id = g.question_pool_subcategory_id 
and qc.inspection_type_id in (33,34) and qs.is_deleted=0 and qc.is_deleted=0");

$res2 = oci_execute($sql2);

/////////////////////////////////////////////

if(isset($_POST['submit'])){

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	$user_id = $_SESSION['user_id'];
	
    $sql_id1 = oci_parse($conn, "select max(id) from logs");			
	$res_id1 = oci_execute($sql_id1);
	$row_id1 = oci_fetch_row($sql_id1);
	$id = $row_id1[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add New Question Choice',:user_id,CURRENT_TIMESTAMP,0,'General Questions')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$general_question_id=$_POST['general_question'];
$choice_name=$_POST['choice_name'];

//echo $general_question_id;

foreach($choice_name as $key => $value){
	$sql = oci_parse($conn, "INSERT INTO general_question_choices (general_question_id,choice_name,creation_date,created_by) 
	VALUES 
	(:general_question_id,:choice_name,CURRENT_DATE,:user_id)");
	oci_bind_by_name($sql, ':general_question_id', $general_question_id);
	oci_bind_by_name($sql, ':choice_name', $value);
	oci_bind_by_name($sql, ':user_id', $user_id);
	$res = oci_execute($sql);
}

if($res){
	header('Location: question_choices.php');
}else{
	echo "<script>alert('Failed');</script>";
}

}

///////////////////////////////////////////////////////////


?>

<html>
<head>
	<title>RC&F Mobile Inspection Portal</title>
	<?php require_once(dirname(__FILE__).'/includes/includes.php');?>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
	
	
<style>
.btn {
    display: inline-block;
    margin-bottom: 0;
    font-weight: 400;
    text-align: center;
    white-space: nowrap;
    vertical-align: middle;
    -ms-touch-action: manipulation;
    touch-action: manipulation;
    cursor: pointer;
    background-image: none;
    border: 1px solid transparent;
    padding: 6px 12px;
    font-size: 14px;
    line-height: 1.42857143;
    border-radius: 4px;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}
.btn-primary {
    color: #fff;
    background-color: #337ab7;
    border-color: #2e6da4;
}
.btn-success {
    color: #fff;
    background-color: #5cb85c;
    border-color: #4cae4c;
}
</style>
	
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once(dirname(__FILE__).'/header/header.php');?>		  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Add Question Choice
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="question_choices.php">Question Choices</a></li>
        <li class="active">Add Question Choice</li>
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
            <form method="POST">
              <div class="box-body">
				<div class="col-md-6">
				  <label>Question SubCategory</label>
				  <select class="form-control" id="question_subcategory" name="question_subcategory" onchange="subcategoryChange()">
					<option value="">Select</option>
					<?php 
					
					$doubleCheck = array();
					$arrayCount = 0;	

					while($row2 = oci_fetch_row($sql2)){ 
						

						$doubleCheck[$arrayCount] = $row2[1]; 
						$elementcounts = array_count_values($doubleCheck);

						if($elementcounts[$row2[1]] == 1)
						{
					?>
	                    <option value="<?php echo $row2[0]; ?>"><?php echo $row2[1]; ?></option>
					<?php
						}
						else
						{
							
						} 

						// $doubleCheck = $row2[1];
						$arrayCount++;
					} 
					?>
                  </select><br>
				  <label>General Question</label>
				  <select class="form-control" id="general_question" name="general_question" required>
					<option value="">Select</option>
                  </select><br>
                  
				  <div id="container">					  
					<div class="row">
						
						<div class="col-md-9">					
							<label>Choices</label>
							<input type="text" class="form-control col-md-4" style="display:inline-block;" name="choice_name[]" id="choice_name" placeholder="Enter Choice" required  />
						</div>
						<div class="col-md-3">
							<a href="#" class="btn btn-success" style="display:inline-block; margin-top:25%;" id="add">+</a>
						</div>
					</div><br>
				  </div><br>		
				<div class="box-footer">
					<input type="submit" name="submit" value="Submit" class="btn btn-primary" />
				</div>
				
              </div>
              <!-- /.box-body -->
			</div>
			</form>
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
unset($_SESSION["add_question_choice"]); 
?>

<script>

$(document).ready(function(e){
	
	var html = '<div><input type="text" class="form-control" name="choice_name[]" id="child_choice_name" placeholder="Enter Choice" required /><button class="btn btn-danger" style="margin-top:-60px; margin-left: 102%" id="remove">x</button></div>';
	
	$("#add").click(function(e){
		$("#container").append(html);
	});
	
	$("#container").on('click','#remove',function(e){
		$(this).parent('div').remove();
	});
});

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

function add_question_choice(){
	var general_question = document.getElementById("general_question").value;
	var question_subcategory_id = document.getElementById("question_subcategory").value;
	var choice_name = document.getElementById("choice_name").value;
	
	if(choice_name1=='' || general_question==''){
		alert("Please fill the empty fields");
	}
	else{
		$.post("../db/add_question_choice.php",{general_question:general_question,question_subcategory_id:question_subcategory_id,choice_name1:choice_name1,choice_name2:choice_name2,choice_name3:choice_name3
		,choice_name4:choice_name4,choice_name5:choice_name5}, function(x){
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
