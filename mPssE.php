<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==4 or $_SESSION["k_rol"]==1 or $_SESSION["k_rol"]==2)
{
 include 'conexion.php';
include 'cabecera.php';
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<head>
<link href="css/tblAm.css" rel="stylesheet" type="text/css"   />
<link href="css/tablaCab.css" rel="stylesheet" type="text/css"   />
<title>Formulario</title>
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rut").mask("99999999-*");
})
</script>
</head>
<body bgcolor="#EFEFEF">
<br />
<br />

<?php 
if (isset($_SESSION['k_usuario'])) 
{
	$id = $_SESSION["k_id"];
	$rut = $_SESSION["k_rut"];
	$usuario = $_SESSION["k_usuario"];
	$pass = $_SESSION["k_password"];
	$email = $_SESSION["k_email"];
		
	$sqli = mysql_query("SELECT * FROM login WHERE ID = '$id' ");
	//if ($row = mysql_fetch_array($sqli))
	//{ echo $row['RutFun']; }  
	while($row = mysql_fetch_array($sqli))
	{
	?>
	<form action="mPssE1.php" method="post">
	
	<table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla">
	<tr class="modo3">
	<td colspan="4">Cambiar Datos de Inicio de Sesion</td>
	<tr class="modo2" align="center">
	<td>Rut</td>
	<td>Nombre de Usuario</td>
	<td>Password</td>
	</tr>
	<tr class="modo1" align="center">
	<td><input name="rutF"  readonly="" type="text" value="<? echo $row['Rut']; ?>"></td>
	<td><input name="user"   type="text" value="<? echo $row['usuario']; ?>"></td>
	<td><input name="pass"   type="text" value="<? echo $row['password']; ?>"></td>
	</tr>
	<tr class="modo1" align="center">
	<td colspan="3"><input type="submit" value="Guardar" /></td>
	</tr>

	</tr>
	
	</table>
	
	</form>
	
<br>
<br>
<br>
<br>
	<a href="inicioE.php" ><h3 align="center">Volver</h3></a>
<br>
<br><br><br>
	<?	
	}  

}//if isset usuario
include 'pie.php';

}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>