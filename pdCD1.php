<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1)
{
?>


<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>

<script type="text/javascript">

function preshow(){
if (document.getElementById){
document.getElementById('preload').style.visibility='visible'}
} 
</script> 

<script type="text/javascript">
function showUser(str)
{
var emp = <? echo $emp; ?>;

if (str=="")
  {
  document.getElementById("txtHint").innerHTML="";
  return;
  }
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("txtHint").innerHTML=xmlhttp.responseText;
document.getElementById('preload').style.visibility='hidden';

    }
  }
 
xmlhttp.open("GET","pdCD1_.php?q="+emp,true);
xmlhttp.send();

}
</script>

<script>
    $(document).ready(function(){
        $('#mySelect').change(function(){
            myform.submit();
        });
    });
</script>


<?  include 'cabeceradoc.php';?>
</head>

<body onload="prehide()" >


<h1 align="center">ENVIAR A DESPACHO</h1>


<?

include 'conexion.php';
<?

$NumDes =  $_POST["users"];
echo "N=".$NumDes ;
?>

$sqld=mysql_query("select distinct DespachoN  from funcionarios where DespachoN !='' and IDNegocio='1' group by DespachoN  ");

if(mysql_affected_rows())
{ 
/**********************////////
?>
<div align="center">
<form>
 <b>Seleccione Corte</b>
 


<?
echo '<form method="post" action="pdCD1.php?emp='.$emp.'" name="myform">    ';

?>
<select name="users" onchange="myform.submit();">
        <option selected="True" value="">Genero:</option>    
        <?
		while($fil=mysql_fetch_array($sqld))
		{
	//	$ndes=$fil['DespachoN'];
		echo "<option onclick='preshow()'>".$fil['DespachoN'];
		}		
	?>
 </select>
</form>


<marquee id="preload" style="visibility:hidden;background-color:#EFEFEF;height:22px;width:150px">| | | | | | | | | | | | | | | Procesando, Espere Por Favor . . . . . .</marquee> 

<?
}//fin if affected rows
?>
</div><br />

<div id="txtHint"  >

<!-- <b>Seleccione Empresa a la que pertenece</b> -->

</div>
<br />
<br /><br />
<br />

<? include'pie.php' ; ?>
</body>
</html>
<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>