<?php 
session_start();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<?
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==9)
  {   
?>

<? 
include 'conexion.php';
include 'cabecera2.php';
include 'cambia_fecha.php';

?>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="css/menuBC.css" type="text/css" />
<!--[if IE 6]><style>#menu ul li.nivel1 {margin-bottom:-1px}</style><![endif]-->
<!--[if IE 7]><style>#menu ul li.nivel1 {margin-bottom:-2px}</style><![endif]-->

<!-- contenido javascript -->

<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rut").mask("99999999-*");
	
})
</script>


<!-- fin contenido javascript -->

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




</head>
<body class="body">



<?
//parametroe que se reciben del menu (la opcion de negocio como vigilatesm, mujeres , etc)
$idNegocio = $_GET['emp'];
$emp = $_GET['emp']; 

?>
<!-- tabla que divide la pantalla, para verla poner border="1" -->
<table border="0" width="100%"><tr>
<td valign="top" width="180px">

<!-- menu vertical desplegable -->
<div id='flyout_menu'>
<ul>
<li><a href='pdFaINDUnif.php'><span>Uniformes</span></a></li>
<li><a href='pdFaINDCamb.php'><span>Cambios</span></a></li>
<li><a href='cerrar_sesion.php'><span>Cerrar sesion</span></a></li>


<!-- fin menu vertical desplegable -->


</td>
<td valign="top">


<div align="center"  >

<script>
function popupCenter(pageURL, title, w, h) {

    var left = (screen.width / 2)  - (w / 2);
    var top  = (screen.height / 2) - (h / 2);
    var targetWin = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width='+w+', height='+h+', top='+top+', left='+left);
}
</script>

<?


//$qry=mysql_query("SELECT * FROM prenda where IDNegocio='1' order by ID ASC");
//$t=mysql_num_rows($qry);
//////************** consultas de tabla
$criterio = "where IDNegocio!='' and PVenta !='' ";
$txt_criterio = "";
if ($_GET["criterio"]!="")
{

$txt_criterio = $_GET["criterio"];


$criterio = " where  ( Rut like  '%".trim($txt_criterio)."%' or Nombre like '%".trim($txt_criterio)."%' or ApellidoP like '%".trim($txt_criterio)."%' or ApellidoM like '%".trim($txt_criterio)."%' or Email like '%".trim($txt_criterio)."%' or Despacho like '%".trim($txt_criterio)."%')" ;


 // $criterio = "where Estado != 'RECHAZADO' and  Estado != 'PENDIENTE'  and EstadoT = 'OK' and IDNegocio='".$emp."' ";
}

$sql="SELECT funcionarios.*, ADDDATE(Despacho, INTERVAL 30 DAY) as FechaEntrega FROM funcionarios ".$criterio;


$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros=mysql_num_rows($res);
if($numeroRegistros<=0)
{
    echo "<div align='center'>";
    echo "<font face='Calibri' size='-2'>No se encontraron resultados, busque nuevamente</font>";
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
$sql="SELECT funcionarios.*, ADDDATE(Despacho, INTERVAL 30 DAY) as FechaEntrega FROM funcionarios ".$criterio." ORDER BY ApellidoP ASC LIMIT ".$limitInf.",".$tamPag;
}
else{
$sql="SELECT funcionarios.*, ADDDATE(Despacho, INTERVAL 30 DAY) as FechaEntrega FROM funcionarios ".$criterio."  ORDER BY ApellidoP ASC LIMIT ".$limitInf.",".$tamPag;
}


$res=mysql_query($sql);

//////////fin consulta con limites
//echo "<div align='center'>";
?>
<div align="center">
<font face="Calibri" color="#003366"><div align="center"><h3>RESULTADO BUSQUEDA CAMBIOS</h3></div></font>

 <? echo $numeroRegistros ;?> <BR />
 



<br />
<form action="pdFaINDCamb.php" method="get">

  <font face="Calibri" color="#003366">Seleccione Rut, Nombre o Apellido del funcionario a consultar:</font>
    <input type="text" name="criterio" size="22" maxlength="150">
      
      <? echo  "<input type='hidden' name='emp'  value='".$emp."'>" ?>
    
      <input type="submit" value="Buscar">
    
  </div>
</form>
<br />

<?
/*
if(!isset($txt_criterio)){
echo "ISSET";
}
*/

if(!empty($_GET["criterio"]))    // si apreto el boton de busqueda
{


//echo "<a href='pdFaTNe.php?criterio=".$_GET["criterio"]."&emp=".$emp."' >";

?>
<a href="pdFaINDe.php?criterio=<? echo $_GET["criterio"];?>&emp='<? echo $emp;?>'" >
<font face="Calibri" color="#003366"><strong>Enviar Tabla a Excel <img src="export_to_excel.gif" class="botonExcel" /></strong></font></a>
</div>
<?
echo '<table align="center" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" width="90%">';
echo "<tr><td>";
echo '<table align="center" border="1" cellpadding="0" cellspacing="1" width="100%"><tr bgcolor="#ccddee" class="small">';
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='Calibri' size='+0'>Rut</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='Calibri' size='+0'>Nombres</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='Calibri' size='+0'>Segmento</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='Calibri' size='+0'>F_Cambio</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='Calibri' size='+0'>F_Envio Cambio</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='Calibri' size='+0'>Guia</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='Calibri' size='+0'>F_Despacho</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='Calibri' size='+0'>Voucher</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font face='Calibri' size='+0'>Empresa</font></th>";



echo"<tr>";
echo"</tr>";

while ($row=mysql_fetch_array($res))
{
//$j++;
$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{

$sq8="SELECT * FROM negocio where ID = '".$row['IDNegocio']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))
{
?>
  <tr bgcolor="#FFFFFF" class='tabla' id='t".$i."' ;"onMouseOver="this.style.backgroundColor='#FFFFFF';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#FFFFFF'"o"];"  onclick="popupCenter('tallas.php?rt=<?php echo $row['Rut']; ?>')">
<?

echo "<font face='Calibri' size='-1'><td>".$row['Rut']."</td><td>".$row['ApellidoP']." ".$row['ApellidoM'].", ".$row['Nombre']."</td><td>".$row8['Nombre']."</td><td>".$row['FechaCambio']."</td><td>".$row['FEnvioCambio']."</td><td>".$row['GuiaC']."</td><td>".$row['VoucherC']."</td><td>".$row['EmpTranspC']."</td></font>";	

}//while negocio
}//while sucursal
}//while funcionarios


echo "</tr></table>";
echo "</div>";

?>
  <br>
  <div align="center">
    <table border="0" cellspacing="0" cellpadding="0" align="center">
    <tr><td align="center" valign="top">
<?
//////////paginacion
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

<?




}// fin si se apreto el boton de busqueda


}//si registros es mayor a 0


?>

</td>

</tr></table>
<!-- fin tabla divide pantalla-->




</body>
</html>


<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>