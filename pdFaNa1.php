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
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
</head><body>

<?
include 'conexion.php';
include 'cabecerapd.php';

$qry=mysql_query("SELECT * FROM prenda where IDNegocio='1' order by ID ASC");
$t=mysql_num_rows($qry);
//////************** consultas de tabla
$criterio = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='1' and EstadoT='NA'";
$txt_criterio = "";
if ($_GET["criterio"]!="")
{
$txt_criterio = $_GET["criterio"];
$criterio = " where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='1' and EstadoT='NA' and  (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Email like '%" . $txt_criterio . "%' )" ;
}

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
    $tamPag=30;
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
$sql="SELECT * FROM funcionarios ".$criterio." ORDER BY IDSucursal DESC LIMIT ".$limitInf.",".$tamPag;
$res=mysql_query($sql);

//////////fin consulta con limites
//echo "<div align='center'>";
?>

<div align="center">
<h1>FUNCIONARIOS ACEPTADOS SOLO CON TALLAJE ANTERIOR</h1>
<h2>GRUPO BCI</h2>
<h3>Total <? echo $numeroRegistros ;?> Funcionarios con talla pendiente (No Confirmada)</h3>
<a href="pdFaNa1e.php" ><strong>Enviar Tabla a Excel <img src="export_to_excel.gif" class="botonExcel" /></strong></a>
</div>


<form action="pdFaNa1.php" method="get">
Buscar:
<input type="text" name="criterio" size="22" maxlength="150">
<input type="submit" value="Buscar">
</form>
<br />
<?
if(isset($txt_criterio)){
}
//echo "</div>";

echo "<table align='center' width='80%' border='0' cellspacing='1' cellpadding='0'>";
echo "<tr><td colspan='15'><hr noshade></td></tr>";
echo "<th bgcolor='#CCCCCC'colspan='6'>Funcionaria</th>";
echo "<th bgcolor='#CCCCCC'colspan='4'>Sucursal</th>";
echo "<th bgcolor='#CCCCCC'colspan='7'>Modelos y Tallas</th>";
echo"<tr>";
echo "<th bgcolor='#CCCCCC' ><a class='ord' href='#'>Rut</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' href='#'>Nombre</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=ApellidoP&criterio=".$txt_criterio."'>ApellidoP</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=ApellidoM&criterio=".$txt_criterio."'>ApellidoM</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Telefono&criterio=".$txt_criterio."'>Telefono</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Email&criterio=".$txt_criterio."'>Email</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Empresa&criterio=".$txt_criterio."'>Empresa</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=DireccionLaboral&criterio=".$txt_criterio."'>DireccionLaboral</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Comuna&criterio=".$txt_criterio."'>Comuna</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Region&criterio=".$txt_criterio."'>Region</a></th>";
while ($rw=mysql_fetch_array($qry))
{
echo "<th th bgcolor='#CCCCCC'>".$rw['Modelo']."</th>";
}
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
 <tr bgcolor="#33CCFF" onMouseOver="this.style.backgroundColor='#FF3300';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#33CCFF'"o"];" >

<?
echo "<td>".$row['Rut']."</td><td>".$row['Nombre']."</td><td>".$row['ApellidoP']."</td><td>".$row['ApellidoM']."</td><td>".$row['Telefono']."</td><td>".$row['Email']."</td><td>".$row8['RFantasia']."</td><td>".$row9['Direccion']."</td><td>".$row9['Comuna']."</td><td>".$row9['Region']."</td>";	

	$sq="SELECT * FROM tallaje where RutFun='".$row['Rut']."' and TallaFinal IS NOT NULL order by IDProducto ASC ";
	$rs=mysql_query($sq) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
	set_time_limit(150); 
	$tot=mysql_num_rows($rs);
	//echo "Total tallaje : ".$tot."<br>"
	while ($row2=mysql_fetch_array($rs))
	{

	$sql7="SELECT * FROM prenda where ID='".$row2['IDProducto']."'  ";
	$rs7=mysql_query($sql7) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
	while ($row7=mysql_fetch_array($rs7))
	{
//	echo "Producto-".$row2['IDProducto']."-Talla-".$row2['TallaFinal']."---";
		if (empty($row2['TallaFinal']))
		{
		echo "<td>N/C- TallaAnterior:".$row2['Talla']."</td>";
		}
		else{
		echo "<td>".$row2['TallaFinal']."</td>";
			}
	}	//while prenda
	}	//while tallaje
}//while empresa
}//while sucursal

}//while funcionarios}
}/////////////
echo "</tr></table>";

?>
  <br>
  <div align="center">
    <table border="0" cellspacing="0" cellpadding="0" align="center">
    <tr><td align="center" valign="top">
<?
    if($pagina>1)
    {
       echo "<a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".($pagina-1)."&orden=".$orden."&criterio=".$txt_criterio."'>";
       echo "<font face='verdana' size='-2'>anterior</font>";
       echo "</a> ";
    }
    for($i=$inicio;$i<=$final;$i++)
    {
       if($i==$pagina)
       {
          echo "<font face='verdana' size='-2'><b>".$i."</b> </font>";
       }else{
          echo "<a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".$i."&orden=".$orden."&criterio=".$txt_criterio."'>";
          echo "<font face='verdana' size='-2'>".$i."</font></a> ";
       }
    }
    if($pagina<$numPags)
   {
       echo " <a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".($pagina+1)."&orden=".$orden."&criterio=".$txt_criterio."'>";
       echo "<font face='verdana' size='-2'>siguiente</font></a>";
   }
//////////fin de la paginacion
?>
    </td></tr>
    </table>
	</div>
</body>
</html>
<br />
<br />
<? include'pie.php' ; ?>

<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>