<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<META NAME="googlebot" CONTENT="noarchive,nofollow">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head><body>

<?php
include 'conexion.php';
//$sql="SELECT * FROM tallaje order by RutFun";
//$sql="SELECT * FROM tallaje where Talla ='' order by RutFun";
//$sql="SELECT * FROM tallaje where FechaModificacion ='0000-00-00' order by RutFun";
//$sql="SELECT * FROM tallaje where FechaIngreso  = FechaModificacion  order by RutFun";
$sq = "SELECT * FROM funcionarios where Estado ='PENDIENTE' order by Rut";
$rs=mysql_query($sq) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$nm=mysql_num_rows($rs);
echo "Tptal fun pend".$nm."<br>";
echo "<table align='center' width='80%' border='0' cellspacing='1' cellpadding='0'>";
echo "<th bgcolor='#CCCCCC'></th>";
echo "<th bgcolor='#CCCCCC'>Rut</th>";
echo "<th bgcolor='#CCCCCC'>Nombres</th>";
echo "<th bgcolor='#CCCCCC'>ApellidoPaterno</th>";
echo "<th bgcolor='#CCCCCC'>ApellidoMaterno</th>";
echo "<th bgcolor='#EFEFEF'>Estado</th>";
echo "<th bgcolor='#EFEFEF'>Empresa</th>";
echo "<th bgcolor='#EFEFEF'>Sucursal</th>";
echo "<th bgcolor='#EFEFEF'>Descripcion</th>";
echo "<th bgcolor='#EFEFEF'>Modelo</th>";
echo "<th bgcolor='#EFEFEF'>Talla</th>";
echo "<th bgcolor='#EFEFEF'>FechaIngreso</th>";



while ($fl=mysql_fetch_array($rs))
{
$sql="SELECT * FROM tallaje where FechaModificacion !='0000-00-00' and RutFun='".$fl['Rut']."' order by RutFun";
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
//$num=mysql_num_rows($res);

//echo" Total : ".$num ."<br>";
//echo" Total / 7 : ".round($num/7) ."<br>";

while ($fila=mysql_fetch_array($res))
{//echo"- Rut: ".$fila['RutFun']."<br>";
  $sql1="SELECT * FROM funcionarios where Rut ='".$fila['RutFun']."' ";
  $res1=mysql_query($sql1) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
  while ($fila1=mysql_fetch_array($res1))
  {//	echo" - Nombre: ".$fila1['Nombre']."<br>";
    $sql2="SELECT * FROM sucursal where Codigo = '".$fila1['IDSucursal']."' ";
	$res2=mysql_query($sql2) or die("Error en la consulta: $sql, el error es:".mysql_error());
	while ($fila2=mysql_fetch_array($res2))
	{	//echo "Suc:".$fila2['Direccion']."<br>";
	
      $sql3="SELECT * FROM empresa where ID = '".$fila2['IDEmpresa']."' ";
	  $res3=mysql_query($sql3) or die("Error en la consulta: $sql, el error es:".mysql_error());
	  while ($fila3=mysql_fetch_array($res3))
	  {

	    $sql4="SELECT * FROM prenda where ID = '".$fila['IDProducto']."' ";
		$res4=mysql_query($sql4) or die("Error en la consulta: $sql, el error es:".mysql_error());
		while ($fila4=mysql_fetch_array($res4))
		{
$i++;
?>
<tr bgcolor="#33CCFF" onMouseOver="this.style.backgroundColor='#FF3300';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#33CCFF'"o"];" >
<td align="center"><? echo $i; ?></td>
<td align="center"><? echo $fila['RutFun']; ?></td>
<td align="center"><? echo $fila1['Nombre']; ?></td>
<td align="center"><? echo $fila1['ApellidoP']; ?></td>
<td align="center"><? echo $fila1['ApellidoM']; ?></td>
<td align="center"><? echo $fila1['Estado']; ?></td>
<td align="center"><? echo $fila3['RFantasia'];?></td>
<td align="center"><? echo $fila2['Direccion'];?></td>
<td align="center"><? echo $fila4['Descripcion'];?></td>
<td align="center"><? echo $fila4['Modelo'];?></td>
<td align="center"><? echo $fila['TallaFinal'];?></td>
<td align="center"><? echo $fila['FechaModificacion'];?></td>
</tr>

<?
//echo "Rut :".$fila['RutFun']." - Nombre: ".$fila1['Rut']. "  ".$fila1['Nombre']. "  ".$fila1['ApellidoP']."  ".$fila1['ApellidoM']." - ".$fila3['RFantasia']." - ".$fila2['Direccion']." - ".$fila4['Descripcion']." ".$fila['TallaFinal']."<br>";
		}//prendas 
      }//Empresa 
  	}//Sucursal
  }//funcionarios
}//tallaje
}//funcionarios pendientes
echo "</table>";
echo $i/7;
?>

</body>
</html>
