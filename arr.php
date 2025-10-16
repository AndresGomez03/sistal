<?php 
session_start();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta http-equiv="Content-Type" content="text/html; charset=windows-1252">

<?
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
 if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1 or $_SESSION["k_rol"]==4)
  {   
?>

<? 
include 'conexion.php';
include 'cabecera2.php';


?>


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

<script>
function popupCenter(pageURL, title, w, h) {

    //var left = (screen.width / 2)  - (w / 2);
    //var top  = (screen.height / 2) - (h / 2);
    var targetWin = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=600, height=400');
}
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
xmlhttp.open("GET","arr1a.php?q="+str,true);
xmlhttp.send();
}
</script>


</head>
<body class="body">



<?
//parametroe que se reciben del menu (la opcion de negocio como vigilatesm, mujeres , etc)

//include 'conexion.php';

$idNegocio = $_GET['emp'];
$emp = $_GET['emp']; 
$fechahoy=strftime( "%Y-%m-%d", time() );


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
         <li><a href='arr.php'><span>Recepcion de Cambios</span></a></li>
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
<td width="756" valign="top">

<div align="left">

<br />
 <a href='arrTA.php'><span>Cambios temporada anterior</span></a>
 </div>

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


//include 'cabeceraf.php'; 
echo "<br>";



if($_GET['ac']=="1")///acepta
{
	//echo "Entro a add";
	/*
	$sqlAdd="Select * From funcionarios where Estado = 'ENTREGADO' and IDNegocio = '$emp'  and PVenta !='CAMBIO' and PVenta != 'RECHAZO' and Rut in (select RutFun from arreglo) order by Rut asc";
	$resultAdd=mysql_query($sqlAdd);
	while ($rowAdd=mysql_fetch_array($resultAdd))
	{
		if(!empty($_POST['ad'.$rowAdd["Rut"]]))
		{
			//echo "Actualiza";
			$IdAdd = $rowAdd["ID"];
			$RutAdd = $rowAdd["Rut"];
		}
	}
*/
$RutAdd = $_POST['q1'];

	
	//actualizar funcionarios
	
	$sqlUF = "Update funcionarios set  PVenta = 'CAMBIO EN PROCESO', FRecepCambioP = '".$fechahoy."'  Where Rut= '".$RutAdd ."' " ;
	//echo $sqlUF;
	mysql_query($sqlUF);
	
	$sqlArrUpdate = "Update arreglo set FechaRecepcion = '".$fechahoy."' , RecepcionP ='SI' where RutFun =  '".$RutAdd ."' " ;
	mysql_query($sqlArrUpdate);	
		//echo $sqlArrUpdate;
		
		

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= 'From: <uniformes@bancochile.cl>' . "\r\n";

$message = "Ha sido aceptada su solicitud de cambio de productos " ;

mail($mail,$asunto,$message,$headers);	
		
		
		
}
else if($_GET['ac']=="2")/////rechaza
{
/*
	$sqlAdd="Select * From funcionarios where Estado = 'ENTREGADO' and IDNegocio = '$emp' and  PVenta not in ('CAMBIO','RECHAZO') and Rut in (select RutFun from arreglo)";
	$resultAdd=mysql_query($sqlAdd);
	while ($rowAdd=mysql_fetch_array($resultAdd))
	{
		if(!empty($_POST['de'.$rowAdd["Rut"]]))
		{
			//echo "Actualiza";
			$IdAdd = $rowAdd["ID"];
			$RutAdd = $rowAdd["Rut"];
		}
	}
*/	
$RutAdd = $_POST['q2'];

	$sqlUF = "Update funcionarios set  PVenta = 'ENTREGA PRESENCIAL', FRecepCambioP = '".$fechahoy."', GuiaC = '1', FEnvioCambio = '".$fechahoy."', VoucherC = 'PRESENCIAL', RecepcionC = 'PRESENCIAL', FechaRecepC = '".$fechahoy."'  Where Rut= '".$RutAdd ."' " ;
//echo $sqlUF;
	mysql_query($sqlUF);
	
	$sqlArrUpdate = "Update arreglo set FechaRecepcion = '".$fechahoy."' , FechaEntrega = '".$fechahoy."' , RecepcionP ='SI', EntregaP = 'SI' , FechaCorte = '".$fechahoy."' , Tipo ='ENTREGA PRESENCIAL' where RutFun =  '".$RutAdd ."' " ;
	mysql_query($sqlArrUpdate);	
		//echo $sqlArrUpdate;
	
	
	$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= 'From: <uniformes@bancochile.cl>' . "\r\n";

$message = "Ha sido entregado presencialmente su cambio de productos" ;

mail($mail,$asunto,$message,$headers);	
	
}else{
	//echo "Entro a nada";
}


//$sql4="Select * From funcionarios where Estado = 'ENTREGADO' and IDNegocio = '$emp' order by Rut asc";
//$result4=mysql_query($sql4);
?>

<!--
<form>
<b>Seleccione Funcionaria por Rut</b>
<select name="users" onChange="showUser(this.value)">
<option value="">Seleccionar:</option>
<?
/*
while ($row4=mysql_fetch_array($result4))
{ 
  echo '<option value="'.$row4["Rut"].'">'.$row4["Rut"];   
}
*/
?>
</select><br>
<br>
</form>
-->

<form action="arr.php" method="get">
<font face="Calibri" size="+1" color="#003366">Buscar Rut:</font>
<input type="text" name="criterio" size="22" maxlength="150">
<input type="submit" value="Buscar">
</form>


<br />

<!--
<?
//$sql7="Select * From funcionarios where Estado = 'ENTREGADO' and IDNegocio = '".$emp."' order by Rut asc";
//$result7=mysql_query($sql7);
?>
<form>
<b>Seleccione Funcionaria por Nombre</b>
<select name="users" onChange="showUser(this.value)">
<option value="">Seleccionar:</option>
<?
/*
while ($row7=mysql_fetch_array($result7))
{ 
  echo '<option value="'.$row7["Rut"].'">'.$row7["ApellidoP"]; 
}
*/
?>
</select>
</form>
-->


<br />
<div id="txtHint">
<?
//$criterio = " where Estado = 'ENTREGADO' and IDNegocio = '$emp' and PVenta = 'CAMBIO'";
$criterio = " where (Estado = 'RECIBIDO' or Estado = 'ENTREGADO') and IDNegocio = '$emp' and  (PVenta = 'CAMBIO EN PROVEEDOR' or PVenta = 'CAMBIO PRESENCIAL') and Rut in (select RutFun from arreglo)";
$txt_criterio = ""; 
if ($_GET["criterio"]!=""){
   $txt_criterio = $_GET["criterio"];
   
   $mystring = $txt_criterio;
	$findme   = ' ';
	$pos = strpos($mystring, $findme);

	if ($pos === false) 
	{
   
   $criterio = "   where (Estado = 'RECIBIDO' or Estado = 'ENTREGADO') and IDNegocio = '$emp' and  PVenta = 'CAMBIO EN PROVEEDOR' and Rut in (select RutFun from arreglo) and (Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Rut like '%" . $txt_criterio . "%'or Telefono like '%" . $txt_criterio . "%' or Email like '%" . $txt_criterio . "%')" ;
   
   } 
	else 
	{					
		$porcion = explode(" ", $txt_criterio);
					
		$criterio = " where Estado = 'RECIBIDO' and IDNegocio = '$emp' and  PVenta = 'CAMBIO EN PROVEEDOR' and Rut in (select RutFun from arreglo) and ( Nombre like '%" . $porcion[0] . "%' and ApellidoP like '%" . $porcion[1] . "%' and ApellidoM like '%".$porcion[2]."%')" ;
		
	}
   
   
}

$sql="SELECT * FROM funcionarios ".$criterio;
//echo $sql;
$res=mysql_query($sql);
$numeroRegistros=mysql_num_rows($res);
//echo $numeroRegistros;

if($numeroRegistros<=0)
{
   echo "<div align='left'>";
    echo "<font face='calibri' color='#003366' size='+1'>No se encontraron resultados, busque nuevamente</font>";
    echo "</div>";
}else{

    if(!isset($orden))
    {
       $orden="ApellidoP";
    }

    $tamPag=5000;
  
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
    }else{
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

$sql="SELECT * FROM funcionarios ".$criterio." ORDER BY ".$orden." ASC LIMIT ".$limitInf.",".$tamPag;
//echo $sql;
$res=mysql_query($sql);

echo "<div align='left'>";
echo "<font face='Calibri' color = '#003366' size='+1'> Encontrados ".$numeroRegistros." resultados<br>";


if(isset($txt_criterio)){

}
echo '<table align="left" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" width="90%">';
echo "<tr><td>";
echo '<table align="left" border="1" cellpadding="0" cellspacing="0" width="100%"><tr bgcolor="#FFFFFF" class="small">';
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Rut</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Nombre</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Email</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>DireccionLaboral</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Comuna</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Region</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Tipo Cambio</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Acci&oacute;n</font></th>";

while($registro=mysql_fetch_array($res))
{ //$edd=$registro["FechaNacimiento"];

//echo "<br />presucursal";
$sq9="SELECT * FROM sucursal where Codigo = '".$registro['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{
//echo "<br />prenegocio";
$sq8="SELECT * FROM negocio where ID = '".$registro['IDNegocio']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))
{
?>
   <!-- tabla de resultados -->
    <tr bgcolor="#FFFFFF" onMouseOver="this.style.backgroundColor='#FFFFFF';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#FFFFFF'"o"];" >
		<td onClick="popupCenter('arr1c.php?rt=<?php echo $registro['Rut']; ?>');"><font size="2" face="Calibri" color="#003366"><? echo $registro["Rut"]; 	?></font></td>
	    <td><font size="2" face="Calibri" color="#003366"><? 
	echo $registro["ApellidoP"]; 	?></font> <font size="2" face="Calibri" color="#003366"><? 
	echo $registro["ApellidoM"]; 	?></font> <font size="2" face="Calibri" color="#003366"><? 
    echo $registro["Nombre"]; 	?></font></td>
		<td><font size="2" face="Calibri" color="#003366"><? 
    echo $registro["Email"]; 	?></font></td>
        <td><font size="2" face="Calibri" color="#003366"><? 
	echo $row9["Direccion"]; ?></font></td>
		<td><font size="2" face="Calibri" color="#003366"><? 
	echo $row9["Comuna"]; ?></font></td>
		<td><font size="2" face="Calibri" color="#003366"><? 
	echo $row9["Region"]; ?></font></td>
		<td><font size="2" face="Calibri" color="#003366"><? 
	echo $registro["PVenta"]; ?></font></td>
	<td>	
	    <form action="arr1a.php?emp=<? echo $emp; ?>&ac=2" method="post">
	        <input name="ad<? echo $registro["Rut"]; ?>" type="hidden" value="<? echo $registro["Rut"]; ?>"/>
		<input type="submit" name="submit" value="Aceptar" />
            </form>	
	</td>
	
	</tr>
	
   <!-- fin tabla resultados -->
<?
}//fin while
}
}
echo "</table>";
}//fin if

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
?>
    </td></tr>
    </table>
<br />



<!-- <b>Seleccione Empresa a la que pertenece</b> -->
<?php 
echo "<br><br><br>";

?>

</div>
<!--
</form>
-->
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