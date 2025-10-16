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

$idempresa = $_POST['idempresa'];
//$idempresa = strtoupper($idempresa1);

$direccion1 = $_POST['direccion'];
$direccion = strtoupper($direccion1);

$comuna1 = $_POST['comuna'];
$comuna = strtoupper($comuna1);

$region1 = $_POST['region'];
$region = strtoupper($region1);

$telefono1 = $_POST['telefono'];
$telefono = strtoupper($telefono1);

$email1 = $_POST['email'];
$email = strtoupper($email1);

$encargado1 = $_POST['encargado'];
$encargado = strtoupper($encargado1);

$nombre1 = $_POST['nombre'];
$nombre = strtoupper($nombre1);

if (empty ($comuna) or empty ($direccion) )
{
echo "<br><br><br><h2 align='center'>Debe completar </h2> ";

}
else{

	$result = mysql_query("SELECT Nombre FROM sucursal WHERE IDEmpresa = '".$idempresa."'");
	
	$cont = 0;
	while($row = mysql_fetch_array($result, MYSQL_ASSOC)) 
	{
	
	//echo "<br> nom= ".$row['Nombre'];
	if($row['Nombre'] == $nombre)
		{
		
		$cont = $cont + 1;
		}else{
		//echo "ciclo";
		}
	}
	
	
	if ($cont > 0)
	{
		echo " <br><br><br> <h2 align='center'>La sucursal ya se encuentra registrada</h2>";
	}
	else {

	// Inserto los datos en la tabla
	$sql  =  sprintf("INSERT INTO sucursal ( IDEmpresa,Nombre ,Direccion, Comuna, Region, Telefono, Email, Encargado) VALUES ('%s','%s','%s', '%s','%s','%s','%s','%s')", mysql_real_escape_string($idempresa), mysql_real_escape_string($nombre),mysql_real_escape_string($direccion), mysql_real_escape_string($comuna), mysql_real_escape_string($region), mysql_real_escape_string($telefono), mysql_real_escape_string($email), mysql_real_escape_string($encargado));

			$res=mysql_db_query($BD,$sql,$Con);
	
			if(mysql_affected_rows())
			{						
				echo "<br><br><br><center><h1>COMPLETADO</h1></center>";		
			} else 
			{		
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