<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4)
{

//$_SESSION["newsession"]="antes de post<br>";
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
xmlhttp.open("GET","ingTF.php?q="+str,true);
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
include 'cambia_fecha.php';
include 'cabecera2.php';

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
<td width="1053" valign="top">

<div align="left">



  
  <h3><font color="#003366" face="Calibri">INGRESO FACTURACI&Oacute;N UNIFORMES TEMPORADAS ANTERIORES</font></h3>


<?

if(!empty($_POST["comu"]))
{
	$comuna = $_POST["comu"];
}
else if(!empty($_GET["comu"]))
{
	$comuna = $_GET["comu"];
}


if (!empty($_POST["despachoN"]))
{
	$despachoN = $_POST["despachoN"];		
	$despachoSql = " and DespachoN = ".$despachoN." ";
}
else if(!empty($_GET["despachoN"]))
{
	$despachoN = $_GET["despachoN"];	
	$despachoSql = " and DespachoN = ".$despachoN." ";
	
}
	
$emp =  $_SESSION["k_idnegocio"];


$sexo =  $_POST["sexo"];
$sucu =  $_POST["sucu"];

$fechahoy=strftime( "%Y-%m-%d", time() );


$sql4="Select * From negocio where ID='".$emp."'";
$result4=mysql_query($sql4);
//echo $sql4;
while ($row4=mysql_fetch_array($result4))
  { 
	echo '<h3><font face="Calibri" color="#003366">'.$row4["Nombre"].'</font></h3>';
	$segmento = $row4["Nombre"];
  }
 
?>
<br />
 <a href='ingTF.php'><span>Facturas temporada actual</span></a>
</div>
</div>

<center>

<div align="left">

<form action="ingTFTA.php?emp=<? echo $emp; ?>&sexo=<? echo $sexo; ?>&comu=<? echo $comuna;?>&despachoN=<? echo $despachoN; ?>" method="post">
	
	<table>
	<tr>
	
	
	<?	
	$sqlD="SELECT distinct DespachoN FROM documento where IDNegocio='".$emp."'  and DespachoN != '' AND DespachoN != '0' AND (Guia != '' or Guia != '0') AND (TipoPrenda = 'RECIBIDO' or TipoPrenda = 'ENTREGADO') AND Factura = '0' and Ciclo != 'CERRADO' and Temporada ='3' order by DespachoN asc";		
	$resD=mysql_query($sqlD) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
	
	echo "<td><font face='Calibri' size='+1' color='#003366'>Seleccionar Corte:</font></td>";
	
	
	echo '<td><select name="despachoN"  onchange="this.form.submit()">';
	echo "<option value=''>Seleccionar</option>";
	while($rowD = mysql_fetch_array($resD))
	{
		//echo "<option value = '".$rowD['DespachoN']."' >".$rowD['DespachoN']."</option>";	  	
	  	
	  if($despachoN==$rowD['DespachoN']){		
		echo "<option  selected='true'  value = '".$rowD['DespachoN']."' >".$rowD['DespachoN']."</option>";	  			
	  }else
	  {
		echo "<option value = '".$rowD['DespachoN']."' >".$rowD['DespachoN']."</option>";	  	
	  }
	}	 
	echo "</select></td>";  
	?>
	</form>

<br />
</tr>


<form action="ingTFTA.php?emp=<? echo $emp; ?>&users=<? echo $segmento;?>&comu=<? echo $comuna;?>&despachoN=<? echo $despachoN;?>" name="frmC" id="frmC" method="post">
<?
$sqlc="SELECT distinct Comuna  FROM sucursal  ORDER BY Comuna";
$resultc = mysql_query($sqlc);
?>

<!--<div align='left'>-->


<tr><td>
<font face='Calibri' size='+1' color='#003366'>Comuna / Ciudad:</font>
</td>
	<?	
	echo '<td><select name="comu" onchange="this.form.submit()">';
	echo "<option value=''>Seleccionar</option>";
	while($rowc = mysql_fetch_array($resultc))
	{		  
	  if($comuna==$rowc['Comuna']){
		echo "<option selected='true' value = '".$rowc['Comuna']."' >". $rowc['Comuna']."" ;	  
	  }else
	  {
		echo "<option value = '".$rowc['Comuna']."' >". $rowc['Comuna']."";	  
	  }
	}	 
	echo "</select></td>";  
	?>
</form>

</tr>

<tr>

<form action="ingTFTA.php?emp=<? echo $emp; ?>&sexo=<? echo $sexo; ?>&comu=<? echo $comuna;?>&despachoN=<? echo $despachoN;?>" method="post">

  <div align="left">
  
  <?

$sql="SELECT * FROM sucursal where Comuna = '".$comuna."' ORDER BY Comuna , Direccion, Region";
$result = mysql_query($sql);

echo "<td><font face='Calibri' size='+1' color='#003366'>Direccion Despacho:</font></td>";
//echo '<select name="sucu" onchange="this.form.submit()">';
echo '<td><select name="sucu" >';
	
echo "<option value=''><font face='Calibri' size='+1' color='#003366'>Seleccionar</font></option>";
while($row = mysql_fetch_array($result))
{
	if($sucu==$row['Codigo'] )
	{
		  echo "<option selected='true' value = '".$row['Codigo']."' >" .$row['Direccion']." , ".$row['Region'] ;  
	}else
	{
		  echo "<option value = '".$row['Codigo']."' >" .$row['Direccion']." , ".$row['Region'] ;	
	}  
}
echo "</select></td>";  
?>
<tr>
<td colspan="2" align="center">
<input type="submit"  name="submit" value="Buscar">
</td>
</tr>

</table>

	  
</select>
    
	<?
	if(!empty($_GET["criterio"]))
	{
		$sexo =  $_GET["criterioSex"];
		$sucu =  $_GET["criterioSucu"];
	}else{
		$sexo =  $_POST["sexo"];
		$sucu =  $_POST["sucu"];
	}
	
	$criterio = "where IDNegocio='".$emp."'  and DespachoN != '' AND DespachoN != '0' AND (Guia != ''or Guia != '0') AND (TipoPrenda = 'RECIBIDO' or TipoPrenda = 'ENTREGADO') AND Factura = '0' and Ciclo != 'CERRADO' and Temporada ='3' order by Rut ASC ";
	
	
	$txt_criterio = "";
	if ($_GET["criterio"]!="")
	{
		$txt_criterio = $_GET["criterio"];
		
		$mystring = $txt_criterio;
	$findme   = ' ';
	$pos = strpos($mystring, $findme);

	if ($pos === false) 
	{
		
		
		$criterio = " where IDNegocio='".$emp."' ".$suc." and DespachoN != '' AND DespachoN != '0' AND (Guia != ''or Guia != '0') AND (TipoPrenda = 'RECIBIDO' or TipoPrenda = 'ENTREGADO') AND Factura = '0' and Ciclo != 'CERRADO' and Temporada ='3' and (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Email like '%" . $txt_criterio . "%' )" ;
		
		} 
	else 
	{					
		$porcion = explode(" ", $txt_criterio);
			
					
		$criterio = " where IDNegocio='".$emp."'  ".$suc." and DespachoN != '' AND DespachoN != '0' AND (Guia != ''or Guia != '0') AND (TipoPrenda = 'RECIBIDO' or TipoPrenda = 'ENTREGADO') AND Factura = '0' and Ciclo != 'CERRADO' and Temporada ='3' and ( Nombre like '%" . $porcion[0] . "%' and ApellidoP like '%" . $porcion[1] . "%' and ApellidoM like '%".$porcion[2]."%')" ;
		
	}
		
	
	}
	
		
	?>

	
  <!--<font face="Calibri" size="+1" color="#003366">Buscar:</font>-->
  <input type="hidden" name="emp" size="22" maxlength="150" value="<? echo $emp;?>">
  <!--<input type="submit"  name="submit" value="Buscar">-->
    
  </div>
</form>

</center>
<br />



<form action="ingTFTA.php?emp=<? echo $emp; ?>&users=<? echo $segmento;?>&comu=<? echo $comuna;?>&despachoN=<? echo $despachoN; ?>" method="get">
		<font face="Calibri" size="+1" color="#003366">Buscar Funcionario:</font>
		<input type="text" name="criterio" size="22" maxlength="150">
		<input type="hidden" name="criterioSex" value="<? echo $sex;?>" >
		<input type="hidden" name="criterioSucu" value="<? echo $sucu;?>" >
		<input type="hidden" name="criterioDespacho" value="<? echo $despachoN;?>" >
		<input type="submit" value="Buscar"><p>&nbsp;</p></form>

</div>		

<?
if(isset($_POST['submit']) or $_GET["criterio"]!="")
{


//echo "submit";


	if(!empty($_GET["despachoN"]))
	{
		$despachoN = $_GET["despachoN"];	
		$despachoSql = " and DespachoN = ".$despachoN." ";
		
	}else if (!empty($_POST["despachoN"]))
	{
		$despachoN = $_POST["despachoN"];		
		$despachoSql = " and DespachoN = ".$despachoN." ";
	}
	
	if(!empty($_GET["criterio"]))
	{
		$sexo =  $_GET["criterioSex"];
		$sucu =  $_GET["criterioSucu"];
	}else{
		$sexo =  $_POST["sexo"];
		$sucu =  $_POST["sucu"];
	}

	
	//echo "sucu= ".$sucu." .sex= ".$sexo." .neg=".$emp."<br />";

	//////************** consultas de tabla
	$qry=mysql_query("SELECT * FROM prenda where PrecioVtaCliente='".$emp."'  order by ID ASC");
	$t=mysql_num_rows($qry);

	$sex = "";


	if($sexo=="")
	{
		$sex = "";
	}else
	{
		$sex =  " and Sexo = '" . $sexo . "' ";
	}

	$suc = "";

	if($sucu=="")
	{
		$suc = "";
	}else
	{
		$suc =  " and IDSucursal = '" . $sucu . "' ";
	}

	$criterio = "where TipoPrenda NOT LIKE 'RECHAZADO' and TipoPrenda NOT LIKE 'PENDIENTE' and IDNegocio='".$emp."'  ".$suc." ".$despachoSql." AND (Guia != ''or Guia != '0') AND (TipoPrenda = 'RECIBIDO' or TipoPrenda = 'ENTREGADO') AND Factura = '' and Ciclo != 'CERRADO' and Temporada ='3' order by Rut ASC ";
	//$criterio = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='".$emp."'  and EstadoT='OK' ".$despachoSql."  AND (Guia = ''or Guia = '0')  order by ApellidoP ASC ";
	
	
	$txt_criterio = "";
	if ($_GET["criterio"]!="")
	{
		$txt_criterio = $_GET["criterio"];
		
		$mystring = $txt_criterio;
	$findme   = ' ';
	$pos = strpos($mystring, $findme);

	if ($pos === false) 
	{
		
		
		$criterio = " where TipoPrenda NOT LIKE 'RECHAZADO' and TipoPrenda NOT LIKE 'PENDIENTE' and IDNegocio='".$emp."'  ".$suc." and DespachoN != '' AND DespachoN != '0' AND (Guia != ''or Guia != '0') AND (TipoPrenda = 'RECIBIDO' or TipoPrenda = 'ENTREGADO') AND Factura = '' and Ciclo != 'CERRADO' and Temporada ='3' and (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Email like '%" . $txt_criterio . "%' )" ;
		
		} 
	else 
	{					
		$porcion = explode(" ", $txt_criterio);
			
					
		$criterio = " where TipoPrenda NOT LIKE 'RECHAZADO' and TipoPrenda NOT LIKE 'PENDIENTE' and IDNegocio='".$emp."'  ".$suc." and DespachoN != '' AND DespachoN != '0' AND (Guia != ''or Guia != '0') AND (TipoPrenda = 'RECIBIDO' or TipoPrenda = 'ENTREGADO') AND Factura = '' and Ciclo != 'CERRADO' and Temporada ='3' and ( Nombre like '%" . $porcion[0] . "%' and ApellidoP like '%" . $porcion[1] . "%' and ApellidoM like '%".$porcion[2]."%')" ;
		
	}
		
	
	}

	$sql="SELECT * FROM documento ".$criterio;	
	$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
	
	//echo "sql=".$sql."<br>";
	
	
	//$sqlD="SELECT disctint Guia FROM funcionarios ".$criterio;
	//$resD=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
	
	$numeroRegistros=mysql_num_rows($res);
	if($numeroRegistros<=0)
	{    
		echo "<div align='left'>";
		echo "<font face='calibri' color='#003366' size='+1'>No se encontraron resultados, busque nuevamente</font>";
		echo "</div>";
		
	}
	else
	{// si hay registros para la busqueda

		echo "<hr noshade>";

		if(!isset($orden))
		{
		   $orden="ID";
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
		$sql="SELECT * FROM documento ".$criterio." LIMIT ".$limitInf.",".$tamPag;
		//echo "sql2=".$sql;
		if(mysql_affected_rows())
		{ 

			if($fil=mysql_fetch_array(mysql_query($sql)))
			{		
				$ndes=$fil['DespachoN'];
				$fdes=$fil['Despacho'];
			}
			
			$numd= $ndes+1;
			//echo $fdes;
			$fdesa=cambiaNormal($fdes);	
		}
		else 
		{
			// echo $fdes;
			$fdesa=cambiaNormal($fdes);
			$ndes='0';
			$numd='1';
			echo "<b></b>";
		}

		?>
		<br />
		<div align="left">
		<table width="60%">
		<tr>
			
		<?
		echo '<form action="ingTFTAa.php?emp='.$emp.'" method="post" name="nombreform" id="nombreform" >';
		?>


		<td align="center" width="20%"><font face="Calibri" size="+1" color="#003366">Ingresar Numero Factura</font>
		  <input type="text" name="numDoc" value="">
		  
		  
		</td>
		<td align="center" width="20%">
		<? 
		echo '<input type="hidden" name="emp" value="'.$emp.'">';
		?></td>
		</tr>
		</table>
		<?

		?>
		<br />
		<left>
		<table>
		<td colspan="3">
		<input name="submit" type="submit" value="Enviar Seleccionados"/>
		</td>
		</tr>
		</table>
		</left>

	  </div>

		<table width="100%">
		<td>
		<a href="javascript:seleccionar_todo()"><font color="#003366" face='Calibri' size='+1'>Marcar</font></a> |
		<a href="javascript:deseleccionar_todo()"><font color="#003366" face='Calibri' size='+1'>Desmarcar</font></a>


		</td>
		</table>

<br />

		<?
		echo "<div align='left'>";
echo "<font face='Calibri' color='#003366' size='+1'>".$numeroRegistros." Uniformes Por Facturar<BR>";
		/*
		if(!empty($_GET["criterio"]))
		{			
			echo "entro a criterio";
		}
		*/
		/*
		if(isset($txt_criterio))
		{
			//echo "entro a criterio";
		}
		*/
		//echo "</div>";

		echo '<table align="left" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" width="90%">';
		echo "<tr><td>";
		echo '<table align="left" border="1" cellpadding="0" cellspacing="0" width="100%"><tr bgcolor="#FFFFFF" class="small">';
		echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Enviar</font></th>";
		echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Rut</font></th>";
		echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Nombre</font></th>";
		echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Base</font></th>";
		echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Corte</font></th>";
		echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Guia</font></th>";
		echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>DireccionLaboral</font></th>";
		echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Comuna</font></th>";
		echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Estado</font></th>";
		echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Temporada</font></th>";
		

		echo"<tr>";

		$qryP=mysql_query("SELECT * FROM prenda where PrecioVtaCliente='".$emp."' order by ID ASC");

		$model="";
		$idmodel="";
		$contM=0;

		while ($rw=mysql_fetch_array($qry))
		{
			//echo "<th th bgcolor='#CCCCCC'>".$rw['Modelo']."</th>";
			$contM=$contM+1;
			$model = $rw['Modelo'].";".$model ;
			$idmodel = $rw['ID'].";".$idmodel ; 
		}

		$pieces = explode(";", $model);
		$idpieces = explode(";", $idmodel);
		//echo $pieces[0]; // piece1
		//echo $pieces[1]; // piece2

		for($j=0 ; $j < $contM ; $j++)
		{
		//echo"<td>".$pieces[$j]."</td>";
		//echo "<th th bgcolor='#CCCCCC'>".$pieces[$j]."</th>";
		}
		echo"</tr>";
		while ($row=mysql_fetch_array($res))
		{

			$i++;
			
			$queryfun=mysql_query("select * from documento where Rut = '".$row['Rut']."' and Temporada ='3' ");
while ($rowfun=mysql_fetch_array($queryfun))
{
			
			$querytemp=mysql_query("select * from Temporada where ID = '".$row['Temporada']."' ");
while ($rowtemp=mysql_fetch_array($querytemp))
{
			
			$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
			$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
			while ($row9=mysql_fetch_array($res9))
			{
				echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")' onMouseOver='this.style.backgroundColor='#FFFFFF';this.style.cursor='hand';' onMouseOut='coloreamosout(".$i.",".$i.")'>";
				echo "<td align='center'><input name='mas".$row['Rut']."'  id='op".$i."' type='checkbox' onclick='colorea(".$i.",".$i.")' value='".$row['Rut']."'></td><td align='left'><font color='#003366'>".$row['Rut']."</font></td><td align='left'><font color='#003366'>".$rowfun['ApellidoP']." ".$rowfun['ApellidoM']." ".$rowfun['Nombre']."</font></td><td align='left'><font color='#003366'>&nbsp;".$rowfun['Sexo']."</font></td><td align='left'><font color='#003366'>".$row['DespachoN']."</font></td><td align='left'><font color='#003366'>&nbsp;".$row['Guia']."</font></td><td align='left'><font color='#003366'>&nbsp;".$row9['Direccion']."</font></td><td align='left'><font color='#003366'>&nbsp;".$row9['Comuna']."</font></td><td align='left'><font color='#003366'>".$row['TipoPrenda']."</font></td><td align='left'><font color='#003366'>".$rowtemp['Temporada']."</font></td>";	

						for($i=0 ; $i < $contM ; $i++)
						{								
							$sq="SELECT * FROM tallaje_hist where RutFun='".$row['Rut']."' and IDProducto = ".$idpieces[$i]." and TallaFinal IS NOT NULL order by IDProducto ASC ";
							$rs=mysql_query($sq) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
							set_time_limit(150); 
							
							if(mysql_affected_rows())
							{
								while ($row2=mysql_fetch_array($rs))
								{
									if($sexo=="")
									{
										//echo"<td>SI".$idpieces[$i]."</td>";
										$sql7="SELECT * FROM prenda where ID='".$row2['IDProducto']."'   order by ID ASC ";
									}else
									{
										$sql7="SELECT * FROM prenda where ID='".$row2['IDProducto']."'  and Genero = '" . $sexo . "'   order by ID ASC ";		
									}	
										
									$rs7=mysql_query($sql7) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );									
									while ($row7=mysql_fetch_array($rs7))
									{
										//	echo "Producto-".$row2['IDProducto']."-Talla-".$row2['TallaFinal']."---";
										if (empty($row2['TallaFinal']))
										{
										echo "<td></td>";
										}
										else{				
											//echo "<td><table><tr><td>(".$row2['Cantidad'].")</td><td>".$row2['TallaFinal']."</td><td>L".$row2['LargoManga']."</td></tr></table></td>";		
										   }
									}	//while prenda								
								}						
							}
							else{
							//echo"<td></td>";		
							}
						}
						}//fin for 

			}//while sucursal
}
		}//while funcionarios}
	}///fin si hay registros para la busqueda
	echo "</table>
		</td></tr></table>";

	?>
	</form>
	<br>
	<div align="center">
	<table border="0" cellspacing="0" cellpadding="0" align="center">
	<tr><td align="center" valign="top">
	</td></tr>
	</table>
	</div>
	<?
} // is submit
?>


</table>
	
</body>
</html>
<br />
<br />

<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>