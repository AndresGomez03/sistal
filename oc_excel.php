<?

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=o_corte.xls");
header("Pragma: no-cache");
header("Expires: 0");

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>

</head>
<body>

<?
include'conexion.php';
//include'cabecerapd.php';
//include'm2.php';
$idNegocio = $_GET['emp'];
$emp =  $_GET["emp"];
$idPrenda =  $_GET["idPrenda"];
$despacho =  $_GET["despacho"];

if($idPrenda == "")
{
	$idPrenda =0;
}else
{	
	$totalGeneral = 0;
	$totalLargo = 0;
	$totalTalla = 0;

	$sqlTa = "Select distinct TallaFinal From funcionarios join tallaje on funcionarios.Rut = tallaje.RutFun 
	where funcionarios.IDNegocio ='$emp' and tallaje.IDProducto = ".$idPrenda." and funcionarios.Estado != 'PENDIENTE'  and funcionarios.EstadoT = 'OK'   and DespachoN = '".$despacho."'  order by TallaFinal ASC ";
	$resTa = mysql_query($sqlTa);	
	$numTa=mysql_num_rows($resTa);
	//echo " numTa=".$numTa."<br>";		
	
	if($numTa > 0)
	{		
		$sqlPr = "Select distinct Modelo , Descripcion From prenda where ID = ".$idPrenda." ";
		$resPr = mysql_query($sqlPr);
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
		where funcionarios.IDNegocio ='".$emp."' and tallaje.IDProducto = ".$idPrenda."  and DespachoN = '".$despacho."'  and funcionarios.Estado != 'PENDIENTE'  and funcionarios.EstadoT = 'OK'  and TallaFinal != ''  order by LargoManga ASC ";
		$resL = mysql_query($sqlL);
		$numfun=mysql_num_rows($resL);
		while ($filaL=mysql_fetch_array($resL))
		{
			
			$ctn = $ctn + 1;
			$sqlT = "Select distinct TallaFinal From funcionarios join tallaje on funcionarios.Rut = tallaje.RutFun 
			where funcionarios.IDNegocio ='".$emp."' and tallaje.IDProducto = ".$idPrenda."  and DespachoN = '".$despacho."'  and funcionarios.Estado != 'PENDIENTE'  and funcionarios.EstadoT = 'OK'  and TallaFinal != ''   order by TallaFinal ASC ";	
			$resT = mysql_query($sqlT);
				
			echo "<tr class='modo1'>";
			//echo "<td>LargoManga=".$filaL["LargoManga"]." ||||</td>";
			echo "<td>".$filaL["LargoManga"]." </td>";
			
			$totalTalla  = 0;
			while ($filaT=mysql_fetch_array($resT))
			{					
				echo " <td>";	
				$sq9a="Select SUM(Cantidad) as cant From tallaje  join funcionarios on funcionarios.Rut = tallaje.RutFun  where IDProducto = ".$idPrenda." and LargoManga='".$filaL["LargoManga"]."' and tallaje.TallaFinal='".$filaT["TallaFinal"]."' ";		
				$rs9a=mysql_query($sq9a);
				$num9a=mysql_num_rows($rs9a);
				if($filaTC = mysql_fetch_array($rs9a))
				{
					echo " ".$filaTC["cant"]."";		
					$totalGeneral = $totalGeneral + $filaTC["cant"] ;
					$totalTalla = $totalTalla + $filaTC["cant"] ;
				}				
				
				$qryTalla="Select SUM(Cantidad) as cant From tallaje  join funcionarios on funcionarios.Rut = tallaje.RutFun  where IDProducto = ".$idPrenda."  and TallaFinal='".$filaT["TallaFinal"]."'  and funcionarios.Estado != 'PENDIENTE'";		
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
		
		echo "<tr class='modo1'><td>Cantidad Total = ".$totalGeneral."</td></tr>";
		
		echo "</table>";	

	
	}else{
	echo "<h3>Prenda no tiene tallas </h3>";
	}



}




?>






</body>
</html>