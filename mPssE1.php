<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==4)
{
 include 'conexion.php';
include 'cabecera.php'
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

<?php 
if (isset($_SESSION['k_usuario'])) 
{
$rut = $_SESSION["k_rut"];
$rt = $_POST["rutF"];
$usu = $_POST["user"];
$pas = $_POST["pass"];

if (empty($usu) or empty($usu))
{
echo "<br><br><br><h2 align='center' >Debe Ingresar Datos<br><br><br><br><br><br><br><br></h2>";
}
else{
/*
echo $rut."<br>";
echo $rt."<br>";
echo $usu."<br>";
echo $pas."<br>";
*/
$sql="Update login Set  usuario='$usu' , password='$pas' Where Rut='$rut'";
mysql_query($sql);
if(mysql_affected_rows())
{
   echo "<br><br><br><h1><div align='center'>Actualizado</div></h1>";
} else {
		echo "<br><br><br><center>No se pudo, Intente nuevamente  </center><br><br>";
		} 


/*
$sqli = mysql_query("SELECT * FROM login WHERE Rut = '$rut' ");
//if ($row = mysql_fetch_array($sqli))
//{ echo $row['RutFun']; }  
while($row = mysql_fetch_array($sqli))
{
echo $row['Rut'];
}  
*/
}
}//if isset usuario

?>
<br>
<br>
<br>
<br>
	<a href="mPssE.php" ><h3 align="center">Volver</h3></a>
<br>
<br><br><br>

<?
include 'pie.php';

}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>