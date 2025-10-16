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
xmlhttp.open("GET","ingTECTA.php?q="+str,true);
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
    		
            }
                      
</style>
</head>
<body class="body">
<?
$fechahoy=strftime( "%Y-%m-%d", time() );

include 'cabecera2.php';
include 'conexion.php';
include 'cambia_fecha.php';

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

<div align="center">



<?


$emp = $_POST['emp'];


$s = 0;
	if(empty($_POST['numDoc'] ))
	{
	
	?>
	<br />
	<br />
	<br />
	<br />
	<left>
	<p><font color="#003366" face='Calibri' size='+1'>Debe ingresar nombre de quien recepciona</font>     
	<p><br /> 
	  <a href='ingTECTA.php<? echo "?emp=".$emp ; ?>'>Volver</a>
	    </center>
	  <p>
	  <?
	}
	else
	{
		
		$sqlR="SELECT * FROM documento WHERE TipoPrenda NOT LIKE  'RECHAZADO'
		AND TipoPrenda NOT LIKE  'PENDIENTE'
		AND IDNegocio =  '".$emp."'
		AND DespachoN != ''
		AND DespachoN != '0'
		AND GuiaC != '0'
		and Temporada ='3' 
		ORDER BY Rut ASC 
		";
		
		$resR=mysql_query($sqlR);
		
        while ($rowR=mysql_fetch_array($resR))
		{ 		
				 
				 if($_POST['mas'.$rowR['Rut'] ])
				 {
					$sqlUp = "Update documento set PVenta = 'CAMBIO ENTREGADO', Ciclo = 'CERRADO', RecepcionC = '".$_POST['numDoc']."', FechaRecepC = '".$fechahoy."' Where Rut ='".$rowR['Rut']."' and Temporada ='3' and Ciclo = ''  " ;
					//echo $sqlUp."<br />";
					mysql_query($sqlUp);
					
					$sqlArrUpdate = "Update arreglo_hist set Tipo ='CAMBIO ENTREGADO' where RutFun ='".$rowR['Rut']."' and Maternal ='3' " ;
					mysql_query($sqlArrUpdate);	
							 
					if(mysql_affected_rows())
					{
					$s = $s + 1 ;
						
					}
										
				 }
		
		}//while fun
		if($s > 0)
		{
		echo '<h3 align="left" >  Completado  </h3> <br /><br /><br /><br />';
		?>
	  <left>
	    <a href='ingTECTA.php<? echo "?emp=".$emp ; ?>'>Volver</a>	    </left>
	  
	  <br />
	  <br />
	  <br />
	  <br />
	  <br />
	  <br />
	  <br />
	  <br />
	  <br />
	  <?
		
		}
			
	}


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