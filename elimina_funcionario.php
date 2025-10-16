<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2)
  {
?>

<?  include ('m1.php'); ?>

<HTML>
<HEAD>
<TITLE>ELIMINA EMPRESA</TITLE>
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
?>
<h1>ELIMINAR FUNCIONARIO</h1>

<FORM METHOD="POST" ACTION="elimina_funcionario1.php">Seleccione ID de la lista 
<input type="text" name="funcionarios" id="TextAreao" size="10" align="middle" style="visibility:visible;">

<INPUT TYPE="SUBMIT" value="Eliminar">
</FORM>
</div>

<?

$emp = $_GET['emp'];

$criterio = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='".$emp."' ";
$txt_criterio = "";
if ($_GET["criterio"]!=""){
   $txt_criterio = $_GET["criterio"];
   $criterio = " where  Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='".$emp."' (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%')" ;
}



$sql="SELECT * FROM funcionarios ".$criterio;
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
$sql="SELECT * FROM funcionarios ".$criterio." ORDER BY ".$orden." DESC LIMIT ".$limitInf.",".$tamPag;
$res=mysql_query($sql);

//////////fin consulta con limites
echo "<div align='center'>";
echo "<font face='verdana' size='-2'> Encontrados ".$numeroRegistros." resultados";
echo "ordenados por <b>".$orden."</b>";


if(isset($txt_criterio)){

}
echo "</font></div>";
echo "<table align='center' width='80%' border='0' cellspacing='1' cellpadding='0'>";
echo "<tr><td colspan='5'><hr noshade></td></tr>";
echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=ID&criterio=".$txt_criterio."'>ID</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Rut&criterio=".$txt_criterio."'>Rut</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Nombre&criterio=".$txt_criterio."'>Nombre</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=ApellidoP&criterio=".$txt_criterio."'>ApellidoP</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=ApellidoM&criterio=".$txt_criterio."'>ApellidoM</a></th>";

echo "<th bgcolor='#CCCCCC'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Sexo&criterio=".$txt_criterio."'>Sexo</a></th>";


while($registro=mysql_fetch_array($res))
{
?>
   <!-- tabla de resultados -->
      <tr bgcolor="#33CCFF" onMouseOver="this.style.backgroundColor='#FF3300';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#33CCFF'"o"];" onClick="javascript:visible('<? 
	echo $registro["ID"] ; ?>');">

    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? 
	
	echo $registro["ID"]; ?></b></font></td>


    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? 
	echo $registro["Rut"]; ?></b></font></td>

    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? 
	
	echo $registro["Nombre"]; 	?>
	</b></font></td>
    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? 
	
	echo $registro["ApellidoP"]; 	?>
	</b></font></td>
    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? 

	echo $registro["ApellidoM"]; 	?>
	</b></font></td>
    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif" color="#FFFF33"><b><? 

    echo $registro["Sexo"]; 	?>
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
    </table>
<hr noshade style="color:33CCFF;height:1px">

<div align="center">
<form action="elimina_funcionario.php" method="get">
Buscar:
<input type="text" name="criterio" size="22" maxlength="150">
<input type="submit" value="Buscar">
</form>
</div>

 <?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>
</td></table>

</BODY>
</HTML> 