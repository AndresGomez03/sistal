<?php 
/*
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==6 or $_SESSION["k_rol"]==1)
{
// include 'conexion.php';
*/
include 'cabeceraf.php'
?>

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
</head><body>
<br />
<br />

<div align="center">

<form action="cdla.php" method="post">

<?php

include 'conexion.php';

$rutfun=$_POST["rutfunci"]; 



$q=$_POST["idemp"]; //idempresa


$sql2="SELECT * FROM empresa WHERE ID = '".$q."' ";
$result2 = mysql_query($sql2);

echo "<table border='0'>
<tr bgcolor='#CCCCCC'>
<th>Rut Empresa</th>
<th>Razon Social</th>
<th>Razon Fantasia</th>
</tr>";

while($row2 = mysql_fetch_array($result2))
  {
  echo "<tr bgcolor='#EFEFEF'>";
  echo "<td>".$row2["Rut"]."</td>";
  echo "<td>".$row2["RSocial"]."</td>";
  echo "<td>".$row2["RFantasia"]."</td>";
  echo "</tr>";

  echo " <input name='rfan' type='hidden' value= ".$row2["RFantasia"].">";
  echo " <input name='rut' type='hidden' value= ".$row2["Rut"].">";
  echo " <input name='giro' type='hidden' value= ".$row2["Giro"].">";
  echo " <input name='dire' type='hidden' value= ".$row2["Direccion"].">";
  echo " <input name='rsoc' type='hidden' value= ".$row2["RSocial"].">";
  echo " <input name='idE' type='hidden' value= ".$row2["ID"].">";
  echo " <input name='idNeg' type='hidden' value= ".$row2["IDNegocio"].">";

  }
echo "</table>";

$sql="SELECT * FROM sucursal WHERE IDEmpresa = '".$q."' ORDER BY  Region  , Comuna, Direccion";
$result = mysql_query($sql);
echo "<br><h3>Seleccione Sucursal :</h3><br>";
echo '<select name="sucu" >';
echo "<option value='0'>Seleccione Dirección Laboral</option>";
while($row = mysql_fetch_array($result))
  {

 echo "<option value = '".$row['Codigo']."' >".$row['Region']." , " .$row['Comuna']." , ". $row['Direccion'];  

 }
echo "</select>";  


?><br />
<br />

<input type="hidden" name="rutfunci" value="<? echo $rutfun ; ?> " />
<input type="submit" name="submit" value="GUARDAR" />
</form>
<br />
<br /><br />
<br />
<br />
<br />
<br />
<br /><br />
<br />
<br />
<br />
<br />
<br />


</div>
</body></html>
<?
mysql_close($Con);
include 'pie.php'
?> 


<?php 

/*
}
else
{session_destroy();
 header("Location: intranet.php");}
}
*/

?>