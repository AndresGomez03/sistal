<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==8)
  {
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
		<ul>
		    <li><a   id="current"  href="frmR8.php"  title="Ingrese o modifique sus tallas"><img src="../img/menuV/cambiartallas.jpg"  /></a></li>
		    <li><a   href="cempR8.php"  title="Cambie sucursal"><img src="../img/menuV/sucursal.png"  /></a></li>
		    <li><a   href="mPssR8.php"  title="Cambie nombre de usuario y/o contrase&ntilde;a"><img src="../img/menuV/pass.png"  /></a></li>	
		    <li><a   href="cerrar_sesion.php"  title="Cerrar sesion"><img src="../img/menuV/cerrarsesion.png"  /></a></li>	
		</ul>
	</td>
</tr>


<tr>
<td><br></td>
</tr>
</table>

<!--
<table align="left" width="50px" height="100%" border="0" >
<tr>
	<td valign="top"  >
	<div id="menu8">
		<ul>
		    <li><a   id="current"  href="frmR8.php"  title="Ingrese o modifique sus tallas"></a><img src="/img/menu/cambiartallas.png" width="147" height="23" /></li>
		    <li><a   href="cempR8.php"  title="Cambie Sucursal"><b>Cambiar Sucursal</b></a></li>
		    <li><a   href="mPssR8.php"  title="Cambie Nombre de Usuario y/o Contrase&ntilde;a"><b>Cambiar Contrase&ntilde;a </b></a></li>	
		    <li><a   href="cerrar_sesion.php"  title="Cerrar sesion"><b>Cerrar sesion</b></a></li>	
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
</html><?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>