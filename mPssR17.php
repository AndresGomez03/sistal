<?php 

session_start();

if(!$_SESSION) {

  session_destroy();

  header("Location: intranet.php"); }

else {

if($_SESSION["k_rol"]==3 or $_SESSION["k_rol"]==16 or $_SESSION["k_rol"]==1 or $_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4 or $_SESSION["k_rol"]==15 or $_SESSION["k_rol"]==17 )

{

 include 'conexion.php';

include 'm15.php'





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

            background: url(/img/btnGuardar.jpg) no-repeat;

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

<tr class="modo1"><td colspan="8"><font face="BCH Beta Light"  color="#003366"><div align="center"><h3>CAMBIAR NOMBRE DE USUARIO Y CONTRASE&Ntilde;A</h3>
</div></td></tr>

<br />



<?php 

if (isset($_SESSION['k_usuario'])) 

{

	$rut = $_SESSION["k_rut"];

	$usuario = $_SESSION["k_usuario"];

	$pass = $_SESSION["k_password"];

	$email = $_SESSION["k_email"];

		

	$sqli = mysql_query("SELECT * FROM login WHERE Rut = '$rut' ");

	//if ($row = mysql_fetch_array($sqli))

	//{ echo $row['RutFun']; }  

	while($row = mysql_fetch_array($sqli))

	{

	?>

	<form action="mPss1R7.php" method="post">

	

	<div align="center">
	    <table width="84%" align="center" height="75" border="00" cellpadding="00" cellspacing="00">
          <tr align="center">
            <td width="3%">&nbsp;</td>
            <td width="30%"><font color="#003366" size="2" face="BCH Beta Light">RUT</font></td>
            <td width="34%"><font color="#003366" size="2" face="BCH Beta Light">NOMBRE DE USUARIO</font></td>
            <td width="33%"><font color="#003366" size="2" face="BCH Beta Light">CONTRASE&Ntilde;A</font></td>
          </tr>
          <tr align="center">
            <td>&nbsp;</td>
            <td><input name="rutF"  readonly="" type="text" value="<? echo $row['Rut']; ?>" /></td>
            <td><input name="user"   type="text" value="<? echo $row['usuario']; ?>" /></td>
            <td><input name="pass"   type="text" value="<? echo $row['password']; ?>" /></td>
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



}//if isset usuario

//include 'pie.php';



}

else

{session_destroy();

 header("Location: intranet.php");}

}





?>