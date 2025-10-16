<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if( $_SESSION["k_rol"]==4 or  $_SESSION["k_rol"]==2)
  {
 include 'cabecera.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta http-equiv="Content-Type" content="text/html; charset=euc-jp">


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
  <td valign="top" style="padding-left:10px;">Usuario :<strong><span class="Estilo4">
  </span>
   <?php 
	if (isset($_SESSION['k_usuario'])) 
	{
	   echo '<b>'.$_SESSION['k_nombres'].'</b>';
	}	
	?>
</strong>
    </td>
	<td  valign="top"><? include'reloj.php' ;?></td>
 
</tr>
</table>


<table align="left" width="15%" height="100%" border="0" >
<tr>
	<td align="center" height="25px"><b></b></td>
</tr>
<tr>
	<td valign="top"  >
	<div id="menu8">
		<ul>
		    <li><a   id="current"  href="inicioE.php"  title="Informacion Resumida de Ingresos"><b>Cuadro Resumen</b></a></li>
		    <li><a   href="mh4a.php"  title="Registrar Funcionarios que no estan en la Nomina"><b>Ingresar Funcionarios</b></a></li>
		    <li><a   href="mh4b.php"  title="Gestion Productiva de Uniformes"><b>Procesos Productivos</b></a></li>
		    <li><a   href="mh4c.php"  title="Ingresar Movimientos de Entrada y Salida de Set"><b>Registro De Movimientos</b></a></li>	
		    <li><a   href="mh4d.php"  title="Informes en pantalla y Excel"><b>Informes y Reportes</b></a></li>
			<li><a   href="mPssE.php"  title="Cambie Nombre de Usuario y/o Contrase&ntilde;a"><b>Cambiar Contrase&ntilde;a</b></a></li>
		    <li><a   href="cerrar_sesion.php"  title="Cerrar sesion"><b>Cerrar sesion</b></a></li>
		    
		    
		    </a></li>		 	 
		</ul>
	</div>
	</td>
</tr>


<tr>
<td><br>
</td>
</tr>

</table>



<? // include'mh4a.php';?>
</body>
</html>


<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>