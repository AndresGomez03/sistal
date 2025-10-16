<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4)
{
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="css/menuBC.css" type="text/css" />
<title>SISTAL</title>
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rut8").mask("99999999-*");
	
})
</script>
<script type="text/javascript">
function showUser(str)
{
if (str=="")
  {
  document.getElementById("txtHint").innerHTML="";
  return;
  }
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }

else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }

xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("txtHint").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","guiaManua.php?q="+str,true);
xmlhttp.send();
}
</script>

<script type="text/javascript">
function seleccionar_todo(){
   for (i=0;i<document.nombreform.elements.length;i++)
      if(document.nombreform.elements[i].type == "checkbox")
         document.nombreform.elements[i].checked=1
} 


function deseleccionar_todo(){
   for (i=0;i<document.nombreform.elements.length;i++)
      if(document.nombreform.elements[i].type == "checkbox")
         document.nombreform.elements[i].checked=0
} 
</script>

<script>
    $(document).ready(function(){
        $('#mySelect').change(function(){
            myform.submit();
        });
    });
</script>

<script>
    $(document).ready(function(){
        $('#mySelect').change(function(){
            myform2.submit();
        });
    });
</script>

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

//$qry=mysql_query("SELECT * FROM prenda where IDNegocio='1' order by ID ASC");
//$t=mysql_num_rows($qry);
//////************** consultas de tabla
$criterio = "where IDNegocio = '$emp'  and Estado != 'PENDIENTE' and Estado != 'RECHAZADO' and Estado != 'ACEPTADO' and Estado != 'NO_APLICA'";
$txt_criterio = "";
if ($_GET["criterio"]!="")
{

$txt_criterio = $_GET["criterio"];

$mystring = $txt_criterio;
	$findme   = ' ';
	$pos = strpos($mystring, $findme);

	if ($pos === false) 
	{

$criterio = " where IDNegocio = '$emp'  and Estado != 'PENDIENTE' and Estado != 'RECHAZADO'  and Estado != 'ACEPTADO' and Estado != 'NO_APLICA' and ( ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%' or Guia like '%" . $txt_criterio . "%' or Voucher like '%" . $txt_criterio . "%')" ;

} 
	else 
	{					
		$porcion = explode(" ", $txt_criterio);
		
		
					
		$criterio = " where IDNegocio = '$emp'  and Estado != 'PENDIENTE' and Estado != 'RECHAZADO'  and Estado != 'ACEPTADO' and Estado != 'NO_APLICA' and ( Nombre like '%" . $porcion[0] . "%' and ApellidoP like '%" . $porcion[1] . "%' and ApellidoM like '%".$porcion[2]."%')" ;
		
	}


 // $criterio = "where Estado != 'RECHAZADO' and  Estado != 'PENDIENTE'  and EstadoT = 'OK' and IDNegocio='".$emp."' ";
}

$sql="SELECT funcionarios.*, ADDDATE(Despacho, INTERVAL 30 DAY) as FechaEntrega FROM funcionarios ".$criterio;


$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros=mysql_num_rows($res);
if($numeroRegistros<=0)
{
    echo "<div align='center'>";
    echo "<font face='Calibri' size='-2'>No se encontraron resultados, busque nuevamente</font>";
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
<font face="Calibri" color="#003366"><div align="left"><h3>RESULTADO BUSQUEDA</h3></div></font>
</div>
<br>
<br><a href='pdFaTN.php?emp=<? echo $emp;?>'><span>Nomina Total de Funcionarios</span></a>
</p>
<form action="pdFaINDProv.php" method="get">

  <font face="Calibri" color="#003366">Seleccione Rut, Nombre o Apellido del funcionario a consultar:</font>
    <input type="text" name="criterio" size="22" maxlength="150">
      
      <? echo  "<input type='hidden' name='emp'  value='".$emp."'>" ?>
    
      <input type="submit" value="Buscar">
</form>
<br />

<?
/*
if(!isset($txt_criterio)){
echo "ISSET";
}
*/

if(!empty($_GET["criterio"]))    // si apreto el boton de busqueda
{


//echo "<a href='pdFaTNe.php?criterio=".$_GET["criterio"]."&emp=".$emp."' >";


echo '<table align="left" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" width="90%">';
echo "<tr><td>";
echo '<table align="center" border="1" cellpadding="0" cellspacing="0" width="100%"><tr bgcolor="#FFFFFF" class="small">';
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Rut</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Nombres</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Segmento</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Fecha&nbsp;Tallaje</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Corte</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Fecha&nbsp;Corte</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Observacion</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Estado</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Guia</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Despacho&nbsp;&nbsp;</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Probable&nbsp;&nbsp;&nbsp; Entrega</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Fecha&nbsp;&nbsp; Recepcion</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Recepcion</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Voucher</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Temporada Anterior</font></th>";

echo"<tr>";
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
			  <tr bgcolor="#FFFFFF" class='tabla' id='t".$i."' ;"onMouseOver="this.style.backgroundColor='#FFFFFF';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#FFFFFF'"o"];>
			     		
			<td onClick="popupCenter('tallas.php?rt=<?php echo $row['Rut']; ?>');"><font size="2" face="Calibri" color="#003366"><? echo $row["Rut"]; 	?></font></td>
			<td onClick="popupCenter('tallas.php?rt=<?php echo $row['Rut']; ?>');"><font size="2" face="Calibri" color="#003366"><? echo $row["ApellidoP"]; ?></font> <font size="2" face="Calibri" color="#003366"><? echo $row["ApellidoM"]; ?></font> <font size="2" face="Calibri" color="#003366"><? echo $row["Nombre"]; ?></font></td>
			<td><font size="2" face="Calibri" color="#003366"><? echo $row8["Nombre"]; ?></font></td>
			<td align='left'><table><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['FechaTalla']; ?></font><hr></td></tr><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['FechaCambio']; ?></font></td></tr></table></td>
			<td><font size="2" face="Calibri" color="#003366"><? echo $row['DespachoN']; ?></font></td>
			<td><font size="2" face="Calibri" color="#003366"><? echo $row['Despacho']; ?></font></td>
				<td><font size="2" face="Calibri" color="#003366"><? echo $row['observacion']; ?></font></td>
			<td align='left'><table><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['Estado']; ?></font><hr></td></tr><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['PVenta']; ?></font></td></tr></table></td>
			<td align='left'><table><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['Guia']; ?></font><hr></td></tr><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['GuiaC']; ?></font></td></tr></table></td>
			<td align='left'><table><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['FechaGuia']; ?></font><hr></td></tr><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['FEnvioCambio']; ?></font></td></tr></table></td>
			<td align='left'><table><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['FechaEntrega']; ?></font><hr></td></tr><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['fecha_posible']; ?></font></td></tr></table></td>
			<td align='left'><table><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['DespachoF']; ?></font><hr></td></tr><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['DespachoFF']; ?></font></td></tr></table></td>
			<td align='left'><table><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['Recepcion']; ?></font><hr></td></tr><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['RecepcionC']; ?></font></td></tr></table></td>
			<td align='left'><table><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['Voucher']; ?></font><hr></td></tr><tr><td><font size="2" face="Calibri" color="#003366"><? echo $row['VoucherC']; ?></font></td></tr></table></td>
			<td onClick="popupCenter('tallasC.php?rt=<?php echo $row['Rut']; ?>');"><font size="2" face="Calibri" color="#003366">..O..</font></td>
			
						
<?
}//while negocio
}//while sucursal
}//while funcionarios


echo "</tr></table>";
echo "</div>";

?>
  <br>
  <div align="center">
    <table border="0" cellspacing="0" cellpadding="0" align="center">
    <tr><td align="center" valign="top">
<?
//////////paginacion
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

<?




}// fin si se apreto el boton de busqueda


}//si registros es mayor a 0


?>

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