<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==15 or $_SESSION["k_rol"]==2)
{
 include 'conexion.php';
include 'm17.php';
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

<style type="text/css">
		
        .btnGuardar
            {
            background: url(/img/cambioprenda.jpg) no-repeat;
            cursor:pointer;
            border: none;
            height: 43px;
	    width: 149px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
                                  
</style>

</head>

<body>
<br>
<div align="center">

<!--
<h3>Seleccione productos para arreglo</h3>
<br>
<table align="center" bgcolor="#AAAAAA" border="0" cellpadding="0" cellspacing="0">
<tr><td>
<table align="center" border="0" cellpadding="4" cellspacing="1" width="100%">
<tr bgcolor="#ccddee" class="small">
<th bgcolor='#CCCCCC' >Seleccionar</th>
<th bgcolor='#CCCCCC'>Talla</th>
<th bgcolor='#CCCCCC'>Modelo</th>
<th bgcolor='#CCCCCC'>Descripcion</th>
</tr>

<form action="pdCD14_2.php" method="post" name="nombreform">

<?


$rutfun = $_SESSION["k_rut"];
$fechahoy=strftime( "%Y-%m-%d", time() );
$rutfun2 = $_POST["rutfun2"];
if (empty($rutfun))
{echo "no hay rut"; 

}else {

$sql="Update documento Set TipoPrenda = 'RECIBIDO' ,DespachoF = '".$fechahoy."' Where Rut ='".$rutfun."' and Ciclo != 'CERRADO' and Temporada ='3'";
mysql_query($sql);

$sql2="Update login Set rol = '16'  Where Rut ='".$rutfun."'";
mysql_query($sql2);


}
/*
$sqlt=mysql_query("select * from tallaje where RutFun='".$rutfun."'");
while($rowt=mysql_fetch_array($sqlt))
{
$i++;
echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")' onMouseOver='this.style.backgroundColor='#FF9900';this.style.cursor='hand';' onMouseOut='coloreamosout(".$i.",".$i.")'>
<td><input name='mas".$rowt['Rut']."'  id='op".$i."' type='checkbox' onclick='colorea(".$i.",".$i.")' value='".$rowt['Rut']."'></td><td>".$rowt['TallaFinal']."</td>";
	$sqlp=mysql_query("select * from prenda where ID ='".$rowt['IDProducto']."'");
	while($rowp=mysql_fetch_array($sqlp))
	{
	echo "<td>".$rowp['Modelo']."</td><td>".$rowp['Descripcion']."</td></tr>";
	}

}

*/
?>
</table></td></tr></table>
<br />
<p align="center"><b>
Si no necesita Cambios, presione guardar sin seleccionar productos
</b></p>
<input type="submit" value="GUARDAR"/>
</form>
-->
<br>
<br />
	<form name="iniciar_sesiom" method="post" action="validar_usuario.php">
    <br />
<br />

<?
$jq = "select * from login where Rut = '".$rutfun."' ";
$resi= mysql_query($jq);

if ($rww = mysql_fetch_array($resi))
{

?>
	 <table width="60%"  border="0" align="center">
     <tr><td width="57%" align="center">
     <input type="hidden" name="usuario" size="0"  readonly="" maxlength="30" value="<? echo $rww['usuario'] ;?>" />
     </td>
     </tr>

      <tr>
      <td align="center">
              <input type="hidden" name="password" size="0"  readonly="" maxlength="30" value="<? echo $rww['password'] ;?>" />
                            <input type="hidden" name="cambiousu16" size="0"  readonly="" maxlength="30" value="<? echo $rutfun ;?>" />
    </td>
     </tr>
     <tr>
      <div align="center">
            <p>&nbsp;</p>
            <p><font color="#003366" size=5> A continuaci&oacute;n se habilitar&aacute; el Proceso de Cambios,<br> en el cual podr&aacute; reemplazar las prendas que no se ajustan a su talla.</font></p>
                        <p>&nbsp;</p>
						<p>&nbsp;</p>
						<p>&nbsp;</p>
						 <input name="submit" type="submit"  class="btnGuardar" value="" />
  		        </p>
</div>

       </td>
       </tr>
      </table>
          
</form>
   <?php /*?> <p>&nbsp;</p>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <p><a href="cerrar_sesion.php">FINALIZAR</a></p><?php */?>
</div>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br>
<? }
//include 'pie.php';
?>

</body>
</html>
<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>