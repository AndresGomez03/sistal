<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Tallas</title>

<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />

</head>

<body>

<?
include 'conexion.php';
include 'cambia_fecha.php';

$rutF = $_GET["rt"];
$nombreF = "";
$apellidoPF = "";
$apellidoMF = "";
$RutFun = "";
$Direccion = "";
$Comuna = "";
$Region = "";
$IDSucursal = "";
$IDNegocio = "";

$queryfun=mysql_query("select * from funcionarios where Rut = '".$rutF."' ");
while ($filasfun=mysql_fetch_array($queryfun))
{
	$nombreF = $filasfun['Nombre'];
	$apellidoPF = $filasfun['ApellidoP'];
	$apellidoMF = $filasfun['ApellidoM'];
	$RutFun = $filasfun['&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rut&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'];
	
}//while funcionarios


$queryf=mysql_query("select * from documento where Rut = '".$rutF."' ");
while ($filasf=mysql_fetch_array($queryf))
{
	$IDSucursal = $filasf['IDSucursal'];
	$IDNegocio = $filasf['IDNegocio'];

		$querysuc=mysql_query("select * from sucursal where Codigo = '".$IDSucursal."' ");
		while ($filasuc=mysql_fetch_array($querysuc))
		{ 
			$queryemp=mysql_query("select * from negocio where ID = '".$filasf['IDNegocio']."' ");

			while ($filaemp=mysql_fetch_array($queryemp))
			{
				$Direccion = $filasuc['Direccion'];
				$Comuna = $filasuc['Comuna'];
				$Region = $filasuc['Region'];
							
				/**********DATOS PERSONALES**************/
				/*
				echo "<br>";
				echo '<table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">';
				echo "<tr class='modo1x'><td colspan='8'><font color='#FFFFFF'><div align='center'><h3>DATOS PERSONALES</h3></div></td></tr>";
				echo "<tr  class='modo1'>";
				echo "<th  bgcolor='#CCCCCC'>Rut</th>";
				echo "<th  bgcolor='#CCCCCC'>Nombre</th>";
				echo "<th  bgcolor='#CCCCCC'>Direccion Actual</th>";
				echo "<th  bgcolor='#CCCCCC'>Region</th>";
				echo "</tr>";
				echo "<tr   class='modo2'>";
				echo "<td>".$filasf['Rut']."</td><td>".$filasfun['ApellidoP']." ".$filasfun['ApellidoM'].", ".$filasfun['Nombre']."</td><td>&nbsp;".$filasuc['Direccion'].", ".$filasuc['Comuna']."</td><td>&nbsp;".$filasuc['Region']."</td></tr></table>";			
				*/
			
			}
		}
}

echo "<br>";
echo '<table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">';
echo "<tr class='modo1x'><td colspan='8'><font color='#FFFFFF'><div align='center'><h3>DATOS PERSONALES</h3></div></td></tr>";
echo "<tr  class='modo1'>";
echo "<th  bgcolor='#CCCCCC'>Rut</th>";
echo "<th  bgcolor='#CCCCCC'>Nombre</th>";
echo "<th  bgcolor='#CCCCCC'>Direccion Actual</th>";
echo "<th  bgcolor='#CCCCCC'>Region</th>";
echo "</tr>";
echo "<tr   class='modo2'>";
echo "<td>".$RutFun."</td><td>".$apellidoPF." ".$apellidoMF.", ".$nombreF."</td><td>&nbsp;".$Direccion.", ".$Comuna."</td><td>&nbsp;".$Region."</td></tr></table>";



		/**************TEMPORADAS ANTERIORES TABLA DOCUMENTO******************/


		?>
		<table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">
		<?
echo "<br>";
		echo '<tr class="modo1x"><td colspan="16"><font color="#FFFFFF"><div align="center"><h3>TEMPORADAS ANTERIORES</h3></div></td></tr>';
		echo "<tr class='modo1'>";
		echo "<th  bgcolor='#CCCCCC'>Direccion_Despacho</th>";
		echo "<th  bgcolor='#CCCCCC'>Estado</th>";
		echo "<th  bgcolor='#CCCCCC'>Tipo</th>";
		echo "<th  bgcolor='#CCCCCC'>Corte</th>";
		echo "<th  bgcolor='#CCCCCC'>Guia</th>";
		echo "<th  bgcolor='#CCCCCC'>FechaGuia</th>";
		echo "<th  bgcolor='#CCCCCC'>Voucher</th>";
		echo "<th  bgcolor='#CCCCCC'>Recepcion</th>";
		echo "<th  bgcolor='#CCCCCC'>Estado Cambio</th>";
		echo "<th  bgcolor='#CCCCCC'>Valija</th>";
		echo "<th  bgcolor='#CCCCCC'>Guia Cambio</th>";
		echo "<th  bgcolor='#CCCCCC'>Vouch Cambio</th>";
		echo "<th  bgcolor='#CCCCCC'>Recepcion Cambio</th>";
		echo "<th  bgcolor='#CCCCCC'>Factura</th>";
		echo "<th  bgcolor='#CCCCCC'>Temporada</th>";
		echo "<th  bgcolor='#CCCCCC'>Segmento</th>";
		echo "</tr>";

		$querysuc=mysql_query("select * from sucursal where Codigo = '".$IDSucursal."' ");
		while ($filasuc=mysql_fetch_array($querysuc))
		{ 
			$queryemp=mysql_query("select * from negocio where ID = '".$IDNegocio."' ");

			while ($filaemp=mysql_fetch_array($queryemp))
			{
				$querydoc=mysql_query("select * from documento where Rut = '".$rutF."' ");

				while ($filadoc=mysql_fetch_array($querydoc))
				{				
					$querytemp=mysql_query("select Temporada from Temporada where ID='".$filadoc['Temporada']."' ORDER BY ID DESC");
					while ($filastemp=mysql_fetch_array($querytemp))
					{
						echo "<tr  class='modo2'>";
						echo "<td>&nbsp;".$filasuc['Direccion'].", ".$filasuc['Comuna']."</td><td>&nbsp;".$filadoc['TipoPrenda']."</td><td>&nbsp;".$filadoc['Tipo']."</td><td>&nbsp;".$filadoc['DespachoN']."</td><td>&nbsp;".$filadoc['Guia']."</td><td>&nbsp;".$filadoc['FechaGuia']."</td><td>&nbsp;".$filadoc['Voucher']."</td><td>&nbsp;".$filadoc['Recepcion']."</td><td>&nbsp;".$filadoc['PVenta']."</td><td>&nbsp;".$filadoc['Valija']."</td><td>&nbsp;".$filadoc['GuiaC']."</td><td>&nbsp;".$filadoc['VoucherC']."</td><td>&nbsp;".$filadoc['RecepcionC']."</td><td>&nbsp;".$filadoc['Factura']."</td><td>&nbsp;".$filastemp['Temporada']."</td><td>&nbsp;".$filaemp['Nombre']."</td></tr>";
						//echo "<br>";
						
					}
				}
			}
		}
		
		echo "</table>";

		/************TABLA PRODUCTOS Y TALLAS*********/
		?>
		<table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">
		<?

		echo "<br>";
		echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS PRODUCTOS</h3></div></td></tr>';
		echo "<tr class='modo1'>";
		echo "<th  bgcolor='#CCCCCC'>Temporada</th>";
		echo "<th  bgcolor='#CCCCCC'>Prenda</th>";
		echo "<th  bgcolor='#CCCCCC'>Cantidad</th>";
		echo "<th  bgcolor='#CCCCCC'>Talla</th>";
		echo "<th  bgcolor='#CCCCCC'>Largos</th>";
		//echo "<th  bgcolor='#CCCCCC'>Largo</th>";
		echo "<th  bgcolor='#CCCCCC'>Cambio Solicitado</th>";
		echo "<th  bgcolor='#CCCCCC'>Observacion cambio</th>";
		echo "</tr>";

		$query=mysql_query("select *  from tallaje_hist where RutFun = '".$rutF."' ORDER BY IDProducto ");
		while ($filas=mysql_fetch_array($query))
		{
			echo "<tr  class='modo3'>";
			/**** 	prendas		**/
			$queryp=mysql_query("select Descripcion , Modelo from prenda where ID='".$filas['IDProducto']."' ORDER BY ID ASC");
			while ($filasp=mysql_fetch_array($queryp))
			{
				$queryt=mysql_query("select Temporada from Temporada where ID='".$filas['Maternal']."' ORDER BY ID DESC");
				while ($filast=mysql_fetch_array($queryt))
				{				
					echo "<td>".$filast['Temporada']."</td>";
					echo "<td>".$filasp['Descripcion']."</td>";				

				}//while prenda
			}//while TEMPORADA
				
			$queryCant=mysql_query("select * from tallaje_hist where RutFun = '".$rutF."' and IDProducto = '".$filas['IDProducto']."' ");
			
			if($filasCant=mysql_fetch_array($queryCant))
			{
				echo "<td>".$filasCant['Cantidad']."</td>";
			}else{
				echo "<td>N</td>";
			}				
			
			echo "<td>&nbsp;".$filas['TallaFinal']."</td>";
			echo "<td>&nbsp;".$filas['LargoManga']."</td>";
			//echo "<td>".$filas['Largo']."</td>";
			
			$querya=mysql_query("select *  from arreglo_hist where RutFun = '".$rutF."' and Maternal = '".$filas['Maternal']."' and IDProductoA = '".$filas['IDProducto']."'");
			if ($filasa=mysql_fetch_array($querya))
			{			
				echo "<td>&nbsp;".$filasa['TallaArreglo']."</td>";
				echo "<td>&nbsp;".$filasa['Observacion']."</td>";
			}else{
				echo "<td>No</td>";
				echo "<td>No</td>";
			}	
			
			echo "</tr>";
			
		}//while tallaje

	



?>
</table>

</body>
</html>
