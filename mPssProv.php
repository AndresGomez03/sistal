<?php 
session_start();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<?
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==4)
  {   
?>

<? 
include 'conexion.php';
include 'cabecera2.php';


?>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="css/menuBC.css" type="text/css" />
<!--[if IE 6]><style>#menu ul li.nivel1 {margin-bottom:-1px}</style><![endif]-->
<!--[if IE 7]><style>#menu ul li.nivel1 {margin-bottom:-2px}</style><![endif]-->

<!-- contenido javascript -->

<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rut").mask("99999999-*");
	
})
</script>


<!-- fin contenido javascript -->

<link href="css/tablaMant.css" rel="stylesheet" type="text/css"   />
<style type="text/css">
          
             .btnIngresa
            {
            background: url(/img/btnGuardar.jpg) no-repeat;
            cursor:pointer;
            border: none;
            height: 30px;
	    width: 90px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
			
			
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:10px;
    		
            }
                      
</style>




</head>
<body class="body">




<?
//parametroe que se reciben del menu (la opcion de negocio como vigilatesm, mujeres , etc)
$idNegocio = $_GET['emp'];
$emp = $_GET['emp']; 

?>

<!-- tabla que divide la pantalla, para verla poner border="1" -->
<table border="0" width="100%"><tr>
<td valign="top" width="236">

<!-- menu vertical desplegable -->
<div id='flyout_menu'>
<ul>
<li><a href='pdC1.php'><span>Cortes Disponibles</span></a></li>
<li><a href='pdFaINDProv.php'><span>Funcionarios</span></a>
 <ul>
	   <li><a href='pdFaINDProv.php'><span>Busqueda</span></a></li>
	   <li><a href='IngMan.php'><span>Ingreso de Tallas</span></a></li>
         <li><a href='arr.php'><span>Registro de Cambios</span></a></li>
         </ul>

<li><a href='#'><span>Procesos</span></a>   	
       <ul>
	     <li><a href='guiaManu.php'><span>Despacho Uniformes</span></a></li>
		 <li><a href='devolucionSet.php'><span>Devoluci&oacute;n Uniforme</span></a></li>
         <li><a href='ingTE.php'><span>Datos Recepci&oacute;n</span></a></li>
		 <li><a href='ingTF.php'><span>Ingreso Factura</span></a></li>
         <li><a href='guiaManuC.php'><span>Despacho Composturas</span></a></li>
		 <li><a href='ingTEC.php'><span>Datos Recepción Composturas</span></a></li>
       </ul>
<li><a href='#'><span>Consultas</span></a>   	
       <ul>
	  	 <li><a href='oc.php'><span>Curva de Tallas</span></a></li>
         <li><a href='pdC1.php'><span>Detalle Despacho</span></a></li>
		 <li><a href='pdSuc.php'><span>Funcionarios por Sucursal</span></a></li>
		 <li><a href='pdFaDE.php'><span>Uniformes Despachados</span></a></li>
		 <li><a href='pdFaEN.php'><span>Uniformes Entregados</span></a></li>
         <li><a href='pdFaRF.php'><span>Uniformes Facturados</span></a></li>
         <li><a href='pdFaARRProv.php'><span>Cambios por Funcionario</span></a></li>
		 <li><a href='pdFaARR.php'><span>Cambios por Prenda</span></a></li>
        </ul>
<li><a href='mPssProv.php'><span>Cambiar Contrase&ntilde;a</span></a></li>
<li><a href='cerrar_sesion.php'><span>Cerrar sesion</span></a></li>


<!-- fin menu vertical desplegable -->


</td>
<td width="1054" valign="top">

<div align="center">


<font color="#003366"><div align="center"><h3>CAMBIAR NOMBRE DE USUARIO Y CONTRASE&Ntilde;A</h3></div></font>
<?php 
if (isset($_SESSION['k_usuario'])) 
{
	$rut = $_SESSION["k_rut"];
	$usuario = $_SESSION["k_usuario"];
	$pass = $_SESSION["k_password"];
	$email = $_SESSION["k_email"];
	$sqli = mysql_query("SELECT * FROM login WHERE Rut = '$rut' ");
	//if ($row = mysql_fetch_array($sqli))
	//{ echo $row['RutFun']; }  
	while($row = mysql_fetch_array($sqli))
	{
		?>
	<form action="mPss1Prov.php" method="post">
	<table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla">
	<tr class="modo1" align="center">
	<td><font color="#003366">RUT</td>
	<td><font color="#003366">NOMBRE DE USUARIO</td>
	<td><font color="#003366">CONTRASE&Ntilde;A</td>
	</tr>
	<tr class="modo1" align="center">
	<td><input name="rutF"  readonly="" type="text" value="<? echo $row['Rut']; ?>"></td>
	<td><input name="user"   type="text" value="<? echo $row['usuario']; ?>"></td>
	<td><input name="pass"   type="text" value="<? echo $row['password']; ?>"></td>
	</tr>
	<tr class="modo1" align="center">
	<td colspan="3"><input type="submit" value="" class="btnIngresa" /></td>
	</tr>
	</table>
	</form>
	<?	
	}  

}


?>




</div>



</td>

</tr></table>
<!-- fin tabla divide pantalla-->




</body>
</html>


<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>