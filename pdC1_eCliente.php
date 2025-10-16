<?

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=ConTalla.xls");
header("Pragma: no-cache");
header("Expires: 0");


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 

<title>SISTAL</title>
</head><body>
<?php 

include 'cambia_fecha.php';
?>
<?


$idNegocio = $_GET['emp'];
$emp =  $_GET["emp"];


include 'conexion.php';

$despachoN= $_POST['despachoN'];

$despachoN= $_GET['desp'];



$qry=mysql_query("SELECT * FROM prenda where IDNegocio= '".$idNegocio."' order by ID ASC");
$t=mysql_num_rows($qry);
//////************** consultas de tabla
$sqlf=mysql_query ("SELECT * FROM funcionarios where EstadoT = 'OK' and Estado!='RECHAZADO' and Estado!='PENDIENTE' and Estado!='NO_APLICA' and IDNegocio='".$emp."'  ");


$sql="SELECT * FROM funcionarios where  EstadoT = 'OK' and Estado!='RECHAZADO' and Estado!='PENDIENTE' and Estado!='NO_APLICA' and IDNegocio='".$emp."'   order by Prioridad , Rut ASC";


$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total=mysql_num_rows($res);
//echo "Total funcionarios where Estado not like 'RECHAZADO' and IDNegocio='1': ".$total."<br>";
?>
<h1>CIERRES</h1>

<h3>Total <? echo $total ;?> funcionarios enviados el <? echo cambiaNormal($fd) ;?></h3>

<table border="1">
<tr>
<th rowspan="2">Rut</th>
<th rowspan="2">Nombre</th>
<th rowspan="2">ApellidoP</th>
<th rowspan="2">ApellidoM</th>
<th rowspan="2">Base</th>
<th rowspan="2">Maternal</th>
<th rowspan="2">Estatura</th>
<th rowspan="2">Cadera</th>
<th rowspan="2">Busto</th>
<th rowspan="2">Cintura</th>
<th rowspan="2">Corte</th>
<th rowspan="2">Fecha Corte</th>
<th rowspan="2">Observacion</th>
<th rowspan="2">Tipo</th>
<th rowspan="2">Cargo</th>
<th rowspan="2">Empresa</th>
<th rowspan="2">DireccionLaboral</th>
<th rowspan="2">Comuna</th>
<th rowspan="2">Region</th>
<th colspan="7">Modelo y Tallas</th>
</tr>
<tr>
<?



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
echo "<th th bgcolor='#CCCCCC'>".$pieces[$j]."</th>";

}


?>
</tr>
<tr>
<?
while ($row=mysql_fetch_array($res))
{
$i++;
$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{

$sq8="SELECT * FROM negocio where ID = '".$row['IDNegocio']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))
{

echo "<td>".$row['Rut']."</td><td>".$row['Nombre']."</td><td>".$row['ApellidoP']."</td><td>".$row['ApellidoM']."</td><td>".$row['Sexo']."</td><td>".$row['Maternal']."</td><td>".$row['Altura']."</td><td>".$row['Cadera']."</td><td>".$row['Busto']."</td><td>".$row['Cintura']."</td><td>".$row['DespachoN']."</td><td>".$row['Despacho']."</td><td>".$row['observacion']."</td><td>".$row['Comuna']."</td><td>".$row['Cargo']."</td><td>".$row8['Nombre']."</td><td>".$row9['Direccion']."</td><td>".$row9['Comuna']."</td><td>".$row9['Region']."</td>";	
	

for($i=0 ; $i < $contM ; $i++)
		{
		//echo"<td>".$idpieces[$i]."</td>";
		//echo "<th th bgcolor='#CCCCCC'>".$pieces[$i]."</th>";
		
		//mysql_affected_rows()
		
		
		
		$sq="SELECT * FROM tallaje where RutFun='".$row['Rut']."' and IDProducto = ".$idpieces[$i]." and TallaFinal IS NOT NULL order by IDProducto ASC ";
		$rs=mysql_query($sq) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
		set_time_limit(150); 
		if(mysql_affected_rows())
		{
			while ($row2=mysql_fetch_array($rs))
			{
				//echo"<td>SI".$idpieces[$i]."</td>";
				
				if($sexo == "")
				{
				$sql7="SELECT * FROM prenda where ID='".$row2['IDProducto']."'  order by ID ASC ";				
				}else{
				$sql7="SELECT * FROM prenda where ID='".$row2['IDProducto']."' and Genero='".$sexo."'  order by ID ASC ";
				}
				
			$rs7=mysql_query($sql7) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );	
			
			while ($row7=mysql_fetch_array($rs7))

			{
		//	echo "Producto-".$row2['IDProducto']."-Talla-".$row2['TallaFinal']."---";
				if (empty($row2['TallaFinal']))
				{
				echo "<td><table><tr><td></td><td></td><td></td><td></td></tr></table></td>";
				}
				else{				
					echo "<td><table><tr><td>".$row2['Cantidad']."</td><td>".$row2['TallaFinal']."</td><td>".$row2['LargoManga']."</td><td>".$row2['Largo']."</td></tr></table></td>";		
				   }
			}	//while prenda
				
			}
		
		}
		else{
		echo "<td><table><tr><td></td><td></td><td></td><td></td></tr></table></td>";		
		}

	}

}//while empresa
}//while sucursal
echo "</tr>";

}//while funcionarios
?>

</table>
</body>
</html>