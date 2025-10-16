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
include 'conexion.php';
include 'cabecerapd.php';
include 'cambia_fecha.php';

$idNegocio = $_GET['emp'];

//echo "IDN=".$idNegocio."<br />";
//////////////

?>
<div align="center">
<h1>ENVIO  A ARREGLO</h1>
<br />
<br />

<a href="arrOk_.php" ><strong>Enviar Tabla a Excel <img src="export_to_excel.gif" class="botonExcel" /></strong></a>
</div>

<br />
<div align="center">
<table width="60%">
<td>
<form action="arrOk1t.php" method="post" >
<input type="submit" value="Enviar Todos"/>
</form>
</td>
<form action="arrOk1s.php" method="post" name="nombreform">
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
</td>
</table>


<?
//echo "</div>";��
echo '<table align="center" bgcolor="#AAAAAA" border="0" cellpadding="0" cellspacing="0" width="90%">
';
echo "<tr><td>";
echo '<table align="center" border="0" cellpadding="4" cellspacing="1" width="100%">
		<tr bgcolor="#ccddee" class="small">' ;

echo "<th bgcolor='#CCCCCC' >Enviar</th>";
echo "<th bgcolor='#CCCCCC' ><a class='ord'>Rut</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Nombre</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Apellido P</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Apellido M</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Email</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Telefono</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Empresa</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Direccion</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Comuna</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Region</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Num Despacho</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Modelo</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Talla Recibida</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Talla Sol</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Tipo A</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Observacion</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Cant</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >FechaRecepcion</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >FechaEntrega</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >FechaIngreso</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >RecepcionP</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >EntregaP</a></th>";


echo"</tr>";


$sqlarr="SELECT * FROM arreglo where FechaCorte='0000-00-00' group by IDProducto , RutFun , ID order by IDProducto , RutFun , ID";
$resarr=mysql_query($sqlarr);
set_time_limit(360); 

while ( $fila = mysql_fetch_array($resarr))
{
 $i++;

	$sql="SELECT * FROM funcionarios WHERE IDNegocio='".$idNegocio."' and Rut = '".$fila['RutFun']."' ";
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
		
			$sq8="SELECT * FROM empresa where ID = '".$row9['IDEmpresa']."' ";//total funcionarios 
			$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
			set_time_limit(150); 
			while ($row8=mysql_fetch_array($res8))
			{
			
				$sqp="SELECT * FROM prenda where ID = '".$fila['IDProducto']."' ";//total funcionarios 
				$rowp=mysql_query($sqp) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
				set_time_limit(150); 
				while ($filap=mysql_fetch_array($rowp))
				{
				echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")' onMouseOver='this.style.backgroundColor='#FF9900';this.style.cursor='hand';' onMouseOut='coloreamosout(".$i.",".$i.")'>";
				
				echo "<input name='id".$fila['ID']."'  type='hidden' value='".$fila['ID']."'></td> ";
				
				echo "<td align='center'>";
				echo "<input name='mas".$fila['RutFun']."'  id='op".$i."' type='checkbox' onclick='colorea(".$i.",".$i.")' value='".$fila['RutFun']."'></td> ";
				
				echo "<input name='idp".$fila['IDProducto']."'  type='hidden' value='".$fila['IDProducto']."'></td> ";
				
				echo "<td>".$row['Rut']."</td>";
				echo "<td>".$row['Nombre']."</td>";
				echo "<td>".$row['ApellidoP']."</td>";
				echo "<td>".$row['ApellidoM']."</td>";
				echo "<td>".$row['Email']."</td>";
				echo "<td>".$row['Telefono']."</td>";
				echo "<td>".$row8['RFantasia']."</td>";
				echo "<td>".$row9['Direccion']."</td>";
				echo "<td>".$row9['Comuna']."</td>";
				echo "<td>".$row9['Region']."</td>";
				echo "<td>".$row['DespachoN']."</td>";
				echo "<td>".$filap['Modelo']."</td>";
				echo "<td>".$fila['TallaDespacho']."</td>";
				echo "<td>".$fila['TallaArreglo']."</td>";
				echo "<td>".$fila['Tipo']."</td>";
				echo "<td>".$fila['Observacion']."</td>";
				echo "<td>".$fila['Cantidad']."</td>";
				echo "<td>".cambiaNormal($fila['FechaRecepcion'])."</td>";
				echo "<td>".cambiaNormal($fila['FechaEntrega'])."</td>";
				echo "<td>".cambiaNormal($fila['FechaIngreso'])."</td>";
				echo "<td>".$fila['RecepcionP']."</td>";
				echo "<td>".$fila['EntregaP']."</td>";
				
				
				}
			}//while empresa
		}//while sucursal
	}
}////////////
echo "</table>	</td></tr></table></form>";

?>

  <br>
  <div align="center">
    <table border="0" cellspacing="0" cellpadding="0" align="center">
    <tr><td align="center" valign="top">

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