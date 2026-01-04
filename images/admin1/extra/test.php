<?php
 
        // connect to db
       
        mysql_connect("localhost", "root", "") or die(mysql_error());
        mysql_select_db("submenu") or die(mysql_error());
       
        //function to loop menu array
        function loop_array($array = array(), $parent_id = 0){
                if(!empty($array[$parent_id])) {
                        echo '<ul>';
                        foreach ($array[$parent_id] as $items) {
								echo '<input type="checkbox" value="'.$items['id'].'"  name="user">'.$items['name'].'<br>';
                                loop_array($array, $items['id']);
                        }
                        echo '</ul>';
                }
        }
       
       
        function display_menus_revised(){
                $sql = oci_parse($conn, "SELECT * FROM menus";
                $query = oci_parse($conn, mysql_query($sql)  or die(mysql_error());
               
                $array = array();
               
                if (mysql_num_rows($query)) {
                        while($rows = mysql_fetch_array($query)){
                                $array[$rows['parent_id']][] = $rows;
                        }
                        loop_array($array);
                }
               
               
        }
?>
<button onclick="yo()">Click Me</button>
<!DOCTYPE HTML>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Untitled Document</title>
<link href="style.css" rel="stylesheet" type="text/css" media="screen">
</head>
 
<body>
 
  <?php // display_menus(); ?>
<nav>
    <?php display_menus_revised(); ?>
</nav>
 
</body>

<script>
var value;
function yo(){
	$.each($("input[name='user']:checked"), function(){
		value = $(this).val();
		alert(value);
	});
}
</script>
</html>