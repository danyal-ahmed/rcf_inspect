<!DOCTYPE html>
<?php
require_once(dirname(__FILE__) . '/header/header_session.php');
$_SESSION['main_question'] = 'main_question';
$_SESSION['add_question'] = 'add_question';

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
  //echo "Successfully connected to Oracle<br>";
} else {
  $err = oci_error();
  echo "Connection failed" . $err['text'];
}
/*
$inspection_type = oci_parse($conn, "select inspection_type_id from inspection_type where inspection_type_name='MQTU Inspections' and is_deleted=0");
$res = oci_execute($inspection_type);
$row = oci_fetch_row($inspection_type);
$inspection_type_id = $row[0];
*/
$sql1 = oci_parse($conn, "select qs.question_pool_subcategory_id,qs.subcategory_name 
from question_pool_subcategory qs, question_pool_category qc 
where qs.question_pool_category_id = qc.question_pool_category_id 
and qc.inspection_type_id in (33,34) and qs.is_deleted=0 and qc.is_deleted=0");
$res1 = oci_execute($sql1);
?>

<html>

<head>
  <title>RC&F Mobile Inspection Portal</title>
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
          Add Question
          <small></small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="general_questions.php">General Questions</a></li>
          <li class="active">Add Question</li>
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
                    <select class="form-control" id="question_subcategory">
                      <option value="">Select</option>
                      <?php while ($row1 = oci_fetch_row($sql1)) { ?>
                        <option value="<?php echo $row1[0]; ?>"><?php echo $row1[1]; ?></option>
                      <?php } ?>
                    </select><br>
                    <label>Question Name</label>
                    <input type="text" class="form-control" id="question_name" placeholder="Enter Question Name" /><br>
                    
                    <div id="fixedPercentage">
                      <label>Question Fixed Weightage</label>
                      <input type="number" class="form-control" min="0" id="question_fixed_percentage" placeholder="Enter Question Fixed Percentage" oninput="if(this.value < 1 || this.value > 100) { this.value = ''; }" ><br>
                    </div>

                    <div id="selectApprovalOrder">
                      <label>Question Order</label>
                      <input type="number" class="form-control" min="0" id="question_order" placeholder="Enter Question Order" oninput="if(this.value < 1 || this.value > 100) { this.value = ''; }" ><br>
                      <!-- <input type="number" class="form-control" min="0" id="question_order" placeholder="Enter Question Order" /><br> -->
                    </div>

                    <label>Question Type</label>
                    <select class="form-control" id="question_type">
                      <option value="multiple_choice">Multiple Choice</option>
                      <option value="text">Text</option>
                      <option value="numeric">Numeric</option>
                      <option value="calendar">Calendar</option>
                    </select><br>
                    <label>Risk Status</label>
                    <select class="form-control" id="risk">
                      <option value="">Select</option>
                      <option value="Minor">Minor</option>
                      <option value="Major">Major</option>
                      <option value="Critical">Critical</option>
                    </select><br>

                    <label>Question Remarks</label>
                    <textarea class="form-control" id="question_remarks" placeholder="Enter Question Remarks"></textarea><br>
                    <label>Acceptance Criteria</label>
                    <textarea class="form-control" id="acceptance_criteria" placeholder="Enter Acceptance Criteria"></textarea><br>

                    <!-- <label>Sequence Order</label>
                    <input type="number" class="form-control" min="0" id="sequence" placeholder="Enter Sequence Order" oninput="if(this.value < 1 || this.value > 100) { this.value = ''; }" ><br>
                 -->
                
                  </div>
                  <div class="box-footer">
                    <button class="btn btn-primary" onclick="add_question()">Submit</button>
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
  unset($_SESSION["main_question"]);
  unset($_SESSION["add_question"]);
  ?>
  <script>
    function add_question() {
      //var question_category = document.getElementById("question_category").value;
      var question_subcategory = document.getElementById("question_subcategory").value;
      var question_name = document.getElementById("question_name").value;
      var question_type = document.getElementById("question_type").value;
      var riskStatusValue = document.getElementById("risk").value;

      var percentage_value = document.getElementById("question_fixed_percentage").value;
      
      if(percentage_value == '' || percentage_value == 0 || percentage_value == null)
      {
        var question_fixed_percentage = null;
      }
      else
      {
        var question_fixed_percentage = percentage_value;
      }

      var question_order_value = document.getElementById("question_order").value;

      if(question_order_value == '' || question_order_value == 0 || question_order_value == null)
      {
        var question_order = null;
      }
      else
      {
        var question_order = question_order_value;
      }

      var question_remarks = document.getElementById("question_remarks").value;
      var acceptance_criteria = document.getElementById("acceptance_criteria").value;
      


      if (question_name == '' || question_type == '') {
        alert("Please fill the empty fields");
      }
      else {

          $.post("../db/add_general_question.php", { 
            question_subcategory: question_subcategory,
            question_name: question_name,
            question_fixed_percentage: question_fixed_percentage,
            question_type: question_type,
            riskStatusValue: riskStatusValue,
            question_order: question_order,
            question_remarks: question_remarks,
            acceptance_criteria: acceptance_criteria
          }, function(x) {
            if (x == 'Success') {
              window.location.href = "general_questions.php";
            }   
            else if(x == 'Failed Order')
            {
              alert("Question Sequence Order already exists. Please enter again...");
            }
            else{
              alert("Question already exists. Please enter again...");
            }
          });
      }  
    }
  </script>


  <script>

  $('#fixedPercentage').hide();
  // $('#selectApprovalOrder').hide();

  $('#question_subcategory').on('change', function() {

    var dataString = 'subcategory_id=' + $(this).val();
    $.ajax({
      url: 'question_category_details.php',
      type: 'POST',
      dataType: 'json',
      data: dataString,
      success: function(result) {
        
        if (result.parent_category_id == 43) {  // CIVIL WORKS
          $('#fixedPercentage').show();
          // $('#selectApprovalOrder').hide();

          $('#question_type').val('numeric');
        }
        else if(result.parent_category_id == 45) {  // APPROVALS & NOC'S
          // $('#selectApprovalOrder').show();
          $('#fixedPercentage').hide();
       }
        else{
          $('#fixedPercentage').hide();
          $('#fixedPercentage').hide();
        }
      }
    });
  });

  
  </script>


</body>

</html>