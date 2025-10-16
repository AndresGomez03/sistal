<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1)
{
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
</head><body>

<?php
include 'conexion.php';

$q=$_GET["q"];
//echo "--- ".$q."  --- ";

$sql="SELECT * FROM empresa WHERE ID = '".$q."'";
//$sql="SELECT * FROM personal WHERE nombre like '%$q%' ";

$result = mysql_query($sql);

echo "<br /><table border='0'>
<tr bgcolor='#CCCCCC'>
<th>Rut Empresa</th>
<th>Razon Social</th>
<th>Razon Fantasia</th>
</tr>";

while($row = mysql_fetch_array($result))
  {
  echo "<tr bgcolor='#EFEFEF'>";
  echo "<td>".$row["Rut"]."</td>";
  echo "<td>".$row["RSocial"]."</td>";
  echo "<td>".$row["RFantasia"]."</td>";
  echo "</tr>";
echo '<input type="hidden" name="idEmp" value="'.$row["ID"].'"  />';
   }
echo "</table>";


$sql2="SELECT * FROM sucursal WHERE IDEmpresa = '".$q."' ORDER BY  Region  , Comuna, Direccion";
$result2 = mysql_query($sql2);
echo "<br /><h3>Seleccione Sucursal :</h3>";
echo '<select name="sucu" >';
echo "<option value='0'>Seleccione Direccion Laboral</option>";
while($row2 = mysql_fetch_array($result2))
  {

 echo "<option value = '".$row2['Codigo']."' >".$row2['Region']." , " .$row2['Comuna']." , ". $row2['Direccion'];  

 }
echo "</select>";  

?> 
<br />
<br />

<input type="submit" name="submit" value="CONSULTAR" />
<br />

</body></html>
<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>