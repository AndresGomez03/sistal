<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==3)
{
 include 'conexion.php';
?>
<html>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<head>
<link href="css/tblAm.css" rel="stylesheet" type="text/css"   />
<title>Area Usuario</title>
</head>
<body>

<a href="cerrar_sesion.php" class="Estilo5">Cerrar Sesión</a><br><br>
<br>


<?php 
	if (isset($_SESSION['k_usuario'])) 
	{
		$rut = $_SESSION["k_rut"];
		$sql7 = mysql_query("SELECT * FROM tallaje WHERE 	RutFun = '$rut'");
			while ($fila7 = mysql_fetch_array($sql7))
			{
			$idpre = $fila7['IDProducto'];
			echo "Talla:".$fila7['Talla']."<br>";
			echo "Cantidad:".$fila7['Cantidad']."<br>";
			echo "IDFuncionaria:".$fila7['IDFuncionaria']."<br>";			
			echo "IDProducto :".$fila7['IDProducto']."<br>";			
			
				$sq9 = mysql_query("SELECT * FROM prenda WHERE ID= '$idpre'");
				$numeroRegistros=mysql_num_rows($sq9);
				echo "  ".$numeroRegistros."  ";
/*				
				while ($fil9 = mysql_fetch_array($sq9))
					{
					echo "Modelo:".$fil9['Modelo']."<br>";
					echo "Descripcion:".$fil9['Descripcion']."<br><br>";
					}
*/
			}//Fin while  

////
			?>
<table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla">
<tr class="modo3">
<td colspan="4">LOGIN</td>
</tr>
<tr class="modo1">
<td>Nombre Usuario</td>
<td>Password </td>
<td>Rut</td>
<td>Cargo</td>
</tr>
<tr class="modo2">
<td><input name="usuario" type="text"  value="<? echo $_SESSION["k_usuario"];?>"></td>
<td><input name="pass" type="text"  value="<? echo $_SESSION["k_password"];?>"> </td>
<td><input name="rutL" type="text"  value="<? echo $_SESSION["k_rut"];?>"></td>
<td><input name="cargoL" type="text"  value="<? echo $_SESSION["k_cargo"];?>"></td>
</tr>
<tr class="modo1">
<td>Nombres</td>
<td>Apellido Paterno</td>
<td>Apellido Materno</td>
<td>Email</td>
</tr>
<tr class="modo2">
<td><input name="nomL" type="text"  value="<? echo $_SESSION["k_nombres"];?>"></td>
<td><input name="appL" type="text"  value="<? echo $_SESSION["k_apellidoP"];?>"></td>
<td><input name="apmL" type="text"  value="<? echo $_SESSION["k_apellidoM"];?>"></td>
<td><input name="mailL" type="text"  value="<? echo $_SESSION["k_email"];?>"></td>
</tr>
</table>

	   <?
	   
	$sql = mysql_query("SELECT * FROM funcionarios WHERE Rut = '$rut'");
	while ($fila = mysql_fetch_array($sql))
	{
	$idsuc = $fila['IDSucursal'];
//		echo "ID:". $fila['ID']."<br>";
//		echo "IDSucursal:".$fila['IDSucursal']."<br>";
//	echo "Sexo:".$fila['Sexo']."<br>";
	?>



<table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla">
<tr class="modo3">
<td colspan="4">FUNCIONARIA</td>
</tr>
<tr class="modo1">
<td>Rut</td>
<td>Nombres</td>
<td>Apellido Paterno</td>
<td>Apellido Paterno</td>
</tr>
<tr class="modo2">
<td><input name="rutF" type="text"  value="<? echo $fila['Rut'];?>"></td>
<td><input name="nomF" type="text"  value="<? echo $fila['Nombre'];?>"></td>
<td><input name="appF" type="text"  value="<? echo $fila['ApellidoP'];?>"></td>
<td><input name="appM" type="text"  value="<? echo $fila['ApellidoM'];?>"></td>
</tr>

<tr class="modo1">
<td>Cargo</td>
<td>Email</td>
<td>Telefono</td>
<td>Celular</td>

</tr>
<tr class="modo2">
<td><input name="cargoF" type="text"  value="<? echo $fila['Cargo'];?>"></td>
<td><input name="mailF" type="text"  value="<? echo $fila['Email'];?>"></td>
<td><input name="fonoF" type="text"  value="<? echo $fila['Telefono'];?>"></td>
<td><input name="celuF" type="text"  value="<? echo $fila['Celular'];?>"></td>
</tr>

<tr class="modo1">
<td>Altura</td>
<td>Busto</td>
<td>Cadera</td>
<td>Cintura</td>

</tr>
<tr class="modo2">
<td><select name="altura">
<option value="<? echo $fila['Altura'];?>"></option>
<option>1.50</option>
<option>1.51</option>
<option>1.52</option>
<option>1.53</option>
<option>1.54</option>
<option>1.55</option>
<option>1.56</option>
<option>1.57</option>
<option>1.58</option>
<option>1.59</option>
<option>1.60</option>
<option>1.61</option>
<option>1.62</option>
<option>1.63</option>
<option>1.64</option>
<option>1.65</option>
<option>1.66</option>
<option>1.67</option>
<option>1.68</option>
<option>1.69</option>
<option>1.70</option>
<option>1.71</option>
<option>1.72</option>
<option>1.73</option>
<option>1.74</option>
<option>1.75</option>
<option>1.76</option>
<option>1.77</option>
<option>1.78</option>
<option>1.79</option>
<option>1.80</option>
<option>1.81</option>
<option>1.82</option>
<option>1.83</option>
<option>1.84</option>
<option>1.85</option>
<option>1.86</option>
<option>1.87</option>
<option>1.88</option>
<option>1.89</option>
<option>1.90</option>
<option>1.91</option>
<option>1.92</option>
<option>1.93</option>
<option>1.94</option>
<option>1.95</option>
<option>1.96</option>
<option>1.97</option>
<option>1.98</option>
<option>1.99</option>
<option>2.00</option>
<option>2.01</option>
<option>2.02</option>
<option>2.03</option>
<option>2.04</option>
<option>2.05</option>
<option>2.06</option>
<option>2.07</option>
<option>2.08</option>
<option>2.09</option>
<option>2.10</option>
</select></td>
<td>
<?
echo '<select name="busto">';
echo '<option value"'.$fila['Busto'].'">';
for ($i = 50; $i <= 300; $i++) 
{echo '<option>'.$i;}
echo '</select>';
?>
</td>
<td><?
echo '<select name="cadera">';
echo '<option value"'.$fila['Cadera'].'">';
for ($j = 50; $j <= 300; $j++) 
{echo '<option>'.$j;}
echo '</select>';
?></td>
<td><?
echo '<select name="cintura">';
echo '<option value"'.$fila['Cintura'].'">';
for ($k = 50; $k <= 300; $k++) 
{echo '<option>'.$k;}
echo '</select>';
?></td>
</tr>

<tr class="modo1">
<td>LargoManga</td>
<td>TallaPromedio</td>
<td>DireccionDespacho</td>
<td></td>
</tr>
<tr class="modo2">
<td><?
echo '<select name="manga">';
echo '<option value"'.$fila['Manga'].'">';
for ($l = 50; $l <= 300; $l++) 
{echo '<option>'.$l;}
echo '</select>';
?></td>
<td><input name="txtPass" type="text"  value="<? echo $fila['TallaPromedio'];?>"></td>
<td><input name="txtPass" type="text"  value="<? echo $fila['DireccionDespacho'];?>"></td>
<td></td>
</tr>
</table>
				
	<?
		$sql2 = mysql_query("SELECT * FROM sucursal WHERE Codigo = '$idsuc'");
		while ($fila2 = mysql_fetch_array($sql2))
		{
		$idemp = $fila2['IDEmpresa'];
		?>
		
		<table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla">
<tr class="modo3">
<td colspan="4">SUCURSAL</td>
</tr>
<tr class="modo1">
<td>Direccion</td>
<td>Comuna</td>
<td>Region</td>
</tr>
<tr class="modo2">
<td><input name="txtPass" type="text"  value="<? echo $fila2['Direccion'];?>"></td>
<td><input name="txtPass" type="text"  value="<? echo $fila2['Comuna'];?>"></td>
<td><input name="txtPass" type="text"  value="<? echo $fila2['Region'];?>"></td>

</tr>

<tr class="modo1">
<td>Encargado</td>
<td>Telefono</td>
<td>Email</td>
</tr>
<tr class="modo2">
<td><input name="txtPass" type="text"  value="<? echo $fila2['Encargado'];?>"></td>
<td><input name="txtPass" type="text"  value="<? echo $fila2['Telefono'];?>"></td>
<td><input name="txtPass" type="text"  value="<? echo $fila2['Email'];?>"></td>
</tr>

</table>
		
		<?
		/*
		echo "<br><br><br>Tabla Sucursal:<br><br>";
		echo "ID:". $fila2['ID']."<br>";
		echo "Codigo:". $fila2['Codigo']."<br>";
		echo "IDEmpresa:".$fila2['IDEmpresa']."<br>";
		echo "Nombre:".$fila2['Nombre']."<br>";
		echo "Comuna:".$fila2['Comuna']."<br>";
		echo "Region:".$fila2['Region']."<br>";
		echo "Direccion:".$fila2['Direccion']."<br>";
		echo "Telefono:".$fila2['Telefono']."<br>";
		echo "Email:".$fila2['Email']."<br>";
		echo "Encargado:".$fila2['Encargado']."<br>"; */

			$sql3 = mysql_query("SELECT * FROM empresa WHERE ID = '$idemp'");
			while ($fila3 = mysql_fetch_array($sql3))
			{
			?>
			
		<table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla">
<tr class="modo3">
<td colspan="4">EMPRESA</td>
<tr class="modo1">
<td>RazonSocial</td>
<td>RazonFantasia</td>
<td>Email</td>
</tr>
<tr class="modo2">
<td><input name="txtPass" type="text"  value="<? echo $fila3['RSocial'];?>"></td>
<td><input name="txtPass" type="text"  value="<? echo $fila2['RFantasia'];?>"></td>
<td><input name="txtPass" type="text"  value="<? echo $fila2['Email'];?>"></td>
</tr>

</tr>
<tr class="modo1">
<td>Direccion</td>
<td>Comuna</td>
<td>Region</td>
</tr>
<tr class="modo2">
<td><input name="txtPass" type="text"  value="<? echo $fila3['Direccion'];?>"></td>
<td><input name="txtPass" type="text"  value="<? echo $fila3['Comuna'];?>"></td>
<td><input name="txtPass" type="text"  value="<? echo $fila3['Region'];?>"></td>

</tr>


</table>
			
			<?
				/*		
			echo "<br><br><br>Tabla Empresa:<br><br>";
			echo "ID:". $fila3['ID']."<br>";
			echo "Rut:".$fila2['Rut']."<br>";
			echo "RSocial:".$fila3['RSocial']."<br>";
			echo "RFantasia:".$fila3['RFantasia']."<br>";
			echo "Nombre:".$fila3['Nombre']."<br>";
			echo "Giro:".$fila3['Giro']."<br>";
			echo "Direccion:".$fila3['Direccion']."<br>";
			echo "Telefono:".$fila3['Telefono']."<br>";
			echo "Email:".$fila3['EmailFactE']."<br>";
			echo "Encargado:".$fila3['Encargado']."<br>";
			echo "NumeroOC:".$fila3['NumeroOC']."<br>";
			echo "FechaOC:".$fila3['FechaOC']."<br>";			
			*/
			
			}//Fin while  Tabla Empresa

		}//Fin while  Tabla Sucursal
	
	}//Fin while  Tabla funcionarios
	
	}	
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
