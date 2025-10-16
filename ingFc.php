<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Formulario Ingreso</title></head>

<body>

<?php
include 'conexion.php';
$fechahoy=strftime( "%Y-%m-%d", time() );

$qr=$_GET["qr"]; //idempresa
$sql2="SELECT * FROM region WHERE ID = '".$qr."' ";
$result2 = mysql_query($sql2);

//echo "<table border='1'><tr><th>Region</th></tr>";
while($row2 = mysql_fetch_array($result2))
  {
//  echo "<tr><td>".$row2["Region"]."</td>";
  ?>
  
  <input type="hidden" name="region" value="<? echo $row2["Region"];?>"
   <?
  }
//echo "</tr></table>";

$sql="SELECT * FROM comuna WHERE IDRegion = '".$qr."'";
$result = mysql_query($sql);
echo "Seleccione comuna:";
echo '<select name="comuna" >';
echo "<option>Seleccione Comuna</option>";
while($row = mysql_fetch_array($result))
  {
 echo "<option value = '".$row['Nombre']."' >" .$row['Nombre'];  }
echo "</select>";  

?>



</body>
</html>
