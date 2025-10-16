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

 <a href='pdFaARRPrenda.php'><span>Detalle cambios temporada actual por prenda</span></a>
<br />

<div align="left">
<font face="BCH Beta Light" color="#003366"><div align="left">
  <h3>DETALLE DE PRENDAS PARA CAMBIO</h3>
</div></font>
<br />
<? echo $numeroRegistros ;?><BR />





<form action="pdFaARRPrendaTA.php" method="get">
<font face="BCH Beta Light" color="#003366">Buscar:</strong></font>
<input type="text" name="criterio" size="22" maxlength="150">
<? echo  "<input type='hidden' name='emp'  value='".$emp."'>" ?>
<input type="submit" value="Buscar">
</form>
<br />

<a href="pdFaARRePrendaTA.php?emp=<? echo $emp ;?>" ><img src="img/excel.jpg" align="center"></a>
<br />
<?

echo '<table align="left" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" width="90%">';
echo "<tr><td>";
echo '<table align="center" border="1" cellpadding="0" cellspacing="0" width="100%"><tr bgcolor="#FFFFFF" class="small">';
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='BCH Beta Light' size='+0'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rut&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='BCH Beta Light' size='+0'>Nombre</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='BCH Beta Light' size='+0'>Segmento</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='BCH Beta Light' size='+0'>Modelo</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='BCH Beta Light' size='+0'>Cantidad</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='BCH Beta Light' size='+0'>Talla&nbsp;Recibida</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='BCH Beta Light' size='+0'>Talla&nbsp;Solicitada</font></th>";
echo"</tr>";

$sqlarr="SELECT * FROM arreglo_hist where Tipo='CAMBIO' group by IDProductoA , RutFun , ID order by RutFun , IDProductoA , ID";
$resarr=mysql_query($sqlarr);


while ( $fila = mysql_fetch_array($resarr))
{
 $i++;

	$sql="SELECT * FROM documento WHERE Rut = '".$fila['RutFun']."' ";
	$res=mysql_query($sql);
	while ($row=mysql_fetch_array($res))
	{
	
	$sqlfun="SELECT * FROM funcionarios WHERE Rut = '".$row['Rut']."' ";
	$resfun=mysql_query($sqlfun);
	while ($rowfun=mysql_fetch_array($resfun))
	{
	
		$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
		$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
		while ($row9=mysql_fetch_array($res9))
		{
				$sq8="SELECT * FROM negocio where ID = '".$row['IDNegocio']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))	
			{
			
				$sqp="SELECT * FROM prenda where ID = '".$fila['IDProductoA']."' ";//total funcionarios 
				$rowp=mysql_query($sqp) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
				while ($filap=mysql_fetch_array($rowp))
				{
							
			echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")' onMouseOver='this.style.backgroundColor='#FF9900';this.style.cursor='hand';' onMouseOut='coloreamosout(".$i.",".$i.")'>";
			
				echo "<font face='BCH Beta Light' color='#003366' size='-1'><td align='left'>".$row['Rut']."</td><td align='left'>".$rowfun['ApellidoP']." ".$rowfun['ApellidoM']." ".$rowfun['Nombre']."</td><td align='left'>".$row8['Nombre']."</td><td align='left'>".$filap['Modelo']."</td><td align='left'>".$fila['Cantidad']."</td><td align='left'>".$fila['TallaDespacho']."</td><td align='left'>".$fila['TallaArreglo']."</td></font>";
				
			
				}
				}
			}//while empresa
		}//while sucursal
	}
}////////////
echo "</table>	</td></tr></table></form>";

?>

  <br>
  <div align="center">
    <table border="0" cellspacing="0" cellpadding="0" align="center">
    <tr><td align="center" valign="top">

    </td></tr>
    </table>
	</div>
	</div>
	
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