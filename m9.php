<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==8)
  {
 include 'cabecera.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta http-equiv="Content-Type" content="text/html; charset=windows-1252">


<link href="css/menuV9.css" rel="stylesheet" type="text/css"   />
</head>
<body background="img/nubes.jpg">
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
	<td  width="100%" valign="top"><? include'reloj.php' ;?></td>
 
</tr>
</table>


<table align="left" width="50px" height="100%" border="0" >
<tr>
	<td align="center" height="25"><b></b></td>
</tr>
<tr>
	<td valign="top"  >
	<div id="menu8">
	<br><br>
		<ul>
		    <li><a   href="frmR8.php"  title="Ingrese o modifique sus tallas"><b>Ingreso Tallas</b></a></li>
		    <li><a   href="cempR8.php"  title="Cambie sucursal"><b>Cambiar Sucursal</b></a></li>
		    <li><a   href="mPssR8.php"  title="Cambie nombre de usuario y/o contrase&ntilde;a"><b>Cambiar Contrase&ntilde;a </b></a></li>	
		    <li><a   href="cerrar_sesion.php"  title="Cerrar sesion"><b>Cerrar sesion</b></a></li>	
		    
		    
		</ul>
	</div>
	</td>
</tr>


<tr>
<td><br>
</td>
</tr>

</table>



<?  //include'mh1.php';?>
</body>
</html><?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>