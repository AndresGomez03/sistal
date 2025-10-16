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
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>



</head><body>

<?
$idNegocio = $_GET['emp'];
$emp = $_GET['emp']; 



$emp=0;

/*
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
*/


include 'conexion.php';
include 'cambia_fecha.php';
//include 'cambia_fecha.php';



$q=$_GET["q"]; //DespachoN

//echo  "q=".$q."<br>";

$pieces = explode(";", $q);
$ndes = $pieces[0]; 
$q = $pieces[1]; 



//$sqld=mysql_query("select * from funcionarios where DespachoN ='".$q."' and IDNegocio='1' order by DespachoN DESC ");
$sqld=mysql_query("select * from funcionarios where  IDNegocio = '".$q."' and Factura ='".$ndes."' order by Factura DESC ");

//echo "select * from funcionarios where  IDNegocio = '$q' and DespachoN ='".$ndes."' order by DespachoN DESC ";


if(mysql_affected_rows())
{ 
/**********************////////
	if($fil=mysql_fetch_array($sqld))
	{
	$ndes=$fil['Factura'];
	$fdes=$fil['FechaFact'];
	}
}

$qry=mysql_query("SELECT * FROM prenda where IDNegocio = '".$q."'  order by ID ASC");

//$qry2=mysql_query("SELECT * FROM prenda where IDNegocio='".$q."' order by Modelo ASC");

$t=mysql_num_rows($qry);
//////************** consultas de tabla
$criterio = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and Estado NOT LIKE 'DEVOLUCION' and IDNegocio = '".$q."' and Factura ='".$ndes."'  and EstadoT='OK' and Factura != '0' ";
$txt_criterio = "";
if ($_GET["criterio"]!="")
{
$txt_criterio = $_GET["criterio"];
$criterio = " where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and Estado NOT LIKE 'DEVOLUCION' and EstadoT='OK'  and Factura ='".$ndes."'  and IDNegocio = '$emp' (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Email like '%" . $txt_criterio . "%' )" ;
}

$sql="SELECT * FROM funcionarios " .$criterio;

//echo $sql;

$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros=mysql_num_rows($res);
if($numeroRegistros<=0)
{
    echo "<div align='left'>";
    echo "<font face='BCH Beta Light' color='#003366' size='+1'>No se encontraron resultados, busque nuevamente</font>";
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
<div align="left">

<h3><font color="#003366" face='BCH Beta Light'>Total <? echo $numeroRegistros ;?> Funcionarios enviados el <? echo cambiaNormal($fdes);?></font></h3>

<form action="pdF1_e.php?neg=<? echo $q . "&desp=".$ndes;?>" method="post">
<input type="hidden" name="Fact" value="<? echo $ndes;?>" />
<input type="hidden" name="emp" value="<? echo $q;?>" />
<input type="submit" value="Enviar Excel" />
</form>

<!--
<a href="#" ><strong>Enviar Tabla a Excel <img src="export_to_excel.gif" class="botonExcel" /></strong></a>
-->
</div>
<br />



<?
if(isset($txt_criterio)){
}
//echo "</div>";


echo '<table align="left" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" width="90%">';
echo "<tr><td>";
echo '<table align="center" border="1" cellpadding="0" cellspacing="0" width="100%"><tr bgcolor="#FFFFFF" class="small">';
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rut&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Nombre</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Cierre</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Guia</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Fecha Guia</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Estado</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Factura</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Fecha Factura</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Sucursal</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Direccion</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Comuna</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Recepcion</font></th>";


echo"<tr>";

echo"</tr>";



while ($row=mysql_fetch_array($res))
{

	$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";
	$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
	while ($row9=mysql_fetch_array($res9))
	{
	
		$sq8="SELECT * FROM negocio where ID = '".$row['IDNegocio']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))
		{
		?>


<?
echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")' onMouseOver='this.style.backgroundColor='#FF9900';this.style.cursor='hand';' onMouseOut='coloreamosout(".$i.",".$i.")'>";


		echo "<td>".$row['Rut']."</td><td align='left'>".$row['ApellidoP']." ".$row['ApellidoM']." ".$row['Nombre']."</td><td align='left'>&nbsp;".$row['DespachoN']."</td><td align='left'>&nbsp;".$row['Guia']."</td><td align='left'>&nbsp;".cambiaNormal($row['FechaGuia'])."</td><td align='left'>&nbsp;".$row['Estado']."</td><td align='left'>&nbsp;".$row['Factura']."</td><td align='left'>&nbsp;".cambiaNormal($row['FechaFact'])."</td><td align='left'>&nbsp;".$row9['Nombre']."</td><td align='left'>&nbsp;".$row9['Direccion']."</td><td align='left'>&nbsp;".$row9['Comuna']."</td><td align='left'>&nbsp;".$row['Recepcion']."</td>";	
		
		
			
			echo "</tr>";
			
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
<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>