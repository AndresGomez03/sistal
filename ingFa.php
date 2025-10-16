<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Formulario Ingreso</title><script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rutF").mask("99999999-*");
	
})
</script>
</head>
<body background="img/nubes.jpg">

<?php
include 'conexion.php';

$q=$_GET["q"]; //idempresa

$sql2="SELECT * FROM negocio WHERE ID = '".$q."' ";
$result2 = mysql_query($sql2);

//echo "<table border='0'><tr bgcolor='#CCCCCC'><th></th></tr>";
$red="";
while($row2 = mysql_fetch_array($result2))
  {

	$red=$row2["RED"];
 // echo "<tr bgcolor='#EFEFEF'>"; 
 // echo "<td>".$row2["Nombre"]."</td>";
 // echo "</tr>";
  echo " <input name='rfan' type='hidden' value= ".$row2["Nombre"].">";
  echo " <input name='rut' type='hidden' value= ".$row2["Nombre"].">";
  echo " <input name='giro' type='hidden' value= ".$row2["Nombre"].">";
  echo " <input name='dire' type='hidden' value= ".$row2["Nombre"].">";
  echo " <input name='rsoc' type='hidden' value= ".$row2["Nombre"].">";
  echo " <input name='idE' type='hidden' value= ".$row2["ID"].">";
  echo " <input name='idNeg' type='hidden' value= ".$row2["ID"].">";

  }
  
  /*
//echo "</table>";

$sql="SELECT * FROM sucursal  ORDER BY Region, Comuna, Direccion";
$result = mysql_query($sql);
echo "<br> <div align='left'><h2>2- Seleccione Sucursal:</h2></div><br>";
echo '<select name="sucu" >';
echo "<option value=''>Seleccionar</option>";
while($row = mysql_fetch_array($result))
  {
// echo "<option value = '".$row['Codigo']."' >" .$row['Direccion']." , ". $row['Comuna'];  }
 
  echo "<option value = '".$row['Codigo']."' >".$row['Nombre']." , " .$row['SucursalR']." , ". $row['Direccion'];  
  
  } 
 
echo "</select>";  
*/

?>



<?

if($red=="1" )
{
?>





<select name="cargoFun">
<option value="">Seleccionar Red</option>
<option value="RED CHILE">RED CHILE</option>
<option value="RED EDWARDS">RED EDWARDS</option>
</select>

<?
}
?>


</body></html>
<?
mysql_close($Con);
?> 