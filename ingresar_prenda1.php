<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2)
  {
include ('m1.php');
?>
<html>

<?php

include ('conexion.php');

$negocio1 = $_POST['negocio'];
$negocio = strtoupper($negocio1);


$modelo1 = $_POST['modelo'];
$modelo = strtoupper($modelo1);

$descripcion1 = $_POST['descripcion'];
$descripcion = strtoupper($descripcion1);

$cantidad1 = $_POST['cantidad'];
$cantidad = strtoupper($cantidad1);

$temporada1 = $_POST['IDTemp'];
$temporada = strtoupper($temporada1);

$precioventa1 = $_POST['precioventa'];
$precioventa = strtoupper($precioventa1);

$tipo1 = $_POST['tipo'];
$tipo = strtoupper($tipo1);

$genero1 = $_POST['genero'];
$genero = strtoupper($genero1);

$ubicacion1 = $_POST['ubicacion'];
$ubicacion = strtoupper($ubicacion1);

$anno1 = $_POST['anno'];
$anno = strtoupper($anno1);


if (empty ($modelo) or empty ($descripcion) )
{
echo "<br><br><br><h2 align='center'>Debe completar con (*)</h2> ";

}
else{

$result = mysql_query("SELECT * FROM prenda WHERE Modelo = '$modelo'");
	if ($row = mysql_fetch_array($result) )
{
echo " <br><br><br> <h2 align='center'>El Modelo ya se encuentra registrado</h2>";
}
else {

// Inserto los datos en la tabla
$sql  =  sprintf("INSERT INTO prenda ( IDNegocio, Modelo, Cantidad, Descripcion, IDTemp, PrecioVtaCliente, Tipo, Genero, Ubicacion, anno) VALUES ('%s','%s','%s','%s','%s','%s','%s','%s','%s','%s')", mysql_real_escape_string($negocio), mysql_real_escape_string($modelo), mysql_real_escape_string($cantidad), mysql_real_escape_string($descripcion), mysql_real_escape_string($temporada), mysql_real_escape_string($precioventa), mysql_real_escape_string($tipo), mysql_real_escape_string($genero), mysql_real_escape_string($ubicacion), mysql_real_escape_string($anno)	);

			$res=mysql_db_query($BD,$sql,$Con);
	
			if(mysql_affected_rows()){
						
				echo "<br><br><br><center><h1>COMPLETADO</h1></center>";
		
				} else {
		
				echo "<center>No se pudo Guardar en la Base Datos, Intentelo Nuevamente</center>";
		
			} /* Cierre del else */
}	
}

?>

<br>
<br>
  



</html>
<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>