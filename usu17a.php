<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==15 or $_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==16 or $_SESSION["k_rol"]==17 or $_SESSION["k_rol"]==10)
{
 include 'conexion.php';
include 'cabecera2.php';


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Tallas</title>

<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />
<style type="text/css">
            .btnIngresa
            {
            background: url(/img/continuar.png) no-repeat;
            cursor:pointer;
            border: none;
            height: 24px;
	    width: 73px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
             
            
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:25px;
    		
            }
                      
</style>



</head>

<body class="body">
<br>
<div align="center">


<?

$rutfun = $_SESSION["k_rut"];
$fechahoy=strftime( "%Y-%m-%d", time() );
$rutfun2 = $_POST["rutfun2"];


if (empty($rutfun))
{
	echo "no hay rut"; 
}
else 
{

$sql="Update documento Set PVenta = 'CAMBIO RECIBIDO', DespachoFF = '".$fechahoy."', Ciclo = 'CERRADO' Where Rut ='".$rutfun."' and Ciclo != 'CERRADO' and Temporada ='3'";
//echo "CONSULTA:".$sql."<br>";
mysql_query($sql);

//cambiar a rol 3 o 12 dependiendo de la temporada
$sql2="Update login Set rol = '3'  Where Rut ='".$rutfun."'";
mysql_query($sql2);



}

?>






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
	 <table width="60%"  border="00" align="center">
     <tr><td width="57%" align="center">
     <input type="hidden" name="usuario" size="0"  readonly="" maxlength="30" value="<? echo $rww['usuario'] ;?>" />
     </td>
     </tr>

      <tr>
      <td align="center">
              <input type="hidden" name="password" size="0"  readonly="" maxlength="30" value="<? echo $rww['password'] ;?>" />
                            <input type="hidden" name="cambiousu6" size="0"  readonly="" maxlength="30" value="<? echo $rutfun ;?>" />
    </td>
     </tr>
     <tr>
      <div align="center">
            <p>&nbsp;</p>
            <p><font color="#003366" size=5>  Gracias por confirmar la recepción de tu uniforme.<br><br> Recuerda que su uso es obligatorio. </font></p>
                        <p>&nbsp;</p> 
						<p>&nbsp;</p>
						
</div>
          <?php /*?><input  name="submit" type="submit"  value="Para cambiar la talla de uno o m&aacute;s productos recibidos, pinchar AQUI   " /><?php */?>
       </td>
       </tr>
      </table>
          
</form>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <p align="center"><a href="usu17b.php"><img src="img/finalizar.jpg" border = "00" width="149" height="43"></a></p>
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