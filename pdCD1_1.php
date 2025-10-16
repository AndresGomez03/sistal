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
<script language="JavaScript" src="js/checkbox.js" type="text/javascript"></script>

<script type="text/javascript">
function seleccionar_todo(){
   for (i=0;i<document.nombreform.elements.length;i++)
      if(document.nombreform.elements[i].type == "checkbox")
         document.nombreform.elements[i].checked=1
} 


function deseleccionar_todo(){
   for (i=0;i<document.nombreform.elements.length;i++)
      if(document.nombreform.elements[i].type == "checkbox")
         document.nombreform.elements[i].checked=0
} 
</script>


</head><body>

<?
include 'cabeceradoc.php';
include 'conexion.php';
include 'cambia_fecha.php';


$q=$_POST["q"]; //DespachoN

$sqld=mysql_query("select * from funcionarios where DespachoN ='".$q."' and IDNegocio='1' order by DespachoN DESC ");
if(mysql_affected_rows())
{ 
	if($fil=mysql_fetch_array($sqld))
	{
	$ndes=$fil['DespachoN'];
	$fdes=$fil['Despacho'];
	}
}

$qry=mysql_query("SELECT * FROM prenda where IDNegocio='1' order by ID ASC");
$t=mysql_num_rows($qry);
//////************** consultas de tabla
$criterio = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='1' and EstadoT='OK'  and DespachoF != 'OK'  and DespachoF !='ENVIADO' and  DespachoN = '".$q."' ";
$txt_criterio = "";
if ($_GET["criterio"]!="")
{
$txt_criterio = $_GET["criterio"];
$criterio = " where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='1' and EstadoT='OK'  and DespachoF != 'OK'  and DespachoF !='ENVIADO' and  DespachoN = '".$q."' (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Email like '%" . $txt_criterio . "%' )" ;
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
    $tamPag=3000;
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
<h1 align="center">ENVIAR A DESPACHO</h1>
<h2 align="center">GRUPO BCI</h2><br />

<h3>Total <? echo $numeroRegistros ;?> Funcionarios enviados el <? echo cambiaNormal($fdes);?></h3>
<!--
<form action="#" method="post">
<input type="hidden" name="despachoN" value="<? echo $q;?>" />
<input type="submit" value="Enviar Excel" />
</form>-->
</div>
<br />

<div align="center">
<table width="60%">
<tr>
<form name="form" action="pdCD1_2t.php" method="post">
<td align="center" width="20%">
<input type="hidden" name="despachoNT" value="<? echo $q ;?>" />
<input type="submit" value="Enviar los <? echo $numeroRegistros;?> registros"/>
</td>
</form>

<form action="pdCD1_2.php" method="post" name="nombreform">
<input type="hidden" name="despachoNS" value="<? echo $q ;?>" />
<td align="center" width="20%">
<input type="submit" value="Enviar Seleccionados"/>
</td>
</tr>
</table>
</div>

<table width="100%">
<td>
<a href="javascript:seleccionar_todo()">Marcar todos</a> |
<a href="javascript:deseleccionar_todo()">Desmarcar todos</a>
</td>
<td align="right">
<!--<form action="pdFaOk14d.php" method="get">
Buscar Funcionaria:
<input type="text" name="criterio" size="22" maxlength="150">
<input type="submit" value="Buscar">
</form>-->
</td>
</table>


<?
if(isset($txt_criterio)){
}
echo '<table align="center" bgcolor="#AAAAAA" border="0" cellpadding="0" cellspacing="0" width="90%">
';
echo "<tr><td>";
echo '<table align="center" border="0" cellpadding="4" cellspacing="1" width="100%">
		<tr bgcolor="#ccddee" class="small">' ;


echo "<th bgcolor='#CCCCCC' rowspan='2'>Enviar</th>";
echo "<th bgcolor='#CCCCCC' rowspan='2'><a class='ord' href='#'>Rut</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='#'>Nombre</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=ApellidoP&criterio=".$txt_criterio."'>ApellidoP</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=ApellidoM&criterio=".$txt_criterio."'>ApellidoM</a></th>";
//echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Estado&criterio=".$txt_criterio."'>Estado</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Empresa&criterio=".$txt_criterio."'>Empresa</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=DireccionLaboral&criterio=".$txt_criterio."'>DireccionLaboral</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Comuna&criterio=".$txt_criterio."'>Comuna</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Region&criterio=".$txt_criterio."'>Region</a></th>";
echo "<th bgcolor='#CCCCCC'colspan='7'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Estado&criterio=".$txt_criterio."'>Modelos y Tallas</a></th>";
echo"<tr>";
while ($rw=mysql_fetch_array($qry))
{
echo "<th th bgcolor='#CCCCCC'>".$rw['Modelo']."</th>";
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


echo "<td align='center'><input name='mas".$row['Rut']."'  id='op".$i."' type='checkbox' onclick='colorea(".$i.",".$i.")' value='".$row['Rut']."'></td><td>".$row['Rut']."</td><td>".$row['Nombre']."</td><td>".$row['ApellidoP']."</td><td>".$row['ApellidoM']."</td><td>".$row8['RFantasia']."</td><td>".$row9['Direccion']."</td><td>".$row9['Comuna']."</td><td>".$row9['Region']."</td>";	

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
echo "</table>	</td></tr></table>";
echo "</form>";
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
<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>
