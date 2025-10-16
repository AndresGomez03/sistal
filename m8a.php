<?php 
/*
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==3 or $_SESSION["k_rol"]==5 or $_SESSION["k_rol"]==6)
  {
  */
  
 include 'cabecera2.php';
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


<table align="left" width="10%" height="150%" border="0" >
<tr>
	<td valign="top"  >
	<!--<div id="menu8">-->
	<br><br>
		<ul><li><a   href="DetManualUnif.php"  title="Descarge en PDF manual de uniformes banco de chile"><img src="../img/menuV/manualuniformes.png"></a></li>
		<ul> <li><a   href="preguntasfrecuentes.php"  title="Preguntas Frecuentes"><img src="../img/menuV/preguntasfrecuentes.png"></a></li>
		
		<br>
		    <li><a  id="current"   href="TallasFun.php"  title="Revise las tallas solicitadas"><img src="../img/menuV/tallasregistradas.png"></a></li>
		    <li><a   href="frm.php"  title="Ingrese o modifique sus tallas"><img src="../img/menuV/cambiartallas.jpg"></a></li>
		    <li><a   href="cemp.php"  title="Cambie Segmento o Sucursal"><img src="../img/menuV/sucursal.png"></a></li>
			
			
			
		<?php /*?>	<li><a   href="EstadoFun.php"  title="Conozca el estado de su solicitud"><img src="../img/menuV/estadosolicitud.png"></a></li>	<?php */?>
			 
		    <li><a   href="mPss.php"  title="Cambie Nombre de Usuario y/o Contrase&ntilde;a"><img src="../img/menuV/pass.png"></a></li>
		    <li><a   href="cerrar_sesion.php"  title="Cerrar sesion"><img src="../img/menuV/cerrarsesion.png"></a></li>
		    
		    </a></li>		 	 
		</ul>
	<img src="img/fechas.jpg" width="180" height="178" align="left" >
	</td>
</tr>


<tr>
<td><br></td>
</tr>
</table>


<!--
<table align="left" width="15%" height="100%" border="0" >
<tr>
	<td valign="top"  >
	<div id="menu8">
		<ul>
		    <li><a  id="current"   href="frm.php"  title="Ingrese o modifique sus tallas"><b>Cambiar Tallas</b></a></li>
		    <li><a   href="cemp.php"  title="Cambie Segmento o Sucursal"><b>Cambiar Sucursal</b></a></li>
		    <li><a   href="mPss.php"  title="Cambie Nombre de Usuario y/o Contrase&ntilde;a"><b>Cambiar Contrase&ntilde;a</b></a></li>
		    <li><a   href="TallasFun.php"  title="Revise las tallas solicitadas"><b>Tallas Registradas</b></a></li>
		    <li><a   href="EstadoFun.php"  title="Conozca el estado de su solicitud"><b>Estado Solicitud</b></a></li>	
		    <li><a   href="DetManualUnif.php"  title="Descarge en PDF manual de uniformes banco de chile"><b>Manual Uniformes</b></a></li>
		    <li><a   href="cerrar_sesion.php"  title="Cerrar sesion"><b>Cerrar sesion</b></a></li>
		    
		    
		    </a></li>		 	 
		</ul>
	</div>	</td>
</tr>


<tr>
<td><br></td>
</tr>
</table>
-->




<?  //include'mh1.php';?>
</body>
</html>


<?php 
/*
}
else
{session_destroy();
 header("Location: intranet.php");}
}
*/

?>