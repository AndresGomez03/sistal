<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1)
  {

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
<link href="css/tablaMant.css" rel="stylesheet" type="text/css"   />

</head>
<body>


<?
include'conexion.php';
include'cabecerapd.php';
//include'm2.php';
$emp =  $_GET["emp"];

?>
<center>
<h1 align="center" >
ORDEN DE CORTE
</h1>




<?

$idNegocio = $emp;
$idPrenda = $_GET['idPrenda'];


echo '<form  method="get" action="ocArr.php?emp='.$emp.'">';

echo '<input name="emp" type="hidden" value="'.$emp.'">';

$sqlN="Select *  From prenda where IDNegocio = ".$idNegocio."";
$resultN=mysql_query($sqlN);
?>
<br />
Seleccionar Modelo
<select name="idPrenda"  onchange = "this.form.submit()">
<option value="">Seleccionar Modelo:</option>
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
</select><br>

</form>
</center>
<?

if($idPrenda == "")
{
	$idPrenda =0;
}else
{	

	echo '<br />';
	
	echo '<a href="oc_excel.php?emp='.$emp.'&idPrenda='.$idPrenda.'" ><strong>Enviar Tabla a Excel <img src="export_to_excel.gif" class="botonExcel" /></strong></a>';
	
	echo '<br />';

	$totalGeneral = 0;
	$totalLargo = 0;
	$totalTalla = 0;

	$sqlTa = "Select distinct TallaArreglo From funcionarios join arreglo on funcionarios.Rut = arreglo.RutFun 
	where funcionarios.IDNegocio ='".$emp."' and arreglo.IDProducto = ".$idPrenda." order by TallaArreglo ASC ";
	$resTa = mysql_query($sqlTa);	
	$numTa=mysql_num_rows($resTa);
	//echo " numTa=".$numTa."<br>";		
	
	if($numTa > 0)
	{		
		$sqlPr = "Select distinct Modelo , Descripcion From prenda where ID = ".$idPrenda." ";
		$resPr = mysql_query($sqlPr);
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
		echo "<td>Talla=".$filaTa["TallaArreglo"]."</td>";	
		}
		echo "<td align='center' >Total</td>";
		echo "</tr>";
		
		$sqlL = "Select distinct Largo From funcionarios join arreglo on funcionarios.Rut = arreglo.RutFun 
		where funcionarios.IDNegocio ='".$emp."' and arreglo.IDProducto = ".$idPrenda." order by Largo ASC ";
		$resL = mysql_query($sqlL);
		$numfun=mysql_num_rows($resL);
		while ($filaL=mysql_fetch_array($resL))
		{
			
			$ctn = $ctn + 1;

			
			
			$sqlT = "Select distinct TallaArreglo From funcionarios join arreglo on funcionarios.Rut = arreglo.RutFun 
			where funcionarios.IDNegocio ='".$emp."' and arreglo.IDProducto = ".$idPrenda."  order by TallaArreglo ASC ";	
			$resT = mysql_query($sqlT);
				
			echo "<tr class='modo1'>";
			//echo "<td>LargoManga=".$filaL["LargoManga"]." ||||</td>";
			echo "<td>".$filaL["Largo"]." </td>";
			
			$totalTalla  = 0;
			while ($filaT=mysql_fetch_array($resT))
			{					
				echo " <td>";	
				$sq9a="Select SUM(Cantidad) as cant From arreglo where IDProducto = ".$idPrenda." and Largo='".$filaL["Largo"]."' and TallaArreglo='".$filaT["TallaArreglo"]."' ";		
				$rs9a=mysql_query($sq9a);
				$num9a=mysql_num_rows($rs9a);
				if($filaTC = mysql_fetch_array($rs9a))
				{
					echo " ".$filaTC["cant"]."";		
					$totalGeneral = $totalGeneral + $filaTC["cant"] ;
					$totalTalla = $totalTalla + $filaTC["cant"] ;
				}				
				
				$qryTalla="Select SUM(Cantidad) as cant From arreglo where IDProducto = ".$idPrenda."  and TallaArreglo='".$filaT["TallaArreglo"]."' ";		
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
				//echo "LargoManga='".$filaL["LargoManga"]."' and TallaArreglo='".$filaT["TallaArreglo"]."' || ";
				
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



}// fin si, idprenda =0  


/*
$sqlFun = "Select * From funcionarios join arreglo on funcionarios.Rut = arreglo.RutFun 
where funcionarios.IDNegocio ='".$emp."' and arreglo.IDProducto = ".$idPrenda."  ";

echo "sql=".$sqlFun."<br>";

$resF = mysql_query($sqlFun);
while ($filaF=mysql_fetch_array($resF))
{
echo "Rut=".$filaF["Rut"]." Largo=".$filaF["LargoManga"]." -Talla= ".$filaF["TallaArreglo"]."<br>";
}
*/


?>



<br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br />

</body>
</html>
<?php 
 include'pie.php';
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>