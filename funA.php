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
  if($_SESSION["k_rol"]==4)
  {   
?>

<? 
include 'conexion.php';
include 'cabecera2.php';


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
<li><a href='inicioE.php'><span>Resumen</span></a></li>
<li><a href='#'><span>Procesos</span></a>   	
       <ul>
         <li><a href='guiaManu.php'><span>Ingreso Despacho</span></a></li>
         <li><a href='ingTE.php'><span>Datos Recepción</span></a></li>
		 <li><a href='ingTF.php'><span>Ingreso Factura</span></a></li>
         <li><a href='arr.php'><span>Registro Composturas</span></a></li>
         <li><a href='#'><span>Despacho Composturas</span></a></li>
       </ul>
<li><a href='#'><span>Consultas</span></a>   	
       <ul>
         <li><a href='pdC1.php'><span>Detalle Despacho</span></a></li>
         <li><a href='pdFaARR.php'><span>Detalle Composturas</span></a></li>
         <li><a href='pdFaRF.php'><span>Por Facturar</span></a></li>
         <li><a href='pdFaTN.php'><span>Total Funcionarios</span></a></li>
       </ul>
<li><a href='mPssProv.php'><span>Cambiar Contraseña</span></a></li>
<li><a href='cerrar_sesion.php'><span>Cerrar sesion</span></a></li>




<!-- fin menu vertical desplegable -->


</td>
<td valign="top">

<div align="center"  >

<div align="center">
<font color="#003366"><div align="center"><h3>FUNCIONARIOS AUTORIZADOS</h3></div></font>
<br />


<form action="funACliente.php" method="get">
Buscar:
<input type="text" name="criterio" size="22" maxlength="150">
<input type="submit" value="Buscar">
</form>
<br />

<?


$tipoC = "ACEPTADO";
$criterio = "where  Estado like '%" . $tipoC . "%'  and IDNegocio = '$emp' ";
$txt_criterio = "";
if ($_GET["criterio"]!="")
{
$txt_criterio = $_GET["criterio"];
$criterio = " where Estado ='".$tipoC."'  and ( Rut like  '%".trim($txt_criterio)."%' or Nombre like '%".trim($txt_criterio)."%' or ApellidoP like '%".trim($txt_criterio)."%' or ApellidoM like '%".trim($txt_criterio)."%' or Email like '%".trim($txt_criterio)."%'
       )" ;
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
//$sql="SELECT * FROM funcionarios ".$criterio." ORDER BY IDSucursal DESC LIMIT ".$limitInf.",".$tamPag;
$sql="SELECT * FROM funcionarios ".$criterio." ORDER BY ".$orden." DESC LIMIT ".$limitInf.",".$tamPag;
$res=mysql_query($sql);

//////////fin consulta con limites
echo "<div align='center'>";
echo "<font face='verdana' size='-2'> Encontrados: ".$numeroRegistros." resultados<BR><BR>";
//echo "ordenados por <b>".$orden."</b>";
echo '<a href="funA1.php?emp='.$emp.'" ><strong>Enviar Tabla a Excel <img src="export_to_excel.gif" class="botonExcel" /></strong></a><br><br>';

if(isset($txt_criterio)){
}
echo "</font></div>";
echo "<table align='center' width='80%' border='1' cellspacing='1' cellpadding='0'>";
echo "<tr><td colspan='8'><hr noshade></td></tr>";


echo "<th bgcolor='#CCCCCC'><a class='ord' href='#'>Segmento</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='#'>Direccion Sucursal</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Rut&criterio=".$txt_criterio." &emp=".$emp."'>Rut</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Nombre&criterio=".$txt_criterio."&emp=".$emp."'>Nombre</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=ApellidoP&criterio=".$txt_criterio."&emp=".$emp."'>Apellido Paterno</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=ApellidoM&criterio=".$txt_criterio."&emp=".$emp."'>Apellido Materno</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Email&criterio=".$txt_criterio."&emp=".$emp."'>Email</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Estado&criterio=".$txt_criterio."&emp=".$emp."'>Estado</a></th>";

//echo "<th bgcolor='#CCCCCC'>Aceptar</th>";

//echo "<th bgcolor='#CCCCCC'>Rechazar</th>";

while($registro=mysql_fetch_array($res))
{
//**************
	$sqls = "select * from sucursal where Codigo = '".$registro['IDSucursal']."'  ";
	$rss = mysql_query($sqls);
	while($fls = mysql_fetch_array($rss))
	{	//echo $fls['Direccion']."<br>";
/////////////////////////
$sq8="SELECT * FROM negocio where ID = '".$registro['IDNegocio']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))
		
		{	
		//echo $fle['RFantasia']."<br>";
///////////////////////	
//////////////////////////////
?>
   <!-- tabla de resultados -->
      <tr bgcolor="#FFFFFF" onMouseOver="this.style.backgroundColor='#FFFFFF';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#FFFFFF'"o"];" onClick="javascript:muestra('<? echo " Funcionaria: ".$registro["Nombre"]." ".$registro["ApellidoP"]." ".$registro["ApellidoM"]."   Rut:".$registro["Rut"]." " ; ?>');">

   <!-- <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#000000"><b><? 
	//echo $registro["ID"]; ?></b></font></td>-->
<td><font size="2" face="Calibri" color="#000000"><b><? 
    echo $row8['Nombre']; ?></b></font></td>

<td><font size="2" face="Calibri" color="#000000"><b><? 
    echo $fls['Direccion']; ?></b></font></td>

    <td><font size="2" face="Calibri" color="#000000"><b><? 
	echo $registro["Rut"]; ?></b></font></td>

    <td><font size="2" face="Calibri" color="#000000"><b><? 
	
	echo $registro["Nombre"]; 	?>
	</b></font></td>
    <td><font size="2" face="Calibri" color="#000000"><b><? 
	
	echo $registro["ApellidoP"]; 	?>
	</b></font></td>
    <td><font size="2" face="Calibri" color="#000000"><b><? 

	echo $registro["ApellidoM"]; 	?>
	</b></font></td>

    <td><font size="2" face="Calibri" color="#000000"><b><? 
    echo $registro["Email"]; ?></b></font></td>

    <td><font size="2" face="Calibri" color="#000000"><b><? 
    echo $registro["Estado"]; ?></b></font></td>

<!--
    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#000000"><b>
	<form action="regPa.php" method="post">
    <input name="regA<? //echo $registro["Rut"]; ?>" type="hidden" value="<? //echo $registro["Rut"]; ?>"/>
	<input type="submit" name="submit" value="Aceptar" />
	</form>
	
	
	</b></font></td>

    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#000000"><b>
	<form action="regPr.php" method="post">
    <input name="regE<? //echo $registro["Rut"];?>" type="hidden" value="<? //echo $registro["Rut"];?>"/>
	<input type="submit" name="submit" value="Rechazar" />
	</form>
	</b></font></td>
-->
    </tr>
	
   <!-- fin tabla resultados -->
<?
			}//while empresa	
		}////while sucursal 

}//fin while
echo "</table>";
}//fin if
//////////a partir de aqui viene la paginacion
?>
    <br>
    <table border="0" cellspacing="0" cellpadding="0" align="center">
    <tr><td align="center" valign="top">
<?
    if($pagina>1)
    {
       echo "<a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".($pagina-1)."&orden=".$orden."&criterio=".$txt_criterio."&emp=".$emp."'>";
       echo "<font face='verdana' size='-2'>anterior</font>";
       echo "</a> ";
    }

    for($i=$inicio;$i<=$final;$i++)
    {
       if($i==$pagina)
       {
          echo "<font face='verdana' size='-2'><b>".$i."</b> </font>";
       }else{
          echo "<a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".$i."&orden=".$orden."&criterio=".$txt_criterio."&emp=".$emp."'>";
          echo "<font face='verdana' size='-2'>".$i."</font></a> ";
       }
    }
    if($pagina<$numPags)
   {
       echo " <a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".($pagina+1)."&orden=".$orden."&criterio=".$txt_criterio."&emp=".$emp."'>";
       echo "<font face='verdana' size='-2'>siguiente</font></a>";
   }
//////////fin de la paginacion
?>
    </td></tr>
    </table>
	</div>
<br><br><br><br><br><br><br><br>
<?
/*
if ($_POST['submit'])
{
$sql="select * from funcionarios where Estado = 'PENDIENTE'";
$res= mysql_query($sql);
while($row= mysql_fetch_array($res))
{
//echo $row['ID']."<br>";
$idelim = $_POST['regE'.$row['Rut']];
echo $idelim;
}

}
*/
//include'pie.php';

?>


</div>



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