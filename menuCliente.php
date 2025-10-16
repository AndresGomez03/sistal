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
  if($_SESSION["k_rol"]==1 )
  {   
?>



<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="css/menuBC.css" type="text/css" />

<style>#menu ul li.nivel1 {margin-bottom:-2px}</style>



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
            
            .adec
            {
             text-decoration:none;
             color: #336699;
            }
                      
</style>

</head>

<? 
include 'conexion.php';
include 'cabecera2.php';


?>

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
<li><a href='pdFaINDCliente.php'><span>Buscar Trabajador</span></a>
	<ul><li><a href='editFun.php'><span>Mantenedor Funcionarios</span></a></li></ul></li>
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
	
	<li><a href='#'><span>Nueva Temporada</span></a>
	<ul><li><a href='pdFaOk1dC.php'><span>1. Cierre Temporada</span></a></li>
	<li><a href='pdFaOk1dI.php'><span>2. Inicio Nueva Temporada</span></a></ul></li>
	
<li><a href='#'><span>Consultas</span></a>   	
      <ul> 
         <li><a href='pdFaPCCliente.php'><span>Uniformes en Confeccion</span></a>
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
         <li><a href='pdFaDECliente.php'><span>Uniformes Despachados</span></a>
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
	   <li><a href='#'><span>Exportar Excel</span></a>   	
     <ul>
         <li><a href='pdFaTNeCliente.php'><span>Total Funcionarios</span></a></li>
         <li><a href='pdC1_eCliente.php'><span>Tallas Funcionarios</span></a></li>
		  <li><a href='encuesta.php'><span>Encuesta Funcionarios</span></a></li>
		 </ul>
<li><a href='mPssClient.php'><span>Cambiar Contrase&ntilde;a</span></a></li>
 <li><a href='cerrar_sesion.php'><span>Cerrar sesion</span></a></li>
 
 <li></li> <li></li> <li></li>
<li><a href='#'><span>Temporadas</span></a>
	<ul><li><a href='#'><span>VERANO 2016</span></a>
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
$numeroRegistros3=mysql_num_rows($res3); //ACEPTADOS

$tipoC5 = "ENTREGADO";
$criterio5 = "where Estado like '%" . $tipoC5 . "%' and Guia != '0' and IDNegocio = " . $emp . "";
$sql5="SELECT * FROM funcionarios ".$criterio5;
$res5=mysql_query($sql5) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros5=mysql_num_rows($res5); //ENTREGADOS

//con cambio de empresa
$criterio4 = "where  EstadoE != IDSucursal and EstadoE != '' and Estado != 'RECHAZADO' and Estado != 'PENDIENTE' and  IDNegocio = " . $emp . "";
$sql4="SELECT * FROM funcionarios ".$criterio4;
$res4=mysql_query($sql4) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros4=mysql_num_rows($res4); //CAMBIO SUCURSAL

$criterio7 = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE'  and EstadoT='OK' and Despacho='' and IDNegocio=".$emp." ";
$sql7="SELECT * FROM funcionarios ".$criterio7;
$res7=mysql_query($sql7) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros7=mysql_num_rows($res7); //POR DESPACHAR

$criterio8 = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE'  and EstadoT='OK' and PVenta NOT LIKE '' and IDNegocio=".$emp." ";
$sql8="SELECT * FROM funcionarios ".$criterio8;
$res8=mysql_query($sql8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros8=mysql_num_rows($res8); //CAMBIOS

$criterio9 = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE'  and EstadoT='OK' and Recepcion != '0' and Factura != '0' and IDNegocio=".$emp." ";
$sql9="SELECT * FROM funcionarios ".$criterio9;
$res9=mysql_query($sql9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros9=mysql_num_rows($res9); //FACTURADOS

}
else
{

$sql0="SELECT * FROM funcionarios ";//total funcionarios 
$res0=mysql_query($sql0) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros0=mysql_num_rows($res0);


$sql0a="SELECT * FROM funcionarios where Estado != 'RECHAZADO' and Estado != 'PENDIENTE' ";//total funcionarios 
$res0a=mysql_query($sql0a) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros0a=mysql_num_rows($res0a);


$tipoC1 = "OK";
$criterio1 = "where EstadoT like '%" . $tipoC1 . "%' and Estado!='RECHAZADO' and Estado!='PENDIENTE' ";
$sql1="SELECT * FROM funcionarios ".$criterio1;
$res1=mysql_query($sql1) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros1=mysql_num_rows($res1); // con talla


$criterio1 = "where EstadoT = '' and Estado!='RECHAZADO' and Estado!='PENDIENTE'  ";  
$sqlST="SELECT * FROM funcionarios ".$criterio1;
$resST=mysql_query($sqlST) or die( "Error en la consulta: $sqlST, el error  es: " . mysql_error() );
$numeroRegistrosst=mysql_num_rows($resST); // sin talla


$tipoC = "PENDIENTE";
$criterio = "where Estado like '%" . $tipoC . "%' and EstadoT = 'OK'";
$sql="SELECT * FROM funcionarios ".$criterio;
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros=mysql_num_rows($res); // pendientes

$tipoC2 = "RECHAZADO";
$criterio2 = "where Estado like '%" . $tipoC2 . "%' ";
$sql2="SELECT * FROM funcionarios ".$criterio2;
$res2=mysql_query($sql2) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros2=mysql_num_rows($res2); // rechazados

$tipoC3 = "ACEPTADO";
$criterio3 = "where Estado like '%" . $tipoC3 . "%' ";
$sql3="SELECT * FROM funcionarios ".$criterio3;
$res3=mysql_query($sql3) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros3=mysql_num_rows($res3); //ACEPTADOS

$tipoC5 = "RECIBIDO";
$criterio5 = "where Estado like '%" . $tipoC5 . "%' and Guia != '0' ";
$sql5="SELECT * FROM funcionarios ".$criterio5;
$res5=mysql_query($sql5) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros5=mysql_num_rows($res5); //ENTREGADOS

//con cambio de empresa
$criterio4 = "where  EstadoE != IDSucursal and EstadoE != '' and Estado != 'RECHAZADO' and Estado != 'PENDIENTE' ";
$sql4="SELECT * FROM funcionarios ".$criterio4;
$res4=mysql_query($sql4) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros4=mysql_num_rows($res4); //CAMBIO SUCURSAL

$criterio7 = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE'  and EstadoT='OK' and Despacho='' ";
$sql7="SELECT * FROM funcionarios ".$criterio7;
$res7=mysql_query($sql7) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros7=mysql_num_rows($res7); //POR DESPACHAR

$criterio8 = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE'  and EstadoT='OK' and PVenta NOT LIKE '' ";
$sql8="SELECT * FROM funcionarios ".$criterio8;
$res8=mysql_query($sql8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros8=mysql_num_rows($res8); //CAMBIOS

$criterio9 = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE'  and EstadoT='OK' and Recepcion != '0' and Factura != '0' ";
$sql9="SELECT * FROM funcionarios ".$criterio9;
$res9=mysql_query($sql9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros9=mysql_num_rows($res9); //FACTURADOS

}
	echo "</p>";
	
	//echo "emp2= ".$emp."<br />";

?>
<form method="post" action="menuCliente.php?emp=<? echo  $emp; ?>" > 
<?

	if($_SESSION["k_idnegocio"]==0)
	{
 ?>
		<h2 align="center"><select name="emp" onchange="this.form.submit();">
          <option value=""><font color="#003366" face='Calibri'>Seleccione Segmento:</font></option>
        
        <?       
	      $sql4="Select ID , Nombre From negocio ";
		  $result4=mysql_query($sql4);

		  while ($row=mysql_fetch_array($result4))
		  {   
			  if($row["ID"] == $emp)
			  {		
			    echo '<option selected="True" value="'.$row["ID"].'">'.$row["Nombre"];   			
			  }else
			  {
			    echo '<option value="'.$row["ID"].'">'.$row["Nombre"];   
			  }		
		  }
		  echo "</select> </u></strong></h2>";	
		    
      }else
	  {
	  $emp = $_SESSION["k_idnegocio"];
	  }
 ?></form>


  <div align="center">
  <p>&nbsp;</p>
  <table width="68%" height="186" border="1" cellpadding="00" cellspacing="00" class="tabla3">

    <tr><th height="31" colspan="4" class="Estilo3" scope="row"><center><font color="#003366" face='Calibri' size='+2'>RESUMEN</font></center></th></tr>
	  
	  
	<tr >
      <th width="319" height="29" class="Estilo4" scope="row"><center><font color="#003366" face='Calibri' size='+1'>
	  <?  echo '<a href="regPClient.php?emp='.$emp.'"  class="adec">'  ?>
	  Nuevas Solicitudes</font></center></th>
      <td width="55" class="Estilo4"><div align="center" class="Estilo21"><p align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros ;?></font></strong></p></div></td>
	  
	  
      
	  
      <th width="309" height="29" class="Estilo4" scope="row"><center>
        <font color="#003366" face='Calibri' size='+1'>
      <?  echo '<a href="pdFaPCCliente.php?emp='.$emp.'" class="adec" >'  ?>
      Disponible para Cierre </font>
      </center></th>
      <td class="Estilo4"><div align="center" class="Estilo21">
        <p align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros7 ;?></font></strong></p>
      </div></td></tr>
    <tr  style="background-color:color:white;">
	
	
      <th width="319" height="35" class="Estilo4" scope="row"><center><font color="#003366" face='Calibri' size='+1'>
	  <?  echo '<a class="adec">'  ?>
        Solicitudes Aceptadas</font></center></th>
      <td class="Estilo20"><div align="center" class="Estilo21"><p align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros3 ;?></font></strong></p></div></td>
	  
	  
      
	  
	  
      <th width="309" height="29" class="Estilo4" scope="row"><center><font color="#003366" face='Calibri' size='+1'>
        <?  echo '<a href="pdFaENCliente.php?emp='.$emp.'"  class="adec">'  ?>
		Uniformes Recibidos</font></center></th>
      <td width="62" class="Estilo20"><div align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros5 ;?></font></strong></div></td>
	  
	  
      <tr>
	  <th width="319" height="31" class="Estilo4" scope="row"><center><font color="#003366" face='Calibri' size='+1'>
          <?  echo '<a class="adec">'  ?>
        Solicitudes Rechazadas</font></center></th>
      <td class="Estilo4"><div align="center" class="Estilo21"><p align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros2 ;?></font></strong></p></div></td>
	  
	  
      
	  
      <th width="309" height="29" class="Estilo4" scope="row"><center><font color="#003366" face='Calibri' size='+1'>
        <?  echo '<a class="adec">'  ?>
		Cambios</font></center></th>
      <td class="Estilo20"><div align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros8 ;?></font></strong></p></div></td>
      </tr>
	  
	  
    <tr  style="background-color:color:white;">
      <th width="319" height="29" class="Estilo4" scope="row"><center>
      <font color="#003366" face='Calibri' size='+1'>
      <?  echo '<a href="funCECliente.php?emp='.$emp.'"  class="adec">'  ?>Cambios De  Sucursal</font>
    </center></th>
      <td class="Estilo4"><div align="center" class="Estilo21"><p align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros4 ;?></font></strong></p></div></td>
    
      <th width="309" height="31" class="Estilo4" scope="row"><center><font color="#003366" face='Calibri' size='+1'>
          <?  echo '<a href="pdFaRFCliente.php?emp='.$emp.'" class="adec">'  ?>
        Funcionarios Facturados</font></center></th>
		<td class="Estilo4"><div align="center" class="Estilo21"><p align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros9 ;?></font></strong></p></div></td>
      </tr>
    <tr  style="background-color:color:white;">
      <th width="319" height="31" class="Estilo4" scope="row"><center><font color="#003366" face='Calibri' size='+1'>
          <?  echo '<a href="pdFaTNeCliente.php?emp='.$emp.'" class="adec">'  ?>
        Total Funcionarios</font></center></th>
      <td class="Estilo4"><div align="center" class="Estilo21"><p align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros0a ;?></font></strong></p></div></td>
      
      <th width="309" height="31" class="Estilo4" scope="row"><center><font color="#003366" face='Calibri' size='+1'><?  echo '<a href="pdC1_eCliente.php?emp='.$emp.'" class="adec">'  ?>Tallas Funcionarios</font></center></th>
		<td class="Estilo4"><div align="center" class="Estilo21"><p align="center"><strong><font color="#003366" face='Calibri' size='+1'><? echo $numeroRegistros1 ;?></strong></p></div></td>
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