<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2)
  {
?>

<? include ('m1.php'); ?>
<head>
<title>MODIFICAR SUCURSAL</title>
</head>
<body>
  <h1 align="center" >MODIFICAR SUCURSAL</h1>
  <div align="center">
 <?
include ('conexion.php');

$re = $_POST['sucursal'];
if(empty($re))
{
echo "<br><br><br><b>Debe Seleccionar una Sucursal</b>";
}
else 
{
$result = mysql_query("SELECT * FROM sucursal WHERE Codigo like '%$re%'");

	if ($row = mysql_fetch_array($result) ){
		
do {
echo '<form name="form1" method="post" action="modifica_sucursal2.php">';
echo "<table border = '0' bgcolor='#33CCFF'>";
echo "<tr>";
echo "<td bgcolor='#CCCCCC' colspan='3' align='center'><b>Información Sucursal</b></td>";
echo "</tr>";		

echo "<tr>";
echo "<td><b>Codigo</b></td>";
echo "<td><b>Direccion</b></td>";
echo "<td><b>Comuna</b></td>";
echo "</tr>";		

echo "<tr>";
echo '<td><input name="codigo" type="text" value= '.$row["Codigo"].'></td>';
echo '<td><input  type="text" name="direccion"  value= '.$row["Direccion"].'></td>'  ;
echo '<td><input  type="text" name="comuna"  value= '.$row["Comuna"].'></td> '  ;
echo "</tr> ";

echo "<tr>";
echo "<td><b>Region</b></td>";
echo "<td><b>Encargado</b></td>";
//echo "<td><b>Contacto</b></td>";
echo "</tr>";		
echo "<tr>";
echo '<td><input  type="text" name="region"  value= '.$row["Region"].'></td> '  ;
echo '<td><input  type="text" name="encargado"  value= '.$row["Encargado"].'></td> '  ;
//echo '<td><input  type="text" name="email"  value= '.$row["Email"].'></td> '  ;
echo "</tr> ";

echo "<tr>";
echo '<td colspan="3" align="center"><input type="submit" name="Submit" value="Enviar"></td>';
echo "</tr> ";
echo '</table>';
echo '</form>';
}
while ($row = mysql_fetch_array($result) );
} 
	else {
echo "¡ La base de datos está vacia !";
}
}
?>
<br><br><br>  
<table align="center">
<td><a href='modifica_sucursal.php'>VOLVER</a></td>
</table>
 </div>
</body>
</html>
<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>