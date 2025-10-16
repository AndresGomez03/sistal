<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<title>Menu Parametros</title>
<script language="javascript" src="jquery-1.3.2.min.js"></script>
<script type="text/javascript">
function mainmenu(){
$(" #nav ul ").css({display: "none"});
$(" #nav li").hover(function(){
	$(this).find('ul:first:hidden').css({visibility: "visible",display: "none"}).slideDown(400);
	},function(){
		$(this).find('ul:first').slideUp(400);
	});
}
$(document).ready(function(){
	mainmenu();
});
</script>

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

<script type="text/javascript">

function jsFunction(){
  parent.window.location.reload();
  /*
  var myselect = document.getElementById("selectOpt");
  alert(myselect.options[myselect.selectedIndex].value);
  */
}



</script>



<style type="text/css">
* { padding:0px; margin:0px; }
body { font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; color:#333333; }
#menu { background-image:url(img/menuH/nav_bg.png); background-repeat:repeat-x; height:30px; width:93%; margin:auto; padding-left:70px; }
#nav { list-style:none; }
#nav li { float:left; background-image:url(img/menuH/nav_li_bg.png); background-repeat:no-repeat; background-position:right; }
#nav li a { display:block; padding:7px 10px; text-decoration:none; color:#CCCCCC; font-weight:bold; }
#nav li a:hover { color:#FFFFFF; }
/* Submenu */
#nav ul.submenu { border:1px solid #000000; padding:5px; position:absolute; list-style:none; background-color:#333333;}
#nav ul.submenu li { float:none; background-image:none; border-bottom:1px solid #999999; width:200px;}
/* Subsubmenu */
#nav ul.subsubmenu { border:1px solid #000000; padding:5px; position:absolute; list-style:none; background-color:#333333; margin-left:150px; margin-top:-30px;}
#nav ul.subsubmenu li { float:none; background-image:none; border-bottom:1px solid #999999; min-width:200px;}

</style>
</head>
<body>

<div id="menu">
<ul id="nav">
<!--
   <li><a href="#" title="Inicio Mantencion.php"></a>
    	
		<ul class="submenu">
        		    <li><a href="ingresar_empresa.php">Ingresar Empresa</a></li>
		            <li><a href="modifica_empresa.php">Modificar Empresa</a></li>
        		    <li><a href="elimina_empresa.php">Eliminar Empresa</a></li>
		    <li><a href="#">Buscar</a>
		    	<ul class="subsubmenu">
        		    <li><a href="#">Administradores</a></li>
        		    <li><a href="#">Secretarias</a></li>
				</ul>
			</li>	
        </ul>
    </li>

   <li><a href="#">Consultas</a>
    	<ul class="submenu">
        		    <li><a href="#">Buscar Empresa</a></li>
		            <li><a href="#">Sucursal</a></li>

		    <li><a href="#">Buscar</a>
		    	<ul class="subsubmenu">
        		    <li><a href="#">Administradores</a></li>
        		    <li><a href="#">Secretarias</a></li>
				</ul>
			</li>	
        </ul>
    </li>
 -->

</ul>
</div>


 <h2>1- Seleccione orden de trabajo :</h2><br>

<select name="selectOT" id="selectOpt"  onchange="jsFunction()">
<option value="">Seleccionar Empresa:</option>
<option value="1">Corte</option>
<option value="2">Marcado</option>
<option value="3">Costura</option>
</select><br>


 <h2>1- Seleccione operacion :</h2><br>

<select name="selectOp">
<option value="">Seleccionar Empresa:</option>

<option value="">Empresa</option>
<?
while ($row4=mysql_fetch_array($result4))
{ 
  echo '<option value="'.$row4["ID"].'">'.$row4["RFantasia"]; 

  }
?>
</select><br>

<?
include 'conexion.php';

include 'cambia_fecha.php';

$qry=mysql_query("SELECT * FROM prenda where IDNegocio='1' order by ID ASC");
$t=mysql_num_rows($qry);
//////************** consultas de tabla
$criterio = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='1' and EstadoT='OK' and Despacho='' ";
$txt_criterio = "";
if ($_GET["criterio"]!="")
{
$txt_criterio = $_GET["criterio"];
$criterio = " where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='1' and EstadoT='OK'  and Despacho=''  and (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Email like '%" . $txt_criterio . "%' )" ;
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
    $tamPag=5000;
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
$sql="SELECT * FROM funcionarios ".$criterio." ORDER BY Rut ASC LIMIT ".$limitInf.",".$tamPag;
$res=mysql_query($sql);

//////////fin consulta con limites
$sqld=mysql_query("select * from funcionarios where DespachoN !='' order by DespachoN DESC ");
if(mysql_affected_rows())
{ 
	if($fil=mysql_fetch_array($sqld))
	{
	$ndes=$fil['DespachoN'];
	$fdes=$fil['Despacho'];
	}
	$numd= $ndes+1;
//	echo $fdes;
	$fdesa=cambiaNormal($fdes);	
}
else 
{
//echo $fdes;
//$fdesa=cambiaNormal($fdes);
$ndes='0';
$numd='1';
echo "<b></b>";
}
//////////////
?>
<div align="center">
<h1>CONFIRMAR PRE-DESPACHO</h1>
<h2>GRUPO SANTANDER</h2>
<h3>Total <? echo $numeroRegistros ;?> Funcionarios con talla actualizada</h3>
<a href="pdFaOk1de.php" ><strong>Enviar Tabla a Excel <img src="export_to_excel.gif" class="botonExcel" /></strong></a>
</div>
<!--
<form action="pdFaOk1d.php" method="get">
Buscar:
<input type="text" name="criterio" size="22" maxlength="150">
<input type="submit" value="Buscar">
</form>-->
<br />
<div align="center">
<table width="60%">
<tr>
<form name="form" action="pdFaOk1dgt.php" method="post">
<td align="center" width="20%">
<b>Indicar Corte: </b><select name="despachoNT">
<option selected="selected"><? echo $numd ;?></option>
<?
for ($i=1;$i<101;$i++) 
{
echo "<option>".$i."</option>";
}
?>
</select>
<br><br>
<!--<input type="submit" value="Enviar los <? echo $numeroRegistros;?> registros"/>-->***Enviar Registros***
</td>
</form>
<td align="center" width="20%"><b>Ultimo corte enviado </b><br> <b><? echo $ndes ;?></b><br><b>Enviado el:<br><? echo $fdesa;?></b>
</td>



<form action="pdFaOk1dg.php" method="post" name="nombreform">

<td align="center" width="20%">
<b>Indicar Corte: </b><select name="despachoNS">
<option selected="selected"><? echo $numd ;?></option>
<?
for ($j=1;$j<101;$j++) 
{
echo "<option>".$j."</option>";
}
?>
</select>
<br><br>
<!--<input type="submit" value="Enviar Seleccionados"/>-->***Enviar Seleccionado***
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
<!--<form action="pdFaOk1d.php" method="get">
Buscar Funcionaria:
<input type="text" name="criterio" size="22" maxlength="150">
<input type="submit" value="Buscar">
</form>-->
</td>
</table>


<?
if(isset($txt_criterio)){
}
//echo "</div>";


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
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Sexo&criterio=".$txt_criterio."'>Base</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Maternal&criterio=".$txt_criterio."'>Maternal</a></th>";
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

echo "<td align='center'><input name='mas".$row['Rut']."'  id='op".$i."' type='checkbox' onclick='colorea(".$i.",".$i.")' value='".$row['Rut']."'></td> <td>".$row['Rut']."</td><td>".$row['Nombre']."</td><td>".$row['ApellidoP']."</td><td>".$row['ApellidoM']."</td><td>".$row['Sexo']."</td><td>".$row['Maternal']."</td><td>".$row8['RFantasia']."</td><td>".$row9['Direccion']."</td><td>".$row9['Comuna']."</td><td>".$row9['Region']."</td>";	

	$sq="SELECT * FROM tallaje where RutFun='".$row['Rut']."' and TallaFinal IS NOT NULL order by IDProducto ASC ";
	$rs=mysql_query($sq) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
	set_time_limit(150); 
	$tot=mysql_num_rows($rs);
	//echo "Total tallaje : ".$tot."<br>"
	while ($row2=mysql_fetch_array($rs))
	{
            if($row2['IDProducto']==6 or $row2['IDProducto']==2 or $row2['IDProducto']==4  or $row2['IDProducto']==8){
		$sql7="SELECT * FROM prenda where ID='".$row2['IDProducto']."'  ";
		$rs7=mysql_query($sql7) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
		while ($row7=mysql_fetch_array($rs7))
		{
	//	echo "Producto-".$row2['IDProducto']."-Talla-".$row2['TallaFinal']."---";
			if (empty($row2['TallaFinal']))
			{
			echo "<td> </td>";
			}
			else{
				
				echo "<td><table><tr><td>(".$row2['Cantidad'].")</td><td>".$row2['TallaFinal']."</td><td>LM".$row2['LargoManga']."</td><td>".$row2['Largo']."</td></tr></table></td>";
					
				
			   }
			   
			   
			   
		}	//while prenda
	     }	
	     else if($row2['IDProducto']==10  or $row2['IDProducto']==8){
	     $sql7="SELECT * FROM prenda where ID='".$row2['IDProducto']."'  ";
		$rs7=mysql_query($sql7) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
		while ($row7=mysql_fetch_array($rs7))
		{
	//	echo "Producto-".$row2['IDProducto']."-Talla-".$row2['TallaFinal']."---";
			if (empty($row2['TallaFinal']))
			{
			echo "<td> </td>";
			}
			else{
				
				echo "<td><table><tr><td>(".$row2['Cantidad'].")</td><td>".$row2['TallaFinal']."</td><td>L".$row2['Largo']."</td></tr></table></td>";
				
				
				
			   }
		}	//while prenda
	     
	     
	     }else if($row2['IDProducto']==9){
	     $sql7="SELECT * FROM prenda where ID='".$row2['IDProducto']."'  ";
		$rs7=mysql_query($sql7) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
		while ($row7=mysql_fetch_array($rs7))
		{
	//	echo "Producto-".$row2['IDProducto']."-Talla-".$row2['TallaFinal']."---";
			if (empty($row2['TallaFinal']))
			{
			echo "<td> </td>";
			}
			else{
				
				echo "<td><table><tr><td>(".$row2['Cantidad'].")</td><td>".$row2['TallaFinal']."</td><td>L".$row2['Largo']."</td></tr></table></td>";
				
				
				
			   }
		}	//while prenda
	     
	     
	     }
	     
	    else if($row2['IDProducto']==35){
	     $sql7="SELECT * FROM prenda where ID='".$row2['IDProducto']."'  ";
		$rs7=mysql_query($sql7) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
		while ($row7=mysql_fetch_array($rs7))
		{
	//	echo "Producto-".$row2['IDProducto']."-Talla-".$row2['TallaFinal']."---";
			if (empty($row2['TallaFinal']))
			{
			echo "<td> </td>";
			}
			else{
				
				echo "<td><table><tr><td>(".$row2['Cantidad'].")</td><td>".$row2['TallaFinal']."</td><td>L".$row2['Largo']."</td></tr></table></td>";
				
				
				
			   }
		}	//while prenda
	     
	     
	     } 
	     
	     
	}	//while tallaje
}//while empresa
}//while sucursal

}//while funcionarios}
}/////////////
echo "</table>
	</td></tr></table>";

?>
</form>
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