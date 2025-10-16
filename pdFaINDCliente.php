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
$criterio = "where IDNegocio!='' ";
$txt_criterio = "";
if ($_GET["criterio"]!="")
{

$txt_criterio = $_GET["criterio"];

$mystring = $txt_criterio;
	$findme   = ' ';
	$pos = strpos($mystring, $findme);

	if ($pos === false) 
	{
		$criterio = " where  (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%' or Guia like '%" . $txt_criterio . "%' or Voucher like '%" . $txt_criterio . "%' )" ;
	} 
	else 
	{					
		$porcion = explode(" ", $txt_criterio);
					
		$criterio = " where ( Nombre like '%" . $porcion[0] . "%' and ApellidoP like '%" . $porcion[1] . "%' and ApellidoM like '%".$porcion[2]."%')" ;
		
	}

}
$sql="SELECT funcionarios.*, ADDDATE(Despacho, INTERVAL 30 DAY) as FechaEntrega FROM funcionarios ".$criterio;


$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros=mysql_num_rows($res);
if($numeroRegistros<=0)
{
    echo "<div align='left'>";
    echo "<font face='BCH Beta Light' size='+1'>No se encontraron resultados, busque nuevamente</font>";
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
<font face="BCH Beta Light" color="#003366"><div align="left"><h3>RESULTADO BUSQUEDA</h3></div></font>

</div>
<br />



<form action="pdFaINDCliente.php" method="get">

  <font face="BCH Beta Light" color="#003366">Seleccione Rut, Nombre o Apellido del funcionario a consultar:</font>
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
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rut&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Nombres</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Segmento</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Fecha&nbsp;Tallaje</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Corte</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Fecha&nbsp;Corte</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Estado</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Guia</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Despacho&nbsp;&nbsp;&nbsp;&nbsp;</font></th>";
//echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Probable&nbsp;&nbsp;&nbsp; Entrega</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Fecha&nbsp;Recepcion</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Recepcion</font></th>";
//echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Voucher</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Temporada Anterior</font></th>";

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
		
		
			
			  			
			$fecha_posible = $row['FRecepCambioP'];						
			if($fecha_posible != '0000-00-00')
			{				
				$fecha_posible =  date ("d-m-Y", strtotime ($row['FRecepCambioP']."+10 days"));
			}else
			{
				$fecha_posible = "";
			}
			
			
						
			$FechaTalla = $row['FechaTalla'];
			if($FechaTalla != '0000-00-00')
			{				
				$FechaTalla =  date("d-m-Y", strtotime($row['FechaTalla']));
			}else
			{
				$FechaTalla = "";
			}
			
			$FechaGuia = $row['FechaGuia'];
			if($FechaGuia != '0000-00-00')
			{				
				$FechaGuia =  date("d-m-Y", strtotime($row['FechaGuia']));
			}else
			{
				$FechaGuia = "";
			}
			
			$FechaEntrega = $row['FechaEntrega'];
			if($FechaEntrega != '0000-00-00')
			{				
				$FechaEntrega =  date("d-m-Y", strtotime($row['FechaEntrega']));
			}else
			{
				$FechaEntrega = "";
			}
			
					
			$FEnvioCambio = "";
			$FEnvioCambio = $row['FEnvioCambio'];
			//echo "FEnvioCambio =".$FEnvioCambio."<br>";
			if($FEnvioCambio != '0000-00-00'  or !empty($FEnvioCambio) or $FEnvioCambio != '1970-01-01' )
			{					
				$FEnvioCambio =  date("d-m-Y", strtotime($FEnvioCambio));
				//echo "FEnvioCambio2 =".$FEnvioCambio."<br>";
				
				if( $FEnvioCambio == '30-11--0001' or $FEnvioCambio == '30-11--0001' )
				{
					$FEnvioCambio = "";
				}				
				
			}else
			{
				//echo "FEnvioCambio empty".$FEnvioCambio."<br>";			
				$FEnvioCambio = "";
			}
			
			
			$FechaCambio = "";
			$FechaCambio = $row['FechaCambio'];
			//echo "FEnvioCambio =".$FEnvioCambio."<br>";
			if($FechaCambio != '0000-00-00'  or !empty($FechaCambio) or $FechaCambio != '1970-01-01' )
			{					
				$FechaCambio =  date("d-m-Y", strtotime($FechaCambio));
				//echo "FEnvioCambio2 =".$FEnvioCambio."<br>";
				
				if( $FechaCambio == '30-11--0001' or $FechaCambio == '30-11--0001' )
				{
					$FechaCambio = "";
				}				
				
			}else
			{
				//echo "FEnvioCambio empty".$FEnvioCambio."<br>";			
				$FechaCambio = "";
			}
			
			
			$Despacho = "";
			$Despacho = $row['Despacho'];
			//echo "Despacho =".$Despacho."<br>";
			if($Despacho != '0000-00-00'  or !empty($Despacho) or $Despacho != '1970-01-01' )
			{					
				$Despacho =  date("d-m-Y", strtotime($Despacho));
				//echo "Despacho =".$Despacho."<br>";
				
				if( $Despacho == '30-11--0001' or $Despacho == '30-11--0001' )
				{
					$Despacho = "";
				}				
				
			}else
			{
				//echo "FEnvioCambio empty".$FEnvioCambio."<br>";			
				$FEnvioCambio = "";
			}
			
			$DespachoF = "";
			$DespachoF = $row['DespachoF'];
			//echo "DespachoF =".$DespachoF."<br>";
			if($DespachoF != '0000-00-00'  or !empty($DespachoF) or $DespachoF != '1970-01-01' )
			{					
				$DespachoF =  date("d-m-Y", strtotime($DespachoF));
				
				if( $DespachoF == '1970-01-01' or $DespachoF == '01-01-1970' )
				{
					$DespachoF = "";
				}				
				
			}else
			{
				//echo "DespachoFF empty".$DespachoFF."<br>";			
				$DespachoF = "";
			}
			
			$DespachoFF = "";
			$DespachoFF = $row['DespachoFF'];
			//echo "DespachoFF =".$DespachoFF."<br>";
			if($DespachoFF != '0000-00-00'  or !empty($DespachoFF) or $DespachoFF != '1970-01-01' )
			{					
				$DespachoFF =  date("d-m-Y", strtotime($DespachoFF));
				
				if( $DespachoFF == '1970-01-01' or $DespachoFF == '01-01-1970' )
				{
					$DespachoFF = "";
				}				
				
			}else
			{
				//echo "DespachoFF empty".$DespachoFF."<br>";			
				$DespachoFF = "";
			}
			
			
			/*			
			
			$row['FechaTalla']  = date("d-m-Y", strtotime($row['FechaTalla']));
			$row['FechaGuia'] = date("d-m-Y", strtotime($row['FechaGuia']));
			$row['FechaEntrega'] = date("d-m-Y", strtotime($row['FechaEntrega']));
			$fecha_posible = date("d-m-Y", strtotime($fecha_posible));			
				
			if(!empty($row['DespachoFF']) or $row['DespachoFF'] != "0000-00-00" or  $row['DespachoFF'] != "01-01-1970" )
			{
				$row['DespachoFF'] = date("d-m-Y", strtotime($row['DespachoFF']));
			}else
			{
				$row['DespachoFF'] = "";
			}
			
			if(!empty($row['DespachoF']) or $row['DespachoF'] != "0000-00-00" or $row['DespachoFF'] != "01-01-1970" )
			{
				$row['DespachoF'] = date("d-m-Y", strtotime($row['DespachoF']));
			}else
			{
				$row['DespachoF'] = "";
				
				onclick="popupCenter('tallasC.php?rt=<?php echo $row['Rut']; ?>' );"
			}
			*/
			
			//echo   $DespachoF." / ". $DespachoFF."<br>";
			
				?>
			  <tr bgcolor="#FFFFFF" class='tabla' id='t".$i."' ;"onMouseOver="this.style.backgroundColor='#FFFFFF';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#FFFFFF'"o"];>
			     		
			<td onClick="popupCenter('tallas.php?rt=<?php echo $row['Rut']; ?>' );"><font size="2" face="BCH Beta Light" color="#003366"><? echo $row["Rut"]; 	?></font></td>
			<td onClick="popupCenter('tallas.php?rt=<?php echo $row['Rut']; ?>');"><font size="2" face="BCH Beta Light" color="#003366"><? echo $row["ApellidoP"]; ?></font> <font size="2" face="BCH Beta Light" color="#003366"><? echo $row["ApellidoM"]; ?></font> <font size="2" face="BCH Beta Light" color="#003366"><? echo $row["Nombre"]; ?></font></td>
			<td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row8["Nombre"]; ?></font></td>
			<td align='center'><table align="center"><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['FechaTalla']; ?></font><hr></td></tr><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['FechaCambio']; ?></font></td></tr></table></td>
			<td align="center"><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['DespachoN']; ?></font></td>
			<td align='center'><table><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['Despacho']; ?></font><hr></td></tr><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['DespachoFF']; ?></font></td></tr></table></td>
			<td align='center'><table><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['Estado']; ?></font><hr></td></tr><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['PVenta']; ?></font></td></tr></table></td>
			<td align='center'><table><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['Guia']; ?></font><hr></td></tr><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['GuiaC']; ?></font></td></tr></table></td>
			<td align='center'><table><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['FechaGuia']; ?></font><hr></td></tr><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['FEnvioCambio']; ?></font></td></tr></table></td>
		<?php /*?>	<td align='center'><table align="center"><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['FechaEntrega']; ?></font><hr></td></tr><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['fecha_posible']; ?></font></td></tr></table></td><?php */?>
			<td align='center'><table align="center"><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['DespachoF']; ?></font><hr></td></tr><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['FechaRecepC']; ?></font></td></tr></table></td>
			<td align='center'><table><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['Recepcion']; ?></font><hr></td></tr><tr><td><font size="2" face="BCH Beta Light" color="#003366"><? echo $row['RecepcionC']; ?></font></td></tr></table></td>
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