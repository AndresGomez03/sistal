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
<title>MODIFICAR MODELO</title>
</head>
<body>
  <h1 align="center" >MODIFICAR MODELO</h1>
  <div align="center">
 <?
include ('conexion.php');

$re = $_POST['prenda'];
if(empty($re))
{
echo "<br><br><br><b>Debe Seleccionar un Modelo</b>";
}
else 
{
$result = mysql_query("SELECT * FROM prenda WHERE ID like '%$re%'");

	if ($row = mysql_fetch_array($result) ){
		
do {
echo '<form name="form1" method="post" action="modifica_prenda2.php">';
echo "<table border = '0' bgcolor='#33CCFF'>";
echo "<tr>";
echo "<td bgcolor='#CCCCCC' colspan='3' align='center'><b>Información Modelo</b></td>";
echo "</tr>";		

echo "<tr>";
echo "<td><b>Modelo</b></td>";
echo "<td><b>Descripcion</b></td>";
echo "<td><b>Cantidad</b></td>";
echo "</tr>";		

echo "<tr>";
echo '<td><input name="modelo" type="text" value= '.$row["Modelo"].'></td>';
echo '<td><input  type="text" name="descripcion"  value= '.$row["Descripcion"].'></td>'  ;
echo '<td><input  type="text" name="cantidad"  value= '.$row["Cantidad"].'></td> '  ;
echo "</tr> ";

echo "<tr>";
echo "<td><b>PrecioVenta</b></td>";
echo "<td><b>Temporada</b></td>";
echo "<td><b>Tipo</b></td>";
echo "<td><b>Genero</b></td>";
echo "<td><b>Ubicacion</b></td>";

echo "</tr>";		
echo "<tr>";
echo '<td><input  type="text" name="precioventa"  value= '.$row["PrecioVtaCliente"].'></td> '  ;
echo '<td><input  type="text" name="temporada"  value= '.$row["Temporada"].'></td> '  ;
echo '<td><input  type="text" name="tipo"  value= '.$row["Tipo"].'></td> '  ;
echo '<td><input  type="text" name="genero"  value= '.$row["Genero"].'></td> '  ;
echo '<td><input  type="text" name="ubicacion"  value= '.$row["Ubicacion"].'></td> '  ;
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
<td><a href='modifica_prenda.php'>VOLVER</a></td>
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