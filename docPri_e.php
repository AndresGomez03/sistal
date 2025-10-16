<? 
header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=FunOkNova.xls");
header("Pragma: no-cache");
header("Expires: 0");
   ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
</head><body>

<?
include 'conexion.php';
//include 'cabecerapd.php';
include 'cambia_fecha.php';


$emp =  $_GET["emp"];
$empresa =  $_GET["empresa"];
$despacho =  $_GET["despacho"];


//////************** consultas de tabla

	$qry=mysql_query("SELECT * FROM prenda where IDNegocio='".$emp."'  order by ID ASC");
	$t=mysql_num_rows($qry);

	$criterio = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='".$emp."'  and EstadoT='OK' and DespachoN='".$despacho."'  and Prioridad != ''";
	$txt_criterio = "";

$sql="SELECT * FROM funcionarios ".$criterio;
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );




$numeroRegistros=mysql_num_rows($res);
if($numeroRegistros<=0)
{
    echo "<div align='center'>";
    echo "<font face='verdana' size='-2'>No se encontraron resultados, busque nuevamente</font>";
    echo "</div>";
}else
{
    if(!isset($orden))
    {
       $orden="ID";
    }
    $tamPag=5000;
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
$sql="SELECT * FROM funcionarios ".$criterio." ORDER BY Sexo ASC LIMIT ".$limitInf.",".$tamPag;
$res=mysql_query($sql);

if($sexo=="")
{
//////////fin consulta con limites
$sqld=mysql_query("select * from funcionarios where DespachoN !='' and IDNegocio='".$emp."' and Prioridad != ''  order by DespachoN DESC ");

}
else{
$sqld=mysql_query("select * from funcionarios where DespachoN !='' and IDNegocio='".$emp."'  and Sexo = '" . $sexo . "'  and Prioridad != '' order by DespachoN DESC ");
}


if(mysql_affected_rows())
{ 

	if($fil=mysql_fetch_array(mysql_query($sql)))
	{		
		$ndes=$fil['DespachoN'];
		$fdes=$fil['Despacho'];
	}
	
	$numd= $ndes+1;
 	echo $fdes;
	$fdesa=cambiaNormal($fdes);	
}



//////////////
?>
<div align="center">
<h1>Envio </h1>




<?


$sql4="Select * From negocio where ID='".$emp."'";
$result4=mysql_query($sql4);


while ($row4=mysql_fetch_array($result4))
  { 
   // echo '<option value="'.$row4["ID"].'">'.$row4["RFantasia"]; 
echo '<h2>'.$row4["Nombre"].'</h2>';
  }
?>

</div>

<?
echo '<form action="DocPri_e.php?emp='.$emp.'" method="get">';

?>

<br />
<div align="center">
<table width="60%">
<tr>

<td align="center" width="20%">
</td>


<td align="center" width="20%">
</td>


<td align="center" width="20%">
</td>
</tr>
<tr>
<td colspan="3" align="center">
</td>
</tr>
</table>
</div>

<table width="100%">
<td>
</td>
<td align="right">

</td>
</table>


<?
if(isset($txt_criterio)){
}
//echo "</div>";


echo '<table align="center" bgcolor="#AAAAAA" border="0" cellpadding="0" cellspacing="0" width="90%">
';
echo "<tr><td>";

echo '<table align="center" border="0" cellpadding="4" cellspacing="1" width="100%">
		<tr bgcolor="#ccddee" class="small">' ;

echo "<th bgcolor='#CCCCCC' rowspan='2'>Prioridad</th>";
echo "<th bgcolor='#CCCCCC' rowspan='2'>Rut</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>Nombre</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>ApellidoP</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>ApellidoM</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>Base</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>Maternal</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>Empresa</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>DireccionLaboral</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>Comuna</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>Region</th>";

echo"<tr>";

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

echo "<th th bgcolor='#CCCCCC'>".$pieces[$j]."</th>";
//echo "<th th bgcolor='#CCCCCC'>".$idpieces[$j]."</th>";

}

echo"</tr>";

while ($row=mysql_fetch_array($res))
{

$i++;
$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{

$sq8="SELECT * FROM empresa where ID = '".$row9['IDEmpresa']."' ";//total funcionarios 

$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))
{

echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")' onMouseOver='this.style.backgroundColor='#FF9900';this.style.cursor='hand';' onMouseOut='coloreamosout(".$i.",".$i.")'>";

echo "<td>".$row['Prioridad']."</td> <td>".$row['Rut']."</td><td>".$row['Nombre']."</td><td>".$row['ApellidoP']."</td><td>".$row['ApellidoM']."</td><td>".$row['Sexo']."</td><td>".$row['Maternal']."</td><td>".$row8['RFantasia']."</td><td>".$row9['Direccion']."</td><td>".$row9['Comuna']."</td><td>".$row9['Region']."</td>";	



		for($i=0 ; $i < $contM ; $i++)
		{
		
		
		$sq="SELECT * FROM tallaje where RutFun='".$row['Rut']."' and IDProducto = ".$idpieces[$i]." and TallaFinal IS NOT NULL order by IDProducto ASC ";
		$rs=mysql_query($sq) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
		set_time_limit(150); 
		if(mysql_affected_rows())
		{
			while ($row2=mysql_fetch_array($rs))
			{
			if($sexo=="")
			{
				//echo"<td>SI".$idpieces[$i]."</td>";
				$sql7="SELECT * FROM prenda where ID='".$row2['IDProducto']."'   order by ID ASC ";
			}else
			{
				$sql7="SELECT * FROM prenda where ID='".$row2['IDProducto']."'  and Genero = '" . $sexo . "'   order by ID ASC ";		
			}	
				
			$rs7=mysql_query($sql7) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );	
			
			while ($row7=mysql_fetch_array($rs7))
			{
		//	echo "Producto-".$row2['IDProducto']."-Talla-".$row2['TallaFinal']."---";
				if (empty($row2['TallaFinal']))
				{
				echo "<td></td>";
				}
				else{				
					//echo "<td><table><tr><td>(".$row2['IDProducto'].")</td><td>".$row2['TallaFinal']."</td><td>L".$row2['LargoManga']."</td></tr></table></td>";		
					echo "<td><table><tr><td>(".$row2['Cantidad'].")</td>";
					echo "<td> T=".$row2['TallaFinal'].".</td>";
					if($row2['LargoManga'] =="")
					{
					echo "<td></td>";
					}else{
					echo "<td> L=".$row2['LargoManga']."</td>";
					}
					echo "</tr></table></td>";		
				   }
			}	//while prenda
				
			}
		
		}
		else{
		echo"<td></td>";		
		}
		
	    }//fin for 


		
	
	
}//while empresa
}//while sucursal

}//while funcionarios}
}/////////////
echo "</table>
	</td></tr></table>";

	 echo "<script>window.location = 'docPri.php?emp=".$emp."&empresa=".$empresa." '</script>";

?>

	
	
</body>
</html>
<br />
<br />