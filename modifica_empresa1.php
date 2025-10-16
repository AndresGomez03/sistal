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
<title>MODIFICAR USUARIOS</title>
</head>
<body>
  <h1 align="center" >MODIFICAR EMPRESA</h1>
  <div align="center">
 <?
include ('conexion.php');

$re = $_POST['empresa'];
if(empty($re))
{
echo "<br><br><br><b>Debe Seleccionar una Empresa</b>";
}
else 
{
$result = mysql_query("SELECT * FROM empresa WHERE ID like '%$re%'");

	if ($row = mysql_fetch_array($result) ){
		
do {
echo '<form name="form1" method="post" action="modifica_empresa2.php">';
echo "<table border = '0' bgcolor='#33CCFF'>";
echo "<tr>";
echo "<td bgcolor='#CCCCCC' colspan='3' align='center'><b>Información Empresa</b></td>";
echo "</tr>";		

echo "<tr>";
echo "<td><b>ID Empresa</b></td>";
echo "<td><b>Rut</b></td>";
echo "<td><b>Nombre</b></td>";
echo "</tr>";		

echo "<tr>";
echo '<td><input name="id" type="text" value= '.$row["ID"].'></td>';
echo '<td><input  type="text" name="rut"  value= '.$row["Rut"].'></td>'  ;
echo '<td><input  type="text" name="nombre"  value= '.$row["Nombre"].'></td> '  ;
echo "</tr> ";

echo "<tr>";
echo "<td><b>Giro</b></td>";
echo "<td><b>Direccion</b></td>";
echo "<td><b>Contacto</b></td>";
echo "</tr>";		
echo "<tr>";
echo '<td><input  type="text" name="giro"  value= '.$row["Giro"].'></td> '  ;
echo '<td><input  type="text" name="direccion"  value= '.$row["Direccion"].'></td> '  ;
echo '<td><input  type="text" name="contacto"  value= '.$row["Contacto"].'></td> '  ;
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
<td><a href='modifica_empresa.php'>VOLVER</a></td>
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