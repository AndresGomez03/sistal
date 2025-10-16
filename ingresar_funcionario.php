<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2)
  {
?>

<? include ('m1.php'); ?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rut").mask("99999999-*");
	
})
</script>

<TITLE>INGRESAR FUNCIONARIO</TITLE>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<div align="center"  >

<form id="form1" name="form1" method="post" action="ingresar_funcionario1.php">
  <label>
  <div align="center">

    <h1 align="center" class="Estilo2">FORMULARIO DE INGRESO DE USUARIO </h1>
	
       NOMBRE USUARIO   <br>  
        <input name="txtUsuario" type="text" >
		<br>

	PASSWORD    <br>
  <input name="txtPass" type="text" >
  <br>
  </p>
    <div align="center">
    <p>

      ROL
        <select name="listRol">
          <option>1</option>
          <option>2</option>
          <option>3</option>
           <option>4</option>
        </select> <br>
		<table>
<tr><td>
        1: Administrador 
		
</tr></td>
<tr><td>		
		 2: Cliente
</tr></td>
<tr><td>		 
		 3: Funcionarios
</tr></td>
<tr><td>		 
		 4: Encargado
</tr></td>
</table>		 
</p>
<p>Rut<br>
<input name="rut"  id="rut" type="text" >

    <p>NOMBRE    <br>
        <input name="txtNombres" type="text" >
        <br>
    APELLIDO PATERNO   <br>
  <input name="txtApellidoP" type="text"  >
      <br>
	APELLIDO MATERNO    <br>
  <input name="txtApellidoM" type="text" >
  <br>
	
EMAIL    <br>
  <input name="txtEmail" type="text" >   <br>

CARGO <br> <input name="cargo" type="text" >
  <br>
  

  </p>
    </div>
  </label>

  <p>
    <label>

        <input name="enviar" type="submit"  id="enviar" value="Enviar">

    </label>
  </p>
</form>
   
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
