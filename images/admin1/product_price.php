<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_product']='main_product';

$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

$product_id = $_GET['product_id'];

$sql = oci_parse($conn, "select product_price from product_price where product_id=$product_id");
$res = oci_execute($sql);
$row = oci_fetch_array($sql);
?>
<!DOCTYPE html>
<html>
<head>
	<?php require_once(dirname(__FILE__).'/includes/datatables_include.php');?>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once(dirname(__FILE__).'/header/header.php');?>	

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Product Price
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="products.php">Products</a></li>
        <li class="active">Product Price</li>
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
				<div class="form-group">
					<label>Product Price</label>
					<input type="number" class="form-control" id="product_price" style="width:15%" value="<?php echo $row[0];?>">
				</div>
				<div class="box-footer">
					<button class="btn btn-primary" onclick="add_price(<?php echo $product_id; ?>)">Save</button>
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
  <?php require_once(dirname(__FILE__).'/sidebar/sidebar.php');?>	
  <?php require_once(dirname(__FILE__).'/footer/footer.php');?>

</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<?php require_once(dirname(__FILE__).'/scripts/scripts.php');?>
<?php 
unset($_SESSION["main_product"]);
?>

<script>
function add_price(id){
	//alert(id);
	var product_price = document.getElementById("product_price").value;
	
	if(product_price==''){
		alert("Please fill the empty field");
	}
	else{
		$.post("../db/add_product_price.php",{id:id,product_price:product_price}, function(x){
		//alert(x);
			if(x=='Success'){
				//alert("Product Price saved successfully");
				window.location.href="products.php";
			}
			else{
				alert("Failed");
			}
		}); 
	}
}
 
</script>
</body>
</html>
