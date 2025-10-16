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

$rut = $_POST['rut'];

$nombre1 = $_POST['nombre'];
$nombre = strtoupper($nombre1);

$rfantasia1 = $_POST['rfantasia'];
$rfantasia = strtoupper($rfantasia1);

$direccion1 = $_POST['direccion'];
$direccion = strtoupper($direccion1);

$giro1 = $_POST['giro'];
$giro = strtoupper($giro1);

$contacto1 = $_POST['contacto'];
$contacto = strtoupper($contacto1);

$idneg = $_POST['idneg'];

//echo "ideng= ".$idneg."<br>" ;

if (empty ($rut) or empty ($nombre) )
{
echo "<br><br><br><h2 align='center'>Debe completar con (*)</h2> ";

}
else{

$result = mysql_query("SELECT * FROM empresa WHERE Rut = '$rut'");
	if ($row = mysql_fetch_array($result) )
{
echo " <br><br><br> <h2 align='center'>El Rut ya se encuentra registrado</h2>";
}
else {

// Inserto los datos en la tabla
$sql  =  sprintf("INSERT INTO empresa ( Rut, Nombre, Giro, Direccion, Contacto, IDNegocio,RSocial, RFantasia) VALUES ('%s','%s', '%s','%s','%s','%s','%s','%s')", mysql_real_escape_string($rut), mysql_real_escape_string($nombre), mysql_real_escape_string($giro), mysql_real_escape_string($direccion), mysql_real_escape_string($contacto), mysql_real_escape_string($idneg), mysql_real_escape_string($nombre), mysql_real_escape_string($rfantasia)	);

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