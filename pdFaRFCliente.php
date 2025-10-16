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
  if($_SESSION["k_rol"]==1)
  {   
?>

<? 
include 'conexion.php';
include 'cabecera2.php';
include 'cambia_fecha.php';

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


<p> </p>
<table border="0" width="100%"><tr>
<td valign="top" width="238">

<!-- menu vertical desplegable -->
<div id='flyout_menu'>
<ul>

<li><a href='pdFaINDCliente.php'><span>Buscar Trabajador</span></a></li>
<li><a href='editFun.php'><span>Mantenedor</span></a></li>
<li><a href='regPClient.php'><span>Nuevas Solicitudes</span></a></li>
<li><a href='#'><span>Envio a Corte</span></a>
           <ul>	               
		<?
		 $sql4="Select * From negocio ";
	         $result4=mysql_query($sql4);						
		 while ($row4=mysql_fetch_array($result4))
	 	  { 
		  echo "<li><a href='pdFaOk1d.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
		  }
		  ?>
        </ul></li>
		<li><a href='#'><span>Consultas</span></a>   	
      <ul> 
         <li><a href='#'><span>Uniformes en Confeccion</span></a>
		 <ul><?
			 $sql4="Select * From negocio ";
				 $result4=mysql_query($sql4);						
			 while ($row4=mysql_fetch_array($result4))
			  { 
			  echo "<li><a href='pdFaCTCliente.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
			  }
			  ?>
			</ul>
		 </li>
		 <li><a href='#'><span>Curva de Tallas</span></a>
		 <ul><?
			 $sql4="Select * From negocio ";
				 $result4=mysql_query($sql4);						
			 while ($row4=mysql_fetch_array($result4))
			  { 
			  echo "<li><a href='ocCliente.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
			  }
			  ?>
			</ul>		 
		 </li>
		  <li><a href='regPClientST.php'><span>Nuevos ingresos sin Talla</span></a></li>
		  <li><a href='funCECliente.php'><span>Cambios de Direccion</span></a></li>
         <li><a href='funACliente.php'><span>Solicitudes Aprobadas</span></a></li>
		 <li><a href='funRCliente.php'><span>Solicitudes Rechazadas</span></a></li>
         <li><a href='#'><span>Uniformes Despachados</span></a>
		 <ul><?
			 $sql4="Select * From negocio ";
				 $result4=mysql_query($sql4);						
			 while ($row4=mysql_fetch_array($result4))
			  { 
			  echo "<li><a href='pdFaDECliente.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
			  }
			  ?>
			</ul>
		 </li>
		 <li><a href='pdFaENCliente.php'><span>Uniformes Recibidos</span></a></li>
         <li><a href='pdFaRFCliente.php'><span>Uniformes Facturados</span></a></li>
		 <li><a href='#'><span>Resumen Cambios</span></a>
      <ul>
      		<li><a href='pdFaARRCliente.php'><span>Informe Por Persona</span></a></li>
         		<li><a href='pdFaARRPrenda.php'><span>Informe Por Prenda</span></a></li>
       		</ul>
       </ul>
		<li><a href='#'><span>Cambios Solicitados</span></a>
			<ul>	               
		<?
		 $sql4="Select * From negocio ";
	         $result4=mysql_query($sql4);						
		 while ($row4=mysql_fetch_array($result4))
	 	  { 
		  echo "<li><a href='regAClient.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
		  }
		  ?>
        </ul>
		</li>
	<li><a href='#'><span>Facturacion</span></a>
	<ul>	               
		<?
		 $sql4="Select * From negocio ";
	         $result4=mysql_query($sql4);						
		 while ($row4=mysql_fetch_array($result4))
	 	  { 
		  echo "<li><a href='pdF1.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
		  }
		  ?>
        </ul></li>
	<li><a href='#'><span>Exportar Excel</span></a>   	
     <ul>
         <li><a href='pdFaTNeCliente.php'><span>Total Funcionarios</span></a></li>
         <li><a href='#'><span>Tallas Funcionarios</span></a>
		 <ul>	               
		<?
		 $sql4="Select * From negocio ";
	         $result4=mysql_query($sql4);						
		 while ($row4=mysql_fetch_array($result4))
	 	  { 
		  echo "<li><a href='pdC1_eCliente.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
		  }
		  ?>
        </ul>
		  </li>
		  <li><a href='encuesta.php'><span>Encuesta Funcionarios</span></a></li>
		 </ul>
	<li><a href='mPssClient.php'><span>Cambiar Contrase&ntilde;a</span></a></li>
 <li><a href='cerrar_sesion.php'><span>Cerrar sesion</span></a></li>
 
 <li></li> <li></li> <li></li>
 <li><a href='#'><span>Nueva Temporada</span></a>
	<ul><li><a href='pdFaOk1dC.php'><span>1. Cierre Temporada</span></a></li>
	<li><a href='pdFaOk1dI.php'><span>2. Inicio Nueva Temporada</span></a></ul></li>
<li><a href='#'><span>Otras Temporadas</span></a>
	<ul><li><a href='pdFaTAe.php'><span>Total Temporada</span></a></li>
	<li><a href='#'><span>Detalle Facturas</span></a><ul>     
		<?
		 $sql4="Select * From negocio ";
	         $result4=mysql_query($sql4);						
		 while ($row4=mysql_fetch_array($result4))
	 	  { 
		  echo "<li><a href='pdF1TA.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
		  }
		  ?>
        </ul></li>
		<li><a href='editFunTA.php'><span>Mantenedor</span></a>
		</ul></ul>
</li>

<!-- fin menu vertical desplegable -->


</td>
<td width="1053" valign="top">

<div align="left"  >

<script>
function popupCenter(pageURL, title, w, h) {

    var left = (screen.width / 2)  - (w / 2);
    var top  = (screen.height / 2) - (h / 2);
    var targetWin = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width='+w+', height='+h+', top='+top+', left='+left);
}
</script>

<?


//$qry=mysql_query("SELECT * FROM prenda where IDNegocio='1' order by ID ASC");
//$t=mysql_num_rows($qry);
//////************** consultas de tabla
$criterio = "where IDNegocio!='' and Recepcion != '0' and Factura != '0'";
$txt_criterio = "";
if ($_GET["criterio"]!="")
{

$txt_criterio = $_GET["criterio"];
$mystring = $txt_criterio;
	$findme   = ' ';
	$pos = strpos($mystring, $findme);

	if ($pos === false) 
	{


$criterio = " where  Recepcion != '0' and Factura != '0' and ( Rut like  '%".trim($txt_criterio)."%' or Nombre like '%".trim($txt_criterio)."%' or ApellidoP like '%".trim($txt_criterio)."%' or ApellidoM like '%".trim($txt_criterio)."%' or Email like '%".trim($txt_criterio)."%' or Factura like '%".trim($txt_criterio)."%')" ;

} 
	else 
	{					
		$porcion = explode(" ", $txt_criterio);
					
		$criterio = " where  Recepcion != '0' and Factura != '0' and( Nombre like '%" . $porcion[0] . "%' and ApellidoP like '%" . $porcion[1] . "%' and ApellidoM like '%".$porcion[2]."%')" ;
		
	}
 // $criterio = "where Estado != 'RECHAZADO' and  Estado != 'PENDIENTE'  and EstadoT = 'OK' and IDNegocio='".$emp."' ";
}

$sql="SELECT funcionarios.*, ADDDATE(Despacho, INTERVAL 30 DAY) as FechaEntrega FROM funcionarios ".$criterio;


$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros=mysql_num_rows($res);
if($numeroRegistros<=0)
{
     echo "<div align='left'>";
    echo "<font face='BCH Beta Light' color='#003366' size='+1'>No se encontraron resultados, busque nuevamente</font>";
    echo "</div>";
}else
{
    if(!isset($orden))
    {
       $orden="FechaTalla";
    }
    $tamPag=10000;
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

if (!empty($_GET["orden"]))
{
$sql="SELECT funcionarios.*, ADDDATE(Despacho, INTERVAL 30 DAY) as FechaEntrega FROM funcionarios ".$criterio." ORDER BY ApellidoP ASC LIMIT ".$limitInf.",".$tamPag;
}
else{
$sql="SELECT funcionarios.*, ADDDATE(Despacho, INTERVAL 30 DAY) as FechaEntrega FROM funcionarios ".$criterio."  ORDER BY ApellidoP ASC LIMIT ".$limitInf.",".$tamPag;
}


$res=mysql_query($sql);

//////////fin consulta con limites
//echo "<div align='center'>";
?>
<div align="left">
<font face="BCH Beta Light" color="#003366"><div align="left"><h3>TOTAL FUNCIONARIOS FACTURADOS</h3></div></font>

 
</div>
<BR />
<form action="pdFaRFCliente.php" method="get">

  <div align="left"><font face="BCH Beta Light" color="#003366">Buscar:</font>
    <input type="text" name="criterio" size="22" maxlength="150">
    
      <? echo  "<input type='hidden' name='emp'  value='".$emp."'>" ?>
    
      <input type="submit" value="Buscar">
    
  </div>
</form>
<br />
<?

echo "<div align='left'>";
echo "<font face='BCH Beta Light' color='#003366' size='+1'>".$numeroRegistros." Funcionarios Facturados<BR><BR>";
echo '<a href="pdFaRFeCliente.php?emp='.$emp.'" ><img src="img/excel.jpg" align="center"></a><br>';


if(isset($txt_criterio)){
}
echo '<table align="left" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" width="90%">';
echo "<tr><td>";
echo '<table align="center" border="1" cellpadding="0" cellspacing="0" width="100%"><tr bgcolor="#FFFFFF" class="small">';
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='BCH Beta Light' size='+0'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rut&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='BCH Beta Light' size='+0'>Nombre</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='BCH Beta Light' size='+0'>Guia</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='BCH Beta Light' size='+0'>Fecha&nbsp;Despacho</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='BCH Beta Light' size='+0'>Voucher</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='BCH Beta Light' size='+0'>Factura</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='BCH Beta Light' size='+0'>Fecha&nbsp;Factura</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='BCH Beta Light' size='+0'>Fecha&nbsp;Recepcion</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='BCH Beta Light' size='+0'>Recepcion</font></th>";


//echo "<th bgcolor='#CCCCCC'colspan='7'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Estado&criterio=".$txt_criterio." &emp=".$emp."'>Modelos y Tallas</a></th>";

echo"<tr>";
/*while ($rw=mysql_fetch_array($qry))
{
//echo "<th th bgcolor='#CCCCCC'>".$rw['Modelo']."</th>";
}*/
echo"</tr>";


while ($row=mysql_fetch_array($res))
{
//$j++;
$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{

$sq8="SELECT * FROM negocio where ID = '".$row['IDNegocio']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))
{

?>



<?

echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")' onMouseOver='this.style.backgroundColor='#FF9900';this.style.cursor='hand';' onMouseOut='coloreamosout(".$i.",".$i.")'>";

echo "<td align='left' >".$row['Rut']."</td><td align='left'>".$row['ApellidoP']." ".$row['ApellidoM']." ".$row['Nombre']."</td><td align='left'>&nbsp;".$row['Guia']."</td><td align='left'>&nbsp;".cambiaNormal($row['FechaGuia'])."</td><td align='left'>&nbsp;".$row['Voucher']."</td><td align='left'>&nbsp;".$row['Factura']."</td><td align='left'>&nbsp;".cambiaNormal($row['FechaFact'])."</td><td align='left'>&nbsp;".cambiaNormal($row['DespachoF'])."</td><td align='left'>&nbsp;".$row['Recepcion']."</td></font>";


			}
}//while empresa
}//while sucursal

}//while funcionarios}

echo "</tr></table>";
echo "</div>";
?>
  <br>
  <div align="center">
    <table border="0" cellspacing="0" cellpadding="0" align="center">
    <tr><td align="center" valign="top">
<?
    if($pagina>1)
    {
       echo "<a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".($pagina-1)."&orden=".$orden."&criterio=".$txt_criterio." &emp=".$emp."'>";
       echo "<font face='verdana' size='-2'>anterior</font>";
       echo "</a> ";
    }
    for($i=$inicio;$i<=$final;$i++)
    {
       if($i==$pagina)
       {
          echo "<font face='verdana' size='-2'><b>".$i."</b> </font>";
       }else{
          echo "<a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".$i."&orden=".$orden."&criterio=".$txt_criterio." &emp=".$emp."'>";
          echo "<font face='verdana' size='-2'>".$i."</font></a> ";
       }
    }
    if($pagina<$numPags)
   {
       echo " <a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".($pagina+1)."&orden=".$orden."&criterio=".$txt_criterio." &emp=".$emp."'>";
       echo "<font face='verdana' size='-2'>siguiente</font></a>";
   }
//////////fin de la paginacion
?>
    </td></tr>
    </table>
	</div>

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