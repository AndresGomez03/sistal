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
<style>#menu ul li.nivel1 {margin-bottom:-1px}</style>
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
          
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:10px;
    		overflow-x: hidden;
 	    position:relative;	
            }
              
              .adeco
            {
             text-decoration:none;
             color: #336699;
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
<td valign="top" width="238">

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



<!-- fin menu vertical desplegable --></td>
<td width="1052" valign="top">

<div align="center">
  
  
  <?

$emp=0;

if($_SESSION["k_idnegocio"]!=0)
{
$emp= $_SESSION["k_idnegocio"];
}
else if ($_POST['emp']!="")
{  
  $emp = $_POST['emp'];  
  }
  else if($_GET['emp']!= "")
  {
  $emp = $_GET['emp'];  	
  }

/*
echo "Session= ". $_SESSION["k_idnegocio"]."<br />"; 
echo "post= ". $_POST['emp']."<br />"; 
echo "get= ". $_GET['emp']."<br />"; 
*/

if($emp > 0 )
{

$sql0="SELECT * FROM funcionarios where IDNegocio = " . $emp . " ";//total funcionarios 
$res0=mysql_query($sql0) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros0=mysql_num_rows($res0);


$sql0a="SELECT * FROM funcionarios where Estado != 'RECHAZADO' and IDNegocio = " . $emp . " and Estado != 'PENDIENTE' ";//total funcionarios 
$res0a=mysql_query($sql0a) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros0a=mysql_num_rows($res0a);


$tipoC1 = "OK";
$criterio1 = "where EstadoT like '%" . $tipoC1 . "%' and  IDNegocio = " . $emp . " and Estado!='RECHAZADO' and Estado!='PENDIENTE' ";
$sql1="SELECT * FROM funcionarios ".$criterio1;
$res1=mysql_query($sql1) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros1=mysql_num_rows($res1); // con talla


$criterio1 = "where EstadoT = '' and  IDNegocio = " . $emp . " and Estado!='RECHAZADO' and Estado!='PENDIENTE'  ";  
$sqlST="SELECT * FROM funcionarios ".$criterio1;
$resST=mysql_query($sqlST) or die( "Error en la consulta: $sqlST, el error  es: " . mysql_error() );
$numeroRegistrosst=mysql_num_rows($resST); // sin talla


$tipoC = "PENDIENTE";
$criterio = "where Estado like '%" . $tipoC . "%' and  IDNegocio = " . $emp . " and EstadoT = 'OK'";
$sql="SELECT * FROM funcionarios ".$criterio;
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros=mysql_num_rows($res); // pendientes

$tipoC2 = "RECHAZADO";
$criterio2 = "where Estado like '%" . $tipoC2 . "%' and  IDNegocio = " . $emp . "";
$sql2="SELECT * FROM funcionarios ".$criterio2;
$res2=mysql_query($sql2) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros2=mysql_num_rows($res2); // rechazados

$tipoC3 = "ACEPTADO";
$criterio3 = "where Estado like '%" . $tipoC3 . "%' and  IDNegocio = " . $emp . "";
$sql3="SELECT * FROM funcionarios ".$criterio3;
$res3=mysql_query($sql3) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros3=mysql_num_rows($res3);

$tipoC5 = "ENTREGADO";
$criterio5 = "where Estado like '%" . $tipoC5 . "%' and Guia != '0' and IDNegocio = " . $emp . "";
$sql5="SELECT * FROM funcionarios ".$criterio5;
$res5=mysql_query($sql5) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros5=mysql_num_rows($res5);

//con cambio de empresa
$criterio4 = "where  EstadoE != IDSucursal and EstadoE != '' and Estado != 'RECHAZADO' and Estado != 'PENDIENTE' and  IDNegocio = " . $emp . "";
$sql4="SELECT * FROM funcionarios ".$criterio4;
$res4=mysql_query($sql4) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros4=mysql_num_rows($res4);

$criterio7 = "where DespachoN !='' and  IDNegocio = ".$emp."";
$sql7="SELECT * FROM funcionarios ".$criterio7;
$res7=mysql_query($sql7) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros7=mysql_num_rows($res7);

$criterio8 = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE'  and EstadoT='OK' and PVenta NOT LIKE '' and IDNegocio=".$emp." ";
$sql8="SELECT * FROM funcionarios ".$criterio8;
$res8=mysql_query($sql8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros8=mysql_num_rows($res8);

$criterio9 = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE'  and EstadoT='OK' and Recepcion != '0' and Factura != '0' and IDNegocio=".$emp." ";
$sql9="SELECT * FROM funcionarios ".$criterio9;
$res9=mysql_query($sql9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros9=mysql_num_rows($res9);

}else{

}
	echo "</p>";
	
	//echo "emp2= ".$emp."<br />";

?>



  <div align="center">
    <p>&nbsp;</p>
  <table width="68%" height="186" border="1" cellpadding="00" cellspacing="00" class="tabla3">

    <tr><th height="31" colspan="4" class="Estilo3" scope="row"><center><font color="#003366" face='Calibri' size='+2'>RESUMEN</font></center></th></tr>
	  
	  
	<tr >
      
	  
	  
      <th width="357" height="29" class="Estilo4" scope="row"><center><font color="#003366" face='Calibri' size='+1'>
	  <?  echo '<a href="pdFaCT.php?emp='.$emp.'"  class="adeco">'  ?>
	  Funcionarios Tallados</font></center></th>
      <td width="61" class="Estilo4"><div align="center" class="Estilo21 Estilo22"><p align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros1 ;?></font></strong></p></div></td>
	  
	  
      <th width="294" height="29" class="Estilo4" scope="row"><center><font color="#003366" face='Calibri' size='+1'>
        <?  echo '<a href="pdFaEN.php?emp='.$emp.'"   class="adeco">'  ?>
		Uniformes Entregados</font></center></th>
      <td width="67" class="Estilo20"><div align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros5 ;?></font></strong></div></td></tr>
    <tr  style="background-color:color:white;">
	
	
      
	  
	  
      <th width="357" height="35" class="Estilo4" scope="row"><center><font color="#003366" face='Calibri' size='+1'>
	  <?  echo '<a href="pdFaST.php?emp='.$emp.'"  class="adeco">'  ?>
      Funcionarios sin Tallaje</font></center></th>
      <td class="Estilo20"><div align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistrosst ;?></font></strong></div></td>
	  
	  
      <th width="294" height="29" class="Estilo4" scope="row"><center><font color="#003366" face='Calibri' size='+1'>
        <?  echo '<a href="pdFaARRProv.php?emp='.$emp.'"  class="adeco">'  ?>
		Cambios</font></center></th>
      <td class="Estilo20"><div align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros8 ;?></font></strong></p></div></td>
	  
	  
      <tr>
	  
	  
	  
      <th width="357" height="31" class="Estilo4" scope="row"><center><font color="#003366" face='Calibri' size='+1'>
          <?  echo '<a href="pdFaTN.php?emp='.$emp.'"  class="adeco">'  ?>
        Total Funcionarios</font></center></th>
      <td class="Estilo4"><div align="center" class="Estilo21"><p align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros0a ;?></font></strong></p></div></td>
	  
	  
      <th width="294" height="31" class="Estilo4" scope="row"><center>
        <font color="#003366" face='Calibri' size='+1'>
          <?  echo '<a href="pdFaRF.php?emp='.$emp.'"  class="adeco">'  ?>
        Funcionarios Facturados </font>
      </center></th>
		
		
      <td class="Estilo4"><div align="center" class="Estilo21"><p align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros9 ;?></font></strong></p></div></td>
      </tr>
	  
	  
    <tr  style="background-color:color:white;">
      
    <th width="357" height="29" class="Estilo4" scope="row"><center>
      <font color="#003366" face='Calibri' size='+1'>
      <?  echo '<a href="funCE.php?emp='.$emp.'"  class="adeco" >'  ?>Cambios De  Sucursal</font>
    </center></th>
      <td class="Estilo4"><div align="center" class="Estilo21"><p align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros4 ;?></font></strong></p></div></td>
      <th width="294" height="29" class="Estilo4" scope="row"><center><font color="#003366" face='Calibri' size='+1'>
	  <?  echo '<a href="regP.php?emp='.$emp.'" class="adeco">'  ?>
	  Solicitudes Pendientes</font></center></th>
          <td width="67" class="Estilo4"><div align="center" class="Estilo21"><p align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros ;?></font></strong></p></div></td>
      </tr>
    <tr  style="background-color:color:white;">
      
      <th width="357" height="29" class="Estilo4" scope="row"><center>
        <font color="#003366" face='Calibri' size='+1'>
      <?  echo '<a href="pdC1.php?emp='.$emp.'"   class="adeco">'  ?>
      Disponible Para Confecci&oacute;n</font>
      </center></th>
      <td class="Estilo4"><div align="center" class="Estilo21">
        <p align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros7 ;?></font></strong></p>
      </div></td>
      <th class="Estilo4" scope="row">&nbsp;</th>
      <td class="Estilo4">&nbsp;</td>
    </tr>
  </table>
  
</div>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
<center>
  <br>

  <?
//include 'pie.php';
?>
</center>
</table>
</body>
</html>
<?php 

}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>