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
<td valign="top" width="237">

<!-- menu vertical desplegable -->
<div id='flyout_menu'>
<ul>

<li><a href='pdC1.php'><span>Cortes Disponibles</span></a></li>
<li><a href='pdFaINDProv.php'><span>Funcionarios</span></a>
 <ul>
	   <li><a href='pdFaINDProv.php'><span>Busqueda</span></a></li>
	   <li><a href='IngMan.php'><span>Ingreso de Tallas</span></a></li>
         <li><a href='arr.php'><span>Registro de Cambios</span></a></li>
         </ul>

<li><a href='#'><span>Procesos</span></a>   	
       <ul>
	     <li><a href='guiaManu.php'><span>Despacho Uniformes</span></a></li>
		 <li><a href='devolucionSet.php'><span>Devoluci&oacute;n Uniforme</span></a></li>
         <li><a href='ingTE.php'><span>Datos Recepci&oacute;n</span></a></li>
		 <li><a href='ingTF.php'><span>Ingreso Factura</span></a></li>
         <li><a href='guiaManuC.php'><span>Despacho Composturas</span></a></li>
		 <li><a href='ingTEC.php'><span>Datos Recepción Composturas</span></a></li>
       </ul>
<li><a href='#'><span>Consultas</span></a>   	
       <ul>
	  	 <li><a href='oc.php'><span>Curva de Tallas</span></a></li>
         <li><a href='pdC1.php'><span>Detalle Despacho</span></a></li>
		 <li><a href='pdSuc.php'><span>Funcionarios por Sucursal</span></a></li>
		 <li><a href='pdFaDE.php'><span>Uniformes Despachados</span></a></li>
		 <li><a href='pdFaEN.php'><span>Uniformes Entregados</span></a></li>
         <li><a href='pdFaRF.php'><span>Uniformes Facturados</span></a></li>
         <li><a href='pdFaARRProv.php'><span>Cambios por Funcionario</span></a></li>
		 <li><a href='pdFaARR.php'><span>Cambios por Prenda</span></a></li>
        </ul>
<li><a href='mPssProv.php'><span>Cambiar Contrase&ntilde;a</span></a></li>
<li><a href='cerrar_sesion.php'><span>Cerrar sesion</span></a></li>



<!-- fin menu vertical desplegable --></td>
<td width="1053" valign="top">

<div align="left">
<?


$emp=0;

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

echo "<font color='#003366'><div align='left'><h3>SOLICITUDES DE CAMBIOS</h3></div></font>";
echo "<br>";





?>
<form action="pdFaARR.php" method="get">
<font face="Calibri" color="#003366">Buscar:</strong></font>
<input type="text" name="criterio" size="22" maxlength="150">
<? echo  "<input type='hidden' name='emp'  value='".$emp."'>" ?>
<input type="submit" value="Buscar">
</form>
<br />

<?
echo "<a href='pdFaARRe.php?emp=".$emp."' ><strong><img src='export_to_excel.gif' class='botonExcel' /></strong></a>";

echo '<table align="center" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" width="90%">';
echo "<tr><td>";
echo '<table align="center" border="1" cellpadding="0" cellspacing="0" width="100%"><tr bgcolor="#FFFFFF" class="small">';
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Rut</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Nombre Completo</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Direccion</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Comuna</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Modelo</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Talla Recibida</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Talla Sol</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>Cant</font></th>";
echo "<th bgcolor='#CCCCCC'><font color='#003366' face='Calibri' size='+0'>F_Ingreso</font></th>";




echo"</tr>";


$sqlarr="SELECT * FROM arreglo where FechaCorte='0000-00-00' group by IDProducto , RutFun , ID order by RutFun , IDProducto , ID";
$resarr=mysql_query($sqlarr);
set_time_limit(360); 

while ( $fila = mysql_fetch_array($resarr))
{
 $i++;

	$sql="SELECT * FROM funcionarios WHERE IDNegocio='".$emp."' and Rut = '".$fila['RutFun']."' ";
	//echo "sql=".$sql."<br />";
	$res=mysql_query($sql);
	set_time_limit(150); 
	while ($row=mysql_fetch_array($res))
	{
	
		$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
		$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
		set_time_limit(150); 
		while ($row9=mysql_fetch_array($res9))
		{
					
			{
			
				$sqp="SELECT * FROM prenda where ID = '".$fila['IDProducto']."' ";//total funcionarios 
				$rowp=mysql_query($sqp) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
				set_time_limit(150); 
				while ($filap=mysql_fetch_array($rowp))
				{
				echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")' onMouseOver='this.style.backgroundColor='#ffffff';this.style.cursor='hand';' onMouseOut='coloreamosout(".$i.",".$i.")'>";
				
				echo "<input name='id".$fila['ID']."'  type='hidden' value='".$fila['ID']."'></td> ";
				
							
				echo "<td align='left'><font color='#003366'>".$row['Rut']."</font></td><td align='left'><font color='#003366'>".$row['ApellidoP']." ".$row['ApellidoM']." ".$row['Nombre']."</font></td><td align='left'><font color='#003366'>".$row9['Direccion']."</font></td><td align='left'><font color='#003366'>".$row9['Comuna']."</font></td><td align='left'><font color='#003366'>".$filap['Modelo']."</font></td><td align='left'><font color='#003366'>".$fila['TallaDespacho']."</font></td><td align='left'><font color='#003366'>".$fila['TallaArreglo']."</font></td><td align='left'><font color='#003366'>".$fila['Cantidad']."</font></td><td align='left'><font color='#003366'>".cambiaNormal($fila['FechaIngreso'])."</font></td>";

				
				
				
				}
			}//while empresa
		}//while sucursal
	}
}////////////
echo "</table>	</td></tr></table></form>";

?>

  </td></tr>
</table>
	</td>

</tr></table>
<!-- fin tabla divide pantalla-->




</body>
</html>
<br />
<br />


<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>