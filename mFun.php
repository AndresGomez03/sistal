<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==3)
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


<table align="left" width="15%" height="90%" border="0" bgcolor="#EFEFEF" >
<tr>
	<td align="center" height="25"><b>PLANIFICACION</b></td>
</tr>
<tr>
	<td valign="top"  >
	<div id="menu8">
		<ul>
		    <li><a    href="m1.php"  title="Empresas"><b>Mantenedor</b></a></li>
		    <li><a   href="m2.php"  title="Operaciones"><b>Operaciones</b></a></li>
		    <li><a   href="m3.php"  title="Documentos"><b>Documentos</b></a></li>
		    <li><a   href="m4.php"  title="Consultas"><b>Consultas</b></a></li>	
		    <li><a   href="m5.php"  title="Envios"><b>Envios</b></a></li>			 	 
		</ul>
	</div>
	</td>
</tr>

<tr>
	<td valign="top"  align="center" height="25"><b>PRODUCCION</b></td>
</tr>
<tr>
	<td valign="top"  >
	<div id="menu8">
		<ul>
		    <li><a   href="m6.php"  title="Orden de trabajo"><b>Orden de trabajo</b></a></li>
		    <li><a   href="sistrato.php"  title="Sistema de Tratos"><b>Sistema de Tratos</b></a></li>
		    <li><a   href="m8.php"  title="Stock por bodegas"><b>Stock por bodegas</b></a></li>
		    <li><a  id="current"  href="m9.php"  title="Consultas"><b>Maestros</b></a></li>
		</ul>
	</div>
	</td>
</tr>

<tr>
<td><br>
</td>
</tr>

</table>



<?  include'mh1.php';?>
</body>
</html><?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>