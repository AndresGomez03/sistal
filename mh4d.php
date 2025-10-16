<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if( $_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4 or $_SESSION["k_rol"]==3)
{
include 'conexion.php';
include 'm4d.php';
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<head>

<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />

<title>Formulario</title>
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>

<script language="javascript">
function show_popup(id) {
    if (document.getElementById){
        obj = document.getElementById(id);
        if (obj.style.display == "none") {
            obj.style.display = "";
        }
    }
}
function hide_popup(id){
    if (document.getElementById){
        obj = document.getElementById(id);
        if (obj.style.display == ""){
            obj.style.display = "none";
        }
    }
}
</script>

<script type="text/javascript">
$(function(){
		$("#rut").mask("99999999-*");
	
})
</script>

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
            margin-left:10px;
    		
            }
                      
.Estilo3 {font-family: Calibri}
</style>

</head>
<body>
      <ul class="submenu">

        <p>&nbsp;</p>
        <p>&nbsp;</p>
		   
		      <p>&nbsp;</p>
      </ul>
<div align="center" class="Estilo3">
  <table width="80%" border="00" cellpadding="00" cellspacing="00" >
    <tr>
      <th width="28%" height="82"><font face="Calibri" size="+2"><? echo '<a href="ingF.php?emp='.$emp.'"  target="_blank">'  ?>Consulta envios a confeccion</a></font></th>
      <th width="23%" height="82"><font face="Calibri" size="+2"><? echo '<a href="IngMan.php?emp='.$emp.'"  target="_blank">'  ?>Informe despachos</a></font></th>
      <th width="23%" height="82"><font face="Calibri" size="+2"><? echo '<a href="arr.php?emp='.$emp.'" target="_blank">'  ?>Pendiente despacho</a></font></th>
      <th width="26%" height="82"><font face="Calibri" size="+2"><? echo '<a href="ingTE.php?emp='.$emp.'" target="_blank">'  ?>Pendiente por facturar</a></font></th>
      <th width="26%" height="82"><font face="Calibri" size="+2"><? echo '<a href="ingTE.php?emp='.$emp.'" target="_blank">'  ?>Respaldo facturación</a></font></th>
    </tr>
  </table>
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