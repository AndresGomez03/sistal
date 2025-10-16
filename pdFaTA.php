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
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; />
<title>SISTAL</title>
</head><body>


<script>
function popupCenter(pageURL, title, w, h) {

    var left = (screen.width / 2)  - (w / 2);
    var top  = (screen.height / 2) - (h / 2);
    var targetWin = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width='+w+', height='+h+', top='+top+', left='+left);
}
</script>

<?
include 'conexion.php';
include 'cabecera2.php';
include 'cambia_fecha.php';

$emp = $_GET["emp"];

if($emp == "")
{
$emp = $_GET["emp"];
}

//$qry=mysql_query("SELECT * FROM prenda where IDNegocio='1' order by ID ASC");
//$t=mysql_num_rows($qry);
//////************** consultas de tabla

//$criterio = "where IDNegocio='".$emp."' and IDDocumento = 1  ";
$criterio = "where IDNegocio!='' ";
$txt_criterio = "";
if ($_GET["criterio"]!="")
{

$txt_criterio = $_GET["criterio"];

$mystring = $txt_criterio;
	$findme   = ' ';
	$pos = strpos($mystring, $findme);

	if ($pos === false) 
	{
		$criterio = " where  (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Email like '%" . $txt_criterio . "%' )" ;
	} 
	else 
	{					
		$porcion = explode(" ", $txt_criterio);
					
		$criterio = " where ( Nombre like '%" . $porcion[0] . "%' and ApellidoP like '%" . $porcion[1] . "%' and ApellidoM like '%".$porcion[2]."%')" ;
		
	}

}

$sql="SELECT * FROM funcionarios ".$criterio;

//echo "".$sql."<br>";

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
       $orden="FechaTalla";
    }
    $tamPag=10000;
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

if (!empty($_GET["orden"]))
{
$sql="SELECT * FROM funcionarios ".$criterio." ORDER BY ".$_GET["orden"]." DESC LIMIT ".$limitInf.",".$tamPag;
}
else{
$sql="SELECT * FROM funcionarios ".$criterio."  LIMIT ".$limitInf.",".$tamPag;
}


$res=mysql_query($sql);

//////////fin consulta con limites
//echo "<div align='center'>";
?>
<div align="center">
<h1>TEMPORADAS ANTERIORES</h1>

<h3>Total <? echo $numeroRegistros ;?> Funcionarios con tallas</h3>

<?
echo "<a href='pdFaTAe.php?emp=".$emp."' >";
?>

<a href="pdFaTAe.php?emp='<? echo $emp;?>'" ><img src="img/excel.jpg" align="center"></a>
</div>

<form action="pdFaTA.php" method="get">

Buscar:
<input type="text" name="criterio" size="22" maxlength="200">

<? echo  "<input type='hidden' name='emp'  value='".$emp."'>" ?>

<input type="submit" value="Buscar">

</form>
<br />
<?
if(isset($txt_criterio)){
}
echo "<div align='center'>";

echo "<table align='center' width='50%' border='0' cellspacing='1' cellpadding='0'>";
echo "<tr><td colspan='4'><hr noshade></td></tr>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Rut&emp=".$emp."'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rut&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Nombre&emp=".$emp."'>Nombre</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=ApellidoP&emp=".$emp."'>ApellidoP</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=ApellidoM&emp=".$emp."'>ApellidoM</a></th>";

echo "<th><table><tr>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Guia&emp=".$emp."'>___Temporada___</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Guia&emp=".$emp."'>_FechaTalla_</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Guia&emp=".$emp."'>Cierre</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Guia&emp=".$emp."'>_FechaCierre_</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Guia&emp=".$emp."'>___Estado___</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Guia&emp=".$emp."'>_Guia_</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Guia&emp=".$emp."'>FechaGuia</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Guia&emp=".$emp."'>Voucher</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Guia&emp=".$emp."'>EmpTransp</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Guia&emp=".$emp."'>____Recepcion____</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Guia&emp=".$emp."'>FechaRecep</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Guia&emp=".$emp."'>Factura</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Guia&emp=".$emp."'>FechaFactura</a></th>";
echo "</tr></table></th>";

/*
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=EstadoT&emp=".$emp."'>Talla</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=FechaTalla&emp=".$emp."'>Fecha_Talla</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=DespachoN&emp=".$emp."'>Cierre</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Guia&emp=".$emp."'>Guia</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=FechaGuia&emp=".$emp."'>Fecha_Guia</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Estado&emp=".$emp."'>Estado</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=DespachoF&emp=".$emp."'>Fecha_Recep</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Recepcion&emp=".$emp."'>Recepcion</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Voucher&emp=".$emp."'>Voucher</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Factura&emp=".$emp."'>Factura</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=FechaFact&emp=".$emp."'>Fecha_Factura</a></th>";
*/


//echo "<th bgcolor='#CCCCCC'colspan='7'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Estado&criterio=".$txt_criterio." &emp=".$emp."'>Modelos y Tallas</a></th>";

echo"<tr>";

echo"</tr>";


while ($row=mysql_fetch_array($res))
{
//$j++;
$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{
$sq8="SELECT * FROM empresa where ID = '".$row9['IDEmpresa']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))
{
?>
<tr bgcolor="#33CCFF" onMouseOver="this.style.backgroundColor='#FF3300';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#33CCFF'"o"];"  onclick="popupCenter('tallas.php?rt=<?php echo $row['Rut']; ?>')">
<?
/*
echo "<td>".$row['Rut']."</td><td>".$row['Nombre']."</td><td>".$row['ApellidoP']."</td><td>".$row['ApellidoM']."</td><td>".$row['Sexo']."</td><td>".$row['Telefono']."</td><td>".$row['Email']."</td><td>".$row['Cargo']."</td><td>".$row8['RFantasia']."</td><td>".$row9['Direccion']."</td><td>".$row9['Comuna']."</td><td>".$row9['Region']."</td><td>".$row['EstadoT']."</td><td>".$row['FechaTalla']."</td><td>".$row['DespachoN']."</td><td>".$row['Guia']."</td><td>".$row['FechaGuia']."</td><td>".$row['Estado']."</td><td>".$row['DespachoF']."</td><td>".$row['Recepcion']."</td><td>".$row['Voucher']."</td><td>".$row['Factura']."</td><td>".$row['FechaFact']."</td>";
echo "<td>";
*/
echo "<td>".$row['Rut']."</td><td>".$row['Nombre']."</td><td>".$row['ApellidoP']."</td><td>".$row['ApellidoM']."</td><td>";

$sqdoc="SELECT documento.FechaTalla as FechaTalla, documento.DespachoN as Cierre, documento.Despacho as FechaCierre, documento.Estado as Estado, documento.Guia as Guia, documento.FechaGuia as FechaGuia, documento.Voucher as Voucher, documento.EmpTransp as EmpTransp, documento.Recepcion as Recepcion, documento.DespachoF as FechaRecep, documento.Factura as Factura, documento.FechaFactura as FechaFactura, temporada.nomTemporada as tempo  FROM documento join temporada on documento.Rut = temporada.Rut where documento.Rut = '".$row['ID']."' ";//total funcionarios 
$resdoc=mysql_query($sqdoc) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
?>
<table border='1'>
<?
while ($rowdoc=mysql_fetch_array($resdoc))
{
echo "<td width='140px'>".$rowdoc['tempo']."</td><td width='150px'>".$rowdoc['FechaTalla']."</td><td width='60px'>".$rowdoc['Cierre']."</td><td width='150px'>".$rowdoc['FechaCierre']."</td><td width='100px'>".$rowdoc['Estado']."</td><td width='60px'>".$rowdoc['Guia']."</td><td width='150px'>".$rowdoc['FechaGuia']."</td><td width='100px'>".$rowdoc['Voucher']."</td><td width='100px'>".$rowdoc['EmpTransp']."</td><td width='200px'>".$rowdoc['Recepcion']."</td><td width='150px'>".$rowdoc['FechaRecep']."</td><td width='100px'>".$rowdoc['Factura']."</td><td width='150px'>".$rowdoc['FechaFactura']."</td></tr>";
}
?>
</table>
<?
echo "</td>";
}
}//while empresa
}//while sucursal

}//while funcionarios}

echo "</tr></table>";
echo "</div>";
?>
  <br>
  <div align="center">
    <table border="0" cellspacing="0" cellpadding="0" align="center">
    <tr><td align="center" valign="top">
<?
    if($pagina>1)
    {
       echo "<a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".($pagina-1)."&orden=".$orden."&criterio=".$txt_criterio." &emp=".$emp."'>";
       echo "<font face='verdana' size='-2'>anterior</font>";
       echo "</a> ";
    }
    for($i=$inicio;$i<=$final;$i++)
    {
       if($i==$pagina)
       {
          echo "<font face='verdana' size='-2'><b>".$i."</b> </font>";
       }else{
          echo "<a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".$i."&orden=".$orden."&criterio=".$txt_criterio." &emp=".$emp."'>";
          echo "<font face='verdana' size='-2'>".$i."</font></a> ";
       }
    }
    if($pagina<$numPags)
   {
       echo " <a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".($pagina+1)."&orden=".$orden."&criterio=".$txt_criterio." &emp=".$emp."'>";
       echo "<font face='verdana' size='-2'>siguiente</font></a>";
   }
//////////fin de la paginacion
?>
    </td></tr>
    </table>
</div>
</body>
<br >


</html>
<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>