<?php 

 include 'conexion.php';



?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<head>
<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />

<title>Formulario</title>
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rut").mask("99999999-*");
})
</script>
<style type="text/css">
            .btnIngresa
            {
            background: url(/img/continuar.jpg) no-repeat;
            cursor:pointer;
            border: none;
            height: 30px;
	    width: 90px;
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
<br>
<tr class="modo1"><td colspan="8"><font color="#003366"><div align="center"><h3>CAMBIAR EMAIL</h3></div></td></tr>
<br />

<?php 

$rutF =  $_GET["rtF"];

		$sqlQ = "SELECT * FROM funcionarios WHERE Rut = '".$rutF."' ";
	$sqli = mysql_query($sqlQ);
		
	while($row = mysql_fetch_array($sqli))
	{
	?>
	<form action="mMail1.php" method="post">
	
	<?
	echo '<input type="hidden" name="rutF" value="'.$rutF.'">';
	?>
	
	<div align="center">
	    <table width="84%" align="center" height="75" border="00" cellpadding="00" cellspacing="00">
          <tr align="center">
            <td width="3%">&nbsp;</td>
            <td width="30%"><font color="#003366" size="2" face="Calibri">EMAIL</font></td>            
          </tr>
          <tr align="center">
            <td>&nbsp;</td>            
            <td><input name="email"   type="text" value="<? echo $row['Email']; ?>" /></td>
            <p> </p>
          </tr>
          <tr align="center">
            <td colspan="4"><p>&nbsp; </p>
                <p>
                  <input name="submit" type="submit" class="btnIngresa" value="" />
              </p></td>
          </tr>
              </table>
      </div>
	
	</form>
	
<br>
<br>
<br>
<br>

<br>
<br><br><br>
	<?	
	}  


?>