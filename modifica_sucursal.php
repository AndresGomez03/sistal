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
<TITLE>MODIFICA SUCURSAL</TITLE>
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

$idempresa = $_GET['idempresa'];	
	
	
$sql4="Select * From empresa where IDNegocio = '".$idNegocio."' ";
$result4=mysql_query($sql4);
	
?>
<h1>MODIFICA SUCURSAL</h1>

<FORM METHOD="GET" ACTION="modifica_sucursal.php<? echo "?emp=".$idNegocio; ?>">

<input type="hidden" name="emp" value ="<? echo $idNegocio ;?>">

<select name="idempresa"  onchange="this.form.submit();">
<option value="">Seleccionar Empresa:</option>
<?
while ($row4=mysql_fetch_array($result4))
{ 

//echo "id=". $row4["ID"]. " ide=".$idempresa ."<br />";
	if($row4["ID"] == $idempresa )
	{
		echo '<option value="'.$row4["ID"].'" selected = "true" >'.$row4["RFantasia"]; 	
	}else{
		echo '<option value="'.$row4["ID"].'">'.$row4["RFantasia"]; 
	}

  

 }
?>
</select><br>


</FORM>

<?

if($idempresa != "")
{
	
?>

<br>
<FORM METHOD="POST" ACTION="modifica_sucursal.php<? echo "?emp=".$idNegocio."&idempresa=".$idempresa; ?>">Seleccione ID de la lista 
<input type="text" name="sucursal" id="TextAreao" size="10" align="middle" style="visibility:visible;">

<INPUT TYPE="SUBMIT" name="submit" value="Enviar">
</FORM>
</div>
<!--
<hr noshade style="color:CC6666;height:1px">
-->
<?
$criterio = "where IDEmpresa = '".$idempresa."'";
$txt_criterio = "";
if ($_GET["criterio"]!=""){
   $txt_criterio = $_GET["criterio"];
   $criterio = " where  IDEmpresa = '".$idempresa."' and (Codigo like '%" . $txt_criterio . "%' or Direccion like '%" . $txt_criterio . "%' or Comuna like '%" . $txt_criterio . "%' or Region like '%" . $txt_criterio . "%' or Encargado like '%" . $txt_criterio . "%')" ;
}


$sql="SELECT * FROM sucursal ".$criterio;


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
       $orden="Codigo";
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
$sql="SELECT * FROM sucursal ".$criterio." ORDER BY ".$orden." DESC LIMIT ".$limitInf.",".$tamPag;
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
echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Codigo&criterio=".$txt_criterio."'>Codigo</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Direccion&criterio=".$txt_criterio."'>Direccion</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Comuna&criterio=".$txt_criterio."'>Comuna</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Region&criterio=".$txt_criterio."'>region</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Encargado&criterio=".$txt_criterio."'>Encargado</a></th>";



while($registro=mysql_fetch_array($res))
{
?>
   <!-- tabla de resultados -->
      <tr align="center" bgcolor="#33CCFF" onMouseOver="this.style.backgroundColor='#FF3300';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#33CCFF'"o"];" onClick="javascript:visible('<? echo $registro["Codigo"] ; ?>');">

    <td ><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? 
	
	echo $registro["Codigo"]; ?></b></font></td>


    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? 
	echo $registro["Direccion"]; ?></b></font></td>
	
	<td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? 
	echo $registro["Comuna"]; ?></b></font></td>
	
	<td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? 
	echo $registro["Region"]; ?></b></font></td>

    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? 
	
	echo $registro["Encargado"]; 	?>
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


<form action="modifica_sucursal.php<? echo "?emp=".$idNegocio."&idempresa=".$idempresa; ?>" method="get">
Buscar Sucursal:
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

$re = $_POST['sucursal'];
if(empty($re))
{
echo "<br><br><br><b>Debe Seleccionar una Sucursal</b>";
}
else 
{
$result = mysql_query("SELECT * FROM sucursal WHERE Codigo = '".$re."'");

	if ($row = mysql_fetch_array($result) ){
		
do {
echo '<form name="form1" method="post" action="modifica_sucursal2.php">';
echo "<table border = '0' bgcolor='#33CCFF'>";
echo "<tr>";
echo "<td bgcolor='#CCCCCC' colspan='3' align='center'><b>Informacion Sucursal</b></td>";
echo "</tr>";		

echo "<tr>";

echo "<td><b>Direccion</b></td>";
echo "<td><b>Comuna</b></td>";
echo "</tr>";		

echo "<tr>";
echo '<input name="codigo" type="hidden" value= "'.$row["Codigo"].'">';
echo '<td><input  type="text" name="direccion" size="40" value= "'.$row["Direccion"].'"></td>'  ;
echo '<td><input  type="text" name="comuna"  size="40"  value= "'.$row["Comuna"].'"></td> '  ;
echo "</tr> ";

echo "<tr>";
echo "<td><b>Region</b></td>";
echo "<td><b>Encargado</b></td>";
//echo "<td><b>Contacto</b></td>";
echo "</tr>";		
echo "<tr>";
echo '<td><input  type="text" name="region"  size="40"  value= "'.$row["Region"].'"></td> '  ;
echo '<td><input  type="text" name="encargado"  size="40"  value= "'.$row["Encargado"].'"></td> '  ;
echo '<input  type="hidden" name="idneg"  value= "'.$idNegocio.'"> '  ;
echo '<input  type="hidden" name="idempresa"  value= "'.$row["IDEmpresa"].'"> '  ;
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

?>	
	
<?	
}// fin if idempresa distinto de vacio
?>




<?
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