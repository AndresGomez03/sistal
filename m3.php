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
<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />
<link href="css/menuV9.css" rel="stylesheet" type="text/css"   />
<style type="text/css">
            .btnIngresa
            {
            background: url(/img/continuar.png) no-repeat;
            cursor:pointer;
            border: none;
            height: 24px;
	    width: 73px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
             
            
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:25px;
    		
            }
                      
</style>

</head>
<body class="body">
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

<table align="left" width="13%" height="90%" border="0" >
<tr>
	<td align="center" height="25" ></td>
</tr>
<tr>
	<td valign="top"  >
	<div id="menu8">
		<ul>
		    <li><a    href="m1.php"  title="Empresas"><b>Mantenedor</b></a></li>
		    <li><a    href="m2.php"  title="Operaciones"><b>Operaciones</b></a></li>
		    <li><a   id="current"href="m3.php"  title="Documentos"><b>Documentos</b></a></li>
		    <li><a   href="m4.php"  title="Consultas"><b>Consultas</b></a></li>	
		    <li><a   href="m5.php"  title="Envios"><b>Envios</b></a></li>			 	 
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



<?  include'mH3.php';?>
</body>
</html><?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>