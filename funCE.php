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
          
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:10px;
    		overflow-x: hidden;
 	    position:relative;	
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
<td valign="top" width="237">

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
<td width="953" valign="top">

<div align="left">
  <div align="left">
<font face="Calibri" color="#003366"><div align="left"><h3>&nbsp;</h3>
  <h3>FUNCIONARIOS QUE CAMBIARON SUCURSAL</h3>
</div></font>
<br />


<form action="funCE.php" method="get">
<font face="Calibri" color="#003366">Buscar:</font>
<input type="text" name="criterio" size="22" maxlength="150">
<input type="submit" value="Buscar">
</form>
<br />

<?


$criterio = "where EstadoE != IDSucursal and EstadoE != '' and Estado != 'RECHAZADO' and Estado != 'PENDIENTE' and IDNegocio = '$emp' ";
$txt_criterio = "";
if ($_GET["criterio"]!="")
{
$txt_criterio = $_GET["criterio"];
$criterio = " where  EstadoE != IDSucursal and EstadoE != '' and Estado != 'RECHAZADO' and Estado != 'PENDIENTE'  and  (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Email like '%" . $txt_criterio . "%' )" ;
}

$sql="SELECT * FROM funcionarios ".$criterio;
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error es: " . mysql_error() );
$numeroRegistros=mysql_num_rows($res);
//si no hay registros
if($numeroRegistros<=0) 
{
    echo "<div align='left'>";
    echo "<font face='Calibri' color='#003366' size='+1'>No se encontraron resultados, busque nuevamente</font>";
    echo "</div>";
}
else
{
    if(!isset($orden))
    {
       $orden="ID";
    }
    $tamPag=500;
    if(!isset($_GET["pagina"]))
    {
       $pagina=1;
       $inicio=1;
       $final=$tamPag;
    }else{
       $pagina = $_GET["pagina"];
    }
    $limitInf=($pagina-1)*$tamPag;
    $numPags=ceil($numeroRegistros/$tamPag);
    if(!isset($pagina))
    {
       $pagina=1;
       $inicio=1;
       $final=$tamPag;
    }else
	  {
       $seccionActual=intval(($pagina-1)/$tamPag);
       $inicio=($seccionActual*$tamPag)+1;
       if($pagina<$numPags)
       {
          $final=$inicio+$tamPag-1;
       }else{
          $final=$numPags;
       }
       if ($final>$numPags){
          $final=$numPags;
       }
    }
//////////creacion de la consulta con limites
$sql="SELECT * FROM funcionarios ".$criterio." ORDER BY ".$orden." DESC LIMIT ".$limitInf.",".$tamPag;
$res=mysql_query($sql);

//////////fin consulta con limites
echo "<div align='left'>";
echo "<font face='Calibri' color='#003366' size='+1'>".$numeroRegistros." Cambios de Sucursal<BR><BR>";
echo '<a href="funCE1.php?emp='.$emp.'" ><font face="Calibri" color="#003366"><strong><img src="export_to_excel.gif" class="botonExcel" /></strong></font></a><br>';

echo '<table align="left" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" width="90%">';
echo "<tr><td>";
echo '<table align="center" border="1" cellpadding="0" cellspacing="0" width="100%"><tr bgcolor="#FFFFFF" class="small">';
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Rut</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Nombre Completo</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Sucursal Anterior</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Sucursal Actual</font></th>";

while($registro=mysql_fetch_array($res))
{
//************** busca direccion de la sucursal
	$sqls = "select * from sucursal where Codigo = '".$registro['IDSucursal']."' ";
	$rss = mysql_query($sqls);
	while($fls = mysql_fetch_array($rss))
	{	//echo $fls['Direccion']."<br>";
/////////////////////////
	$sqls2 = "select * from sucursal where Codigo = '".$registro['EstadoE']."' ";
	$rss2 = mysql_query($sqls2);
	while($fls2 = mysql_fetch_array($rss2))
	{//	echo $fls2['Direccion']."<br>";
/////////////////////////
		
		{ //echo $fle['RFantasia']."<br>";
///////////////////////	

	

		{ //echo $fle2['RFantasia']."<br>";
//////////////////////////////
?>


   <!-- tabla de resultados -->
<tr bgcolor="#FFFFFF" onMouseOver="this.style.backgroundColor='#FFFFFF';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#FFFFFF'"o"];" onClick="javascript:visible('<? echo $registro["Rut"] ;?>');">
<td align="left"><font size="2" face="Calibri" color="#003366"><? echo $registro["Rut"];?></font></td>
<td align="left"><font size="2" face="Calibri" color="#003366"><? echo $registro["ApellidoP"];?> <? echo $registro["ApellidoM"];?>, <? echo $registro["Nombre"];?></font></td>
<td align="left"><font size="2" face="Calibri" color="#003366"><? echo $fls2['Direccion'];?></font></td>
<td align="left"><font size="2" face="Calibri" color="#003366"><? echo $fls['Direccion'];?></font></td>
<!--
<td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? //echo $registro["Estado"]; ?></b></font></td>
-->
   

</tr>
<!-- fin tabla resultados -->
<?
			}//while empresa	
			}//while empresa	
		}////while sucursal 
		}////while sucursal anterior		
}//fin while
echo "</table>";
}//fin if
//////////a partir de aqui viene la paginacion
?>
    <br>
    <table border="0" cellspacing="0" cellpadding="0" align="center">
    <tr><td align="center" valign="top">
<?
    if($pagina>1)
    {
       echo "<a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".($pagina-1)."&orden=".$orden."&criterio=".$txt_criterio."'>";
       echo "<font face='verdana' size='-2'>anterior</font>";
       echo "</a> ";
    }
    for($i=$inicio;$i<=$final;$i++)
    {
       if($i==$pagina)
       {
          echo "<font face='verdana' size='-2'><b>".$i."</b> </font>";
       }else{
          echo "<a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".$i."&orden=".$orden."&criterio=".$txt_criterio."'>";
          echo "<font face='verdana' size='-2'>".$i."</font></a> ";
       }
    }
    if($pagina<$numPags)
   {
       echo " <a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".($pagina+1)."&orden=".$orden."&criterio=".$txt_criterio."'>";
       echo "<font face='verdana' size='-2'>siguiente</font></a>";
   }
//////////fin de la paginacion
?>
    </td></tr>
    </table>
	</div>
<br><br>


</div></td>

</tr>
  <tr>
    <td valign="top">&nbsp;</td>
    <td valign="top">&nbsp;</td>
  </tr>
</table>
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