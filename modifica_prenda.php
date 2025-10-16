<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2)
  {
include ('m1.php');
?>
<HTML>
<HEAD>
<TITLE>MODIFICA PRENDA</TITLE>
</HEAD>
<BODY>

<table width="79%"  height="730" border="0" > <td valign="top"> 

<div align="center">
<script type="text/javascript">
        function visible(valor) 
        {
            document.getElementById("TextAreao").style.visibility = "visible"
            document.getElementById("TextAreao").value = valor ;
        }
</script>
<?
 
   include ('conexion.php');
    include 'cambia_fecha.php';
	
	$idNegocio = $_GET['emp']; 
	
?>
<h1>MODIFICA PRENDA</h1>
<br>
<FORM METHOD="POST" ACTION="modifica_prenda.php<? echo "?emp=".$idNegocio ;?>">Seleccione ID de la lista 
<input type="text" name="prenda" id="TextAreao" size="10" align="middle" style="visibility:visible;">

<INPUT TYPE="SUBMIT" name="submit" value="Enviar">
</FORM>
</div>
<!--
<hr noshade style="color:CC6666;height:1px">
-->
<?
$criterio = "where IDNegocio = ".$idNegocio."";
$txt_criterio = "";
if ($_GET["criterio"]!=""){
   $txt_criterio = $_GET["criterio"];
   $criterio = " where IDNegocio = ".$idNegocio." and ID like '%" . $txt_criterio . "%' or Modelo like '%" . $txt_criterio . "%' or Descripcion like '%" . $txt_criterio . "%' or Temporada like '%" . $txt_criterio . "%' or Tipo like '%" . $txt_criterio . "%'" ;
}


$sql="SELECT * FROM prenda ".$criterio;
$res=mysql_query($sql)or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros=mysql_num_rows($res);
if($numeroRegistros<=0)
{
    echo "<div align='center'>";
    echo "<font face='verdana' size='-2'>No se encontraron resultados, busque nuevamente</font>";
    echo "</div>";
}else{
    //////////elementos para el orden
    if(!isset($orden))
    {
       $orden="ID";
    }
    //////////fin elementos de orden

    //////////calculo de elementos necesarios para paginacion
    //tamaño de la pagina
    $tamPag=10;

    //pagina actual si no esta definida y limites
    if(!isset($_GET["pagina"]))
    {
       $pagina=1;
       $inicio=1;
       $final=$tamPag;
    }else{
       $pagina = $_GET["pagina"];
    }
    //calculo del limite inferior
    $limitInf=($pagina-1)*$tamPag;

    //calculo del numero de paginas
    $numPags=ceil($numeroRegistros/$tamPag);
    if(!isset($pagina))
    {
       $pagina=1;
       $inicio=1;
       $final=$tamPag;
    }else{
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

//////////fin de dicho calculo

//////////creacion de la consulta con limites
$sql="SELECT * FROM prenda ".$criterio." ORDER BY ".$orden." DESC LIMIT ".$limitInf.",".$tamPag;
$res=mysql_query($sql);

//////////fin consulta con limites
echo "<div align='center'>";
echo "<font face='verdana' size='-2'> Encontrados <b> ".$numeroRegistros."</b> resultados, ";
echo "ordenados por <b>".$orden."</b>";


if(isset($txt_criterio)){

}
echo "</font>";
echo "<table align='center' width='80%' border='0' cellspacing='1' cellpadding='0'>";
echo "<tr><td colspan='5'><hr noshade></td></tr>";
echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Modelo&criterio=".$txt_criterio."'>Modelo</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Descripcion&criterio=".$txt_criterio."'>Descripcion</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Cantidad&criterio=".$txt_criterio."'>Cantidad</a></th>";



while($registro=mysql_fetch_array($res))
{
?>
   <!-- tabla de resultados -->
      <tr align="center" bgcolor="#33CCFF" onMouseOver="this.style.backgroundColor='#FF3300';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#33CCFF'"o"];" onClick="javascript:visible('<? echo $registro["ID"] ; ?>');">

    <td ><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? 
	
	echo $registro["Modelo"]; ?></b></font></td>


    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? 
	echo $registro["Descripcion"]; ?></b></font></td>

    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? 
	
	echo $registro["Cantidad"]; 	?>
	</b></font></td>
   
	
	

    </tr>
	
   <!-- fin tabla resultados -->
<?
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
    </table></div>


<div align="center">
<form action="modifica_prenda1.php" method="get">
Buscar Modelo:
<input type="text" name="criterio" size="22" maxlength="150">
<input type="submit" value="Buscar">
</form>
</div><br>

<hr noshade style="color:33CCFF;height:1px">
<br>
<div align="center">

<?php 

if($_POST['submit'])
{

$re = $_POST['prenda'];
if(empty($re))
{
echo "<br><br><br><b>Debe Seleccionar un Modelo</b>";
}
else 
{
$result = mysql_query("SELECT * FROM prenda WHERE ID like '%$re%'");

	if ($row = mysql_fetch_array($result) ){
		
do {
echo '<form name="form1" method="post" action="modifica_prenda2.php?emp='.$idNegocio.'">';
echo "<table border = '0' bgcolor='#33CCFF'>";
echo "<tr>";
echo "<td bgcolor='#CCCCCC' colspan='3' align='center'><b>Informacion Modelo</b></td>";
echo "</tr>";		

echo "<tr>";
echo "<td><b>Modelo</b></td>";
echo "<td><b>Descripcion</b></td>";
echo "<td><b>Cantidad</b></td>";
echo "</tr>";		

echo "<tr>";
echo '<td><input name="modelo" type="text" value= '.$row["Modelo"].'></td>';
echo '<td><input name="descripcion" type="text" value= '.$row["Descripcion"].'>';
echo '<td><input  type="text" name="cantidad"  value= '.$row["Cantidad"].'></td> '  ;
echo '<td><input  type="hidden" name="idP"  value= '.$row["ID"].'></td> '  ;
echo "</tr> ";

echo "<tr>";
echo "<td><b>PrecioVenta</b></td>";
echo "<td><b>Temporada</b></td>";
echo "<td><b>Tipo</b></td>";
echo "<td><b>Genero</b></td>";
echo "<td><b>Ubicacion</b></td>";

echo "</tr>";		
echo "<tr>";
echo '<td><input  type="text" name="precioventa"  value= '.$row["PrecioVtaCliente"].'></td> '  ;
echo '<td><input  type="text" name="temporada"  value= '.$row["Temporada"].'></td> '  ;
echo '<td><input  type="text" name="tipo"  value= '.$row["Tipo"].'></td> '  ;
echo '<td><input  type="text" name="genero"  value= '.$row["Genero"].'></td> '  ;
echo '<td><input  type="text" name="ubicacion"  value= '.$row["Ubicacion"].'></td> '  ;

echo "</tr> ";

echo "<tr>";
echo '<td colspan="3" align="center"><input type="submit" name="Submit" value="Enviar"></td>';
echo "</tr> ";
echo '</table>';
echo '</form>';
}
while ($row = mysql_fetch_array($result) );
} 
	else {
echo "¡ La base de datos está vacia !";
}
}

}

}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>
</td></table>
</div>
</BODY>
</HTML> 