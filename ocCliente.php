<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1 or $_SESSION["k_rol"]==4)
  {

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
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

<title>SISTAL</title>
<link href="css/tablaMant.css" rel="stylesheet" type="text/css"   />
<link rel="stylesheet" href="css/menuBC.css" type="text/css" />


</head>
<body class="body">


<?
include'conexion.php';
include'cabecera2.php';
//include'm2.php';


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

</td>
<td width="1053" valign="top">

<div align="left">
<font face="BCH Beta Light" color="#003366"><div align="left">
  <h3>ORDEN DE PRODUCCI&Oacute;N</h3>
</div></font><br />

<?
$idNegocio = $_GET['emp'];
$emp = $_GET['emp']; 
$idPrenda = $_GET['idPrenda'];
$despacho = $_GET['despacho'];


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

echo '<form  method="get" action="ocCliente.php?emp='.$emp.'">';

echo '<input name="emp" type="hidden" value="'.$emp.'">';

$sqlN="Select *  From prenda where IDNegocio = ".$emp."";
$resultN=mysql_query($sqlN);
?>
<font face="BCH Beta Light" color="#003366">Seleccionar Modelo</font>
<select name="idPrenda"  onchange = "this.form.submit()">
<option value=""><font face="BCH Beta Light" color="#003366">Seleccionar Modelo:</font></option>
<?
while ($rowN=mysql_fetch_array($resultN))
{ 
	if($rowN["ID"] == $idPrenda)
	{
	echo '<option selected="true" value="'.$rowN["ID"].'">'.$rowN["Modelo"]; 
	}else
	{
	echo '<option value="'.$rowN["ID"].'">'.$rowN["Modelo"]; 
	}
}
?>
</select><br><br><br>

<?

$sqld=mysql_query("select distinct DespachoN from funcionarios where DespachoN !=''  and EstadoT = 'OK'   and Estado != 'PENDIENTE' and IDNegocio=".$emp." group by DespachoN ASC ");
if(mysql_affected_rows())
{ 

?>

 <font face="BCH Beta Light" color="#003366">Seleccione Despacho</font>
<select name="despacho"  onchange = "this.form.submit()">
<option value="">Seleccionar Despacho:</option>
<?
while ($fil=mysql_fetch_array($sqld))
{

	if($fil["DespachoN"] == $despacho)
	{
	echo '<option selected="true" value="'.$fil["DespachoN"].'">'.$fil["DespachoN"]; 
	}else
	{
	echo '<option value="'.$fil["DespachoN"].'">'.$fil["DespachoN"]; 
	}

	
}

?>
</select>
<?
}
?>
<br />

</form>
</center>
<?

if($idPrenda == "")
{
	$idPrenda =0;
}else
{	

if(!empty($despacho))
{

	echo '<br />';
	
	echo '<a href="oc_excel.php?emp='.$emp.'&idPrenda='.$idPrenda.'&despacho='.$despacho.' " ><strong><img src="export_to_excel.gif" class="botonExcel" /></strong></a>';
	
	echo '<br />';
echo '<br />';
	$totalGeneral = 0;
	$totalLargo = 0;
	$totalTalla = 0;

	$sqlTa = "Select distinct TallaFinal From funcionarios join tallaje on funcionarios.Rut = tallaje.RutFun 
	where funcionarios.IDNegocio ='".$emp."' and tallaje.IDProducto = ".$idPrenda." and DespachoN = '".$despacho."'  and funcionarios.Estado != 'PENDIENTE'  and funcionarios.EstadoT = 'OK'  and TallaFinal != '' order by TallaFinal ASC ";
	$resTa = mysql_query($sqlTa);	
	$numTa=mysql_num_rows($resTa);
	//echo " sqlTalla=".$sqlTa."<br>";		
	
	if($numTa > 0)
	{		
		$sqlPr = "Select distinct Modelo , Descripcion From prenda where ID = ".$idPrenda." ";
		$resPr = mysql_query($sqlPr);
		//echo " sqlModelo=".$sqlPr."<br>";		
		if($filaPr=mysql_fetch_array($resPr))
		{
		echo '<table border="1" cellpadding="00" cellspacing="00"  class="tabla1">';
		echo "<tr class='modo2'>";
		echo "<td align='center' >".$filaPr["Modelo"]." / ".$filaPr["Descripcion"]."</td>";
		echo "</tr>";
		echo "</table>";
		}
		
		echo '<table border="1" cellpadding="00" cellspacing="00"  class="tabla1">';
		echo '<tr  class="modo2">';	
		echo "<td>Largo</td>";
		while ($filaTa=mysql_fetch_array($resTa))
		{
		echo "<td>".$filaTa["TallaFinal"]."</td>";	
		}
		echo "<td align='center' >Total</td>";
		echo "</tr>";
		
		$sqlL = "Select distinct LargoManga From funcionarios join tallaje on funcionarios.Rut = tallaje.RutFun 
		where funcionarios.IDNegocio ='".$emp."'  and funcionarios.DespachoN = '".$despacho."' and tallaje.IDProducto = ".$idPrenda."  and funcionarios.Estado != 'PENDIENTE'  and funcionarios.EstadoT = 'OK'  and TallaFinal != '' order by LargoManga ASC ";
		$resL = mysql_query($sqlL);
		$numfun=mysql_num_rows($resL);
		//echo " sqlLargoManga=".$sqlL."<br>";		
		while ($filaL=mysql_fetch_array($resL))
		{
			
			$ctn = $ctn + 1;

			
			
			$sqlT = "Select distinct TallaFinal From funcionarios join tallaje on funcionarios.Rut = tallaje.RutFun 
			where funcionarios.IDNegocio ='".$emp."'  and funcionarios.Estado != 'PENDIENTE' and funcionarios.EstadoT = 'OK'  and tallaje.IDProducto = ".$idPrenda."  and DespachoN = '".$despacho."'  and TallaFinal != ''  order by TallaFinal ASC ";	
			$resT = mysql_query($sqlT);
			
			//echo " sqlTallaFinal=".$sqlT."<br>";			
			
			echo "<tr class='modo1'>";
			//echo "<td>LargoManga=".$filaL["LargoManga"]." ||||</td>";
			echo "<td>".$filaL["LargoManga"]." </td>";
			
			$totalTalla  = 0;
			while ($filaT=mysql_fetch_array($resT))
			{					
				echo " <td>";	
				$sq9a="Select SUM(Cantidad) as cant From tallaje join funcionarios on funcionarios.Rut = tallaje.RutFun  where IDProducto = ".$idPrenda." and LargoManga='".$filaL["LargoManga"]."' and TallaFinal='".$filaT["TallaFinal"]."' and tallaje.Estado = 'CONFECCION'  and funcionarios.Estado != 'PENDIENTE'  and funcionarios.DespachoN = '".$despacho."' ";		
				
				//$sq9a="Select Cantidad as cant From tallaje where IDProducto = ".$idPrenda." and LargoManga='".$filaL["LargoManga"]."' and TallaFinal='".$filaT["TallaFinal"]."'  ";		

			//echo " sqlCantidad=".$sq9a."<br>";			
				
				$rs9a=mysql_query($sq9a);
				$num9a=mysql_num_rows($rs9a);
				if($filaTC = mysql_fetch_array($rs9a))
				{
					echo " ".$filaTC["cant"]."";		
					$totalGeneral = $totalGeneral + $filaTC["cant"] ;
					$totalTalla = $totalTalla + $filaTC["cant"] ;
				}				
				
				$qryTalla="Select SUM(Cantidad) as cant From tallaje  join funcionarios on funcionarios.Rut = tallaje.RutFun  and funcionarios.Estado != 'PENDIENTE'  where IDProducto = ".$idPrenda."  and TallaFinal='".$filaT["TallaFinal"]."'   and funcionarios.DespachoN = '".$despacho."'   and  tallaje.Estado = 'CONFECCION' ";		
				
				//$qryTalla="Select SUM(Cantidad) as cant From tallaje where IDProducto = ".$idPrenda."  and TallaFinal='".$filaT["TallaFinal"]."'  ";		

				
				//echo " sqlCantidad=".$qryTalla."<br>";			
				
				$resulTalla=mysql_query($qryTalla);
				
				$totalLargo = 0;
				while($filaTalla = mysql_fetch_array($resulTalla))
				{				
					$totalLargo = $totalLargo + $filaTalla["cant"] ;				
				}				
				
				if($ctn == $numfun)
				{
				//echo "<br /> /".$totalLargo."";						
				}				
				//echo "LargoManga='".$filaL["LargoManga"]."' and TallaFinal='".$filaT["TallaFinal"]."' || ";
				
				echo "</td>";			
			}
			echo "<td>".$totalTalla."</td>";
			echo "</tr>";	
			
		
		}
		
		if($filaL["LargoManga"] == "")
		{
		$cols = $ctn + 4;
		}else{
		$cols = $ctn + 3;
		}
		
		
		
		
		
		echo "<tr class='modo1'><td colspan='".$cols."'>Cantidad Total = ".$totalGeneral."</td></tr>";
		
		echo "</table>";	

	
	}else{
	echo "<h3>Prenda no tiene tallas </h3>";
	}



}// fin si despachoN no vacio
else
{


// despachoN vacio
	echo '<br />';
	
	echo '<a href="oc_excel.php?emp='.$emp.'&idPrenda='.$idPrenda.'&despacho='.$despacho.' " ><img src="img/excel.jpg" align="center"></a>';
	
	echo '<br />';

	$totalGeneral = 0;
	$totalLargo = 0;
	$totalTalla = 0;

	$sqlTa = "Select distinct TallaFinal From funcionarios join tallaje on funcionarios.Rut = tallaje.RutFun 
	where funcionarios.IDNegocio ='".$emp."'  and funcionarios.Estado != 'PENDIENTE' and tallaje.IDProducto = ".$idPrenda."  and funcionarios.EstadoT = 'OK'  and TallaFinal != ''  and funcionarios.DespachoN = '".$despacho."'  order by TallaFinal ASC ";
	$resTa = mysql_query($sqlTa);	
	$numTa=mysql_num_rows($resTa);
	//echo " sqlTalla=".$sqlTa."<br>";		
	
	if($numTa > 0)
	{		
		$sqlPr = "Select distinct Modelo , Descripcion From prenda where ID = ".$idPrenda." ";
		$resPr = mysql_query($sqlPr);
		//echo " sqlModelo=".$sqlPr."<br>";		
		if($filaPr=mysql_fetch_array($resPr))
		{
		echo '<table border="00" cellpadding="00" cellspacing="00"  class="tabla1">';
		echo "<tr class='modo2'>";
		echo "<td align='center' >".$filaPr["Modelo"]." / ".$filaPr["Descripcion"]."</td>";
		echo "</tr>";
		echo "</table>";
		}
		
		echo '<table border="00" cellpadding="00" cellspacing="00"  class="tabla1">';
		echo '<tr  class="modo2">';	
		echo "<td>Largo</td>";
		while ($filaTa=mysql_fetch_array($resTa))
		{
		echo "<td>".$filaTa["TallaFinal"]."</td>";	
		}
		echo "<td align='center' >Total</td>";
		echo "</tr>";
		
		$sqlL = "Select distinct LargoManga From funcionarios join tallaje on funcionarios.Rut = tallaje.RutFun 
		where funcionarios.IDNegocio ='".$emp."'  and funcionarios.Estado != 'PENDIENTE'  and funcionarios.EstadoT = 'OK'  and tallaje.IDProducto = ".$idPrenda."  and TallaFinal != ''  and funcionarios.DespachoN = '".$despacho."'   order by LargoManga ASC ";
		$resL = mysql_query($sqlL);
		$numfun=mysql_num_rows($resL);
		//echo " sqlLargoManga=".$sqlL."<br>";		
		while ($filaL=mysql_fetch_array($resL))
		{
			
			$ctn = $ctn + 1;

			
			
			$sqlT = "Select distinct TallaFinal From funcionarios join tallaje on funcionarios.Rut = tallaje.RutFun 
			where funcionarios.IDNegocio ='".$emp."' and funcionarios.Estado != 'PENDIENTE'  and funcionarios.EstadoT = 'OK'  and tallaje.IDProducto = ".$idPrenda."  and TallaFinal != ''  and funcionarios.DespachoN = '".$despacho."'  order by TallaFinal ASC ";	
			$resT = mysql_query($sqlT);
			
			//echo " sqlTallaFinal=".$sqlT."<br>";			
			
			echo "<tr class='modo1'>";
			//echo "<td>LargoManga=".$filaL["LargoManga"]." ||||</td>";
			echo "<td>".$filaL["LargoManga"]." </td>";
			
			$totalTalla  = 0;
			while ($filaT=mysql_fetch_array($resT))
			{					
				echo " <td>";	
				$sq9a="Select SUM(Cantidad) as cant From tallaje join funcionarios on funcionarios.Rut = tallaje.RutFun  and funcionarios.Estado != 'PENDIENTE' where IDProducto = ".$idPrenda." and LargoManga='".$filaL["LargoManga"]."' and TallaFinal='".$filaT["TallaFinal"]."'  and funcionarios.DespachoN = '".$despacho."'  ";		
				
				//$sq9a="Select Cantidad as cant From tallaje where IDProducto = ".$idPrenda." and LargoManga='".$filaL["LargoManga"]."' and TallaFinal='".$filaT["TallaFinal"]."'  ";		

			//echo " sqlCantidad=".$sq9a."<br>";			
				
				$rs9a=mysql_query($sq9a);
				$num9a=mysql_num_rows($rs9a);
				if($filaTC = mysql_fetch_array($rs9a))
				{
					echo " ".$filaTC["cant"]."";		
					$totalGeneral = $totalGeneral + $filaTC["cant"] ;
					$totalTalla = $totalTalla + $filaTC["cant"] ;
				}				
				
				$qryTalla="Select SUM(Cantidad) as cant From tallaje  join funcionarios on funcionarios.Rut = tallaje.RutFun  where IDProducto = ".$idPrenda."  and TallaFinal='".$filaT["TallaFinal"]."'  and funcionarios.DespachoN = '".$despacho."'   and funcionarios.Estado != 'PENDIENTE' ";		
				
				//$qryTalla="Select SUM(Cantidad) as cant From tallaje where IDProducto = ".$idPrenda."  and TallaFinal='".$filaT["TallaFinal"]."'  ";		

				
				//echo " sqlCantidad=".$qryTalla."<br>";			
				
				$resulTalla=mysql_query($qryTalla);
				
				$totalLargo = 0;
				while($filaTalla = mysql_fetch_array($resulTalla))
				{				
					$totalLargo = $totalLargo + $filaTalla["cant"] ;				
				}				
				
				if($ctn == $numfun)
				{
				//echo "<br /> /".$totalLargo."";						
				}				
				//echo "LargoManga='".$filaL["LargoManga"]."' and TallaFinal='".$filaT["TallaFinal"]."' || ";
				
				echo "</td>";			
			}
			echo "<td>".$totalTalla."</td>";
			echo "</tr>";	
			
			
		
		}
		
		if($filaL["LargoManga"] == "")
		{
		$cols = $ctn + 4;
		}else{
		$cols = $ctn + 3;
		}
		
		
		
		
		
		echo "<tr class='modo1'><td colspan='".$cols."'>Cantidad Total = ".$totalGeneral."</td></tr>";
		
		echo "</table>";	

	
	}else{
	echo "<h3>Prenda no tiene tallas </h3>";
	}



}



}// fin si, idprenda =0  


/*
$sqlFun = "Select * From funcionarios join tallaje on funcionarios.Rut = tallaje.RutFun 
where funcionarios.IDNegocio ='".$emp."' and tallaje.IDProducto = ".$idPrenda."  ";

echo "sql=".$sqlFun."<br>";

$resF = mysql_query($sqlFun);
while ($filaF=mysql_fetch_array($resF))
{
echo "Rut=".$filaF["Rut"]." Largo=".$filaF["LargoManga"]." -Talla= ".$filaF["TallaFinal"]."<br>";
}
*/


?>



<br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br />
</table>
</body>
</html>
<?php 
 //include'pie.php';
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>