<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1)
{
?>
<html>
<head>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<script type="text/javascript">
function showUser(str)
{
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
	

    }
  }
xmlhttp.open("GET","pdEmp1.php?q="+str,true);
xmlhttp.send();

/* document.body.innerHTML="";   */

}
</script>

<script type="text/javascript">
function limpia()
{
 document.body.innerHTML="";   
 }
</script>

</head>
<body>

<?
include 'conexion.php';
include 'cabecerapd.php';

$neg =  $_GET["neg"];

$sql="Select * From empresa where IDNegocio = ".$neg." ";

$result=mysql_query($sql);
?>
<div align="center">
<h3>Seleccionar Empresa </h3>
<form>
<select name="users" onChange="showUser(this.value)">
<option value="">Seleccione Empresa:</option>
<?
while ($row=mysql_fetch_array($result))
{   echo '<option value="'.$row["ID"].'">'.$row["RFantasia"];   }
?>
</select>
</form>
</div>
<br>
<div id="txtHint">

</div>

</body>
</html> 
<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>