<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2)
  {
 include 'cabecera.php';
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<link href="css/tablaCab.css" rel="stylesheet" type="text/css"   />
<link href="css/menuV2.css" rel="stylesheet" type="text/css"   />

</head>

<body>
<table border="00" cellpadding="00" cellspacing="00" class="tabla">
<tr class="modo2">
  <td width="30%"valign="top" style="padding-left:10px;">Usuario :<strong><span class="Estilo4">
  </span>
   <?php 
	if (isset($_SESSION['k_usuario'])) 
	{
	   echo '<b>'.$_SESSION['k_nombres'].'</b>';
	}	
	?>
</strong>
    </td>
	<td  width="50%" valign="top"><? include'reloj.php' ;?></td>
    <td width="20%" valign="top"><div align="center" style="font-size:14px"><strong><a href="cerrar_sesion.php" class="Estilo5">Cerrar Sesion</a> </strong></div></td>
</tr>
</table>
<table align="left" width="20" height="800" border="0" bgcolor="#EFEFEF" >
<tr>
<td align="center" height="25"><b>MENU</b></td>
</tr>

<td valign="top" >
<div id="menu8">
		<ul>
	    <li><a href="menu1.php"  title="Empresas"><b>Empresas</b></a></li>
		<li><a href="menu2.php"  title="Funcionarias"><b>Funcionarias</b></a></li>
		<li><a href="menu3.php"  title="Descargas"><b>Descargas</b></a></li>
		<li><a href="menu4.php"  title="Envios"><b>Envios</b></a></li>
		<li><a  id="current" href="menu5.php"  title="Envios"><b>Envios</b></a></li>
		</ul>
</div>
</td>
</table>
<?  include'menuH5.php';?>

</body>
</html><?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>
