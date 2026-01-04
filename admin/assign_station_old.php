<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_station']='main_station';

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
    $user_id = $_SESSION['user_id'];
	
    $sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Sales Area Station Assignment',:user_id,CURRENT_TIMESTAMP,0,'Stations')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$checkedboxes = array();
$stations = array();

$salesarea_id = $_GET['salesarea_id'];


$sql = oci_parse($conn, "select id,name,outlet_code,station_type from (select id,name,outlet_code,station_type from stations where is_deleted=0 order by id desc)");
$res = oci_execute($sql);

$sql_check = oci_parse($conn, "select s.id,s.name,s.outlet_code,s.station_type from stations s, salesarea_station st where s.id=st.station_id and st.salesarea_id=$salesarea_id and st.is_deleted=0 order by st.id desc");
$res_check = oci_execute($sql_check);

$sql1 = oci_parse($conn, "select station_id from salesarea_station where salesarea_id=$salesarea_id and is_deleted=0");
$res1 = oci_execute($sql1);
while($row1 = oci_fetch_row($sql1)){
	$checkedboxes[] = $row1[0];
}
?>
<!DOCTYPE html>
<html>
<head>
	<?php require_once(dirname(__FILE__).'/includes/datatables_include.php');?>
	
<style>
* {
  box-sizing: border-box;
}

#myInput {
  width: 100%;
  font-size: 16px;
  padding: 7px 15px 7px 15px;
  border: 1px solid #ddd;
  margin-bottom: 12px;
}

table, th, td {
    border: 1px solid #ECECEC;
    border-collapse: collapse;
}
th, td {
    padding: 15px;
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
        Stations
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="salesarea_station_assign.php">Assign Sales Area Stations</a></li>
        <li><a href="#">Stations</a></li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<button class="btn btn-success" onclick="assign_station(<?php echo $salesarea_id; ?>)">Save</button>
	</div>
    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
    
          <div class="box">
		  <br>
		  <div class="col col-lg-4">
		  </div>
		  <div class="col col-lg-5">
		  </div>
		  <div class="col col-lg-3">
		  <input type="text" id="myInput" placeholder="Search" title="Type in a name">
		  </div>
            <!--
			<div class="box-header">
			  <center>
              <h3 class="box-title">Data Table</h3>
			  </center>
            </div>-->
            <!-- /.box-header -->
            <div class="box-body">
              <table id="myTable" style="width:100%">
                <thead>
                <tr>
                  <th>List</th>
                  <th>Stations</th>
                  <th>Outlet Code</th>
                  <th>Station Type</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				while($row_check = oci_fetch_row($sql_check)){ 
				$stations[] = $row_check[0];
				?>	
                <tr>
                  <td><input type="checkbox" value="<?php echo $row_check[0]; ?>" name="station" <?php echo (in_array($row_check[0],$checkedboxes)) ? 'checked' : '';?>></td>
                  <td><?php echo $row_check[1]; ?></td>
                  <td><?php echo $row_check[2]; ?></td>
                  <td><?php echo $row_check[3]; ?></td>
                </tr>
                <?php } ?>
				<?php 
				while($row = oci_fetch_row($sql)){ 
				if(in_array($row[0],$stations)){} else{
				?>	
                <tr>
                  <td><input type="checkbox" value="<?php echo $row[0]; ?>" name="station" <?php echo ''; ?>></td>
                  <td><?php echo $row[1]; ?></td>
                  <td><?php echo $row[2]; ?></td>
                  <td><?php echo $row[3]; ?></td>
                </tr>
                <?php } } ?>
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
  <?php require_once(dirname(__FILE__).'/sidebar/sidebar.php');?>
  
  <?php require_once(dirname(__FILE__).'/footer/footer.php');?>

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
unset($_SESSION["main_station"]);
?>
<script>

$("#myInput").keyup(function () {
    var value = this.value.toLowerCase().trim();

    $("table tr").each(function (index) {
        if (!index) return;
        $(this).find("td").each(function () {
            var id = $(this).text().toLowerCase().trim();
            var not_found = (id.indexOf(value) == -1);
            $(this).closest('tr').toggle(!not_found);
            return not_found;
        });
    });
});

/*
  $(function () {
    $('#example1').DataTable()
    $('#example2').DataTable({
      'paging'      : false,
      'lengthChange': false,
      'searching'   : true,
      'ordering'    : false,
      'info'        : true,
      'autoWidth'   : true
    })
  });
*/	
var value;
var result="";
function assign_station(id){
	//alert(div_id);

	$.each($("input[name='station']:checked"), function(){
		value = $(this).val();
		$.post("../db/assign_station.php",{id:id,value:value}, function(x){
			result = x;
			//alert(result);
		});
		/*
		if(result=='Success'){
			alert("Success");
		}*/
	});
	$.each($("input[name='station']:not(:checked)"), function(){
		value = $(this).val();
		$.post("../db/unassign_station.php",{id:id,value:value}, function(x){
		});
	});
	window.location.href="salesarea_station_assign.php";
}
 
</script>
</body>
</html>
