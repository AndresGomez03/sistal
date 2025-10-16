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


<table border="0" width="100%">
<tr>
<td valign="top" width="237">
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

</td>
<td width="1053" valign="top">

<div align="left">

<font face="Calibri" color="#003366"><div align="left">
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

echo '<form  method="get" action="oc.php?emp='.$emp.'">';

echo '<input name="emp" type="hidden" value="'.$emp.'">';

$sqlN="Select *  From prenda where IDNegocio = ".$emp."";
$resultN=mysql_query($sqlN);
?>
<font face="Calibri" color="#003366">Seleccionar Modelo</font>
<select name="idPrenda"  onchange = "this.form.submit()">
<option value=""><font face="Calibri" color="#003366">Seleccionar Modelo:</font></option>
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

 <font face="Calibri" color="#003366">Seleccione Despacho</font>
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
	
	echo '<a href="oc_excel.php?emp='.$emp.'&idPrenda='.$idPrenda.'&despacho='.$despacho.' " ><strong><img src="export_to_excel.gif" class="botonExcel" /></strong></a>';
	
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