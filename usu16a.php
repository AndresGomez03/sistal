<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==16 or $_SESSION["k_rol"]==1 )
{
 include 'conexion.php';
include 'm16.php'
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />



<style type="text/css">
<!--
.Estilo2 {font-size: 12px}
-->
</style>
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
		.combo
		{
		 width: 70px;
		}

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
             
            .btnGuardar
            {
            background: url(/img/btnGuardar.jpg) no-repeat;
            cursor:pointer;
            border: none;
            height: 45px;
	    width: 130px;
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
<p>
  <?php 
$genero1="";

if (isset($_SESSION['k_usuario'])) 
{
$rut = $_SESSION["k_rut"];

$sqli = mysql_query("SELECT * FROM documento WHERE Rut = '$rut' and Temporada ='3' and TipoPrenda = 'RECHAZADO' ");
  if(mysql_affected_rows())
  { echo "<br><br><br><center><h1>NO TIENE PERMISOS</h1></center>";} 
  else 
  {
  //echo "<center>No se pudo Guardar en la Base Datos, Intentelo Nuevamente</center>";

	$sql = mysql_query("SELECT * FROM documento WHERE Rut = '$rut' and Temporada ='3' and Ciclo != 'CERRADO'");
	while ($fila = mysql_fetch_array($sql))
	{
	$idsuc = $fila['IDSucursal'];
	$rutF = $fila['Rut'];
	$nomF= 	$fila['Nombre'];
	$appF= 	$fila['ApellidoP'];
	$apmF= 	$fila['ApellidoM'];
	$estado = $fila['TipoPrenda'];
	$guia = $fila['Guia'];
	$idNego = $fila['IDNegocio'];	
	$idNeg = $fila['IDNegocio'];	
	
		$sql2 = mysql_query("SELECT * FROM sucursal WHERE Codigo = '$idsuc'");
		while ($fila2 = mysql_fetch_array($sql2))
		{
		$idemp = $fila2['IDEmpresa'];
		$nomb=$fila2['Nombre'];
		$dirS=$fila2['Direccion'];
		$comS=$fila2['Comuna'];
		$regS=$fila2['Region'];
		$encS=$fila2['SucursalR'];
		$telS=$fila2['Telefono'];
		$mailS=$fila2['Email'];

			$sql3 = mysql_query("SELECT * FROM empresa WHERE ID = '$idemp'");
			while ($fila3 = mysql_fetch_array($sql3))
			{ 
			$rsocE =$fila3['Nombre'];
			$rfanE =$fila3['Nombre'];
			$mailE =$fila3['Nombre'];
			$dirE =$fila3['Nombre'];
			$comE =$fila3['Nombre'];
			$regE =$fila3['Nombre'];
			$idNegos = $fila3['Nombre'];
			$rutE= $fila3['Nombre'];
			
			
			$sql4 = mysql_query("SELECT * FROM funcionarios WHERE Rut = '$rut' ");
while ($fila4 = mysql_fetch_array($sql4))
	{

	$cargoF= 	$fila4['Cargo'];
	$mailF= 	$fila4['Email'];
	$telF= 	$fila4['Telefono'];
	$celF = 	$fila4['Celular'];
	
			
			}//Fin while  documento
									
			}//Fin while  Tabla Empresa
		}//Fin while  Tabla Sucursal
	}//Fin while  Tabla funcionarios
	
	
	$sqlNegocio = mysql_query("SELECT * FROM negocio WHERE ID = ".$idNego." ");
	if($filaNegocio = mysql_fetch_array($sqlNegocio))
	{
		$segmento = $filaNegocio['Nombre'];
		$maxAbajo = $filaNegocio['CantBajo'];
		$mat = $filaNegocio['Maternal'];
		$maxAbajoVaron = $filaNegocio['CantBajoVaron'];
	}
	
	$contTallas = 0;
	$sqlTalla = mysql_query("SELECT IDProducto FROM tallaje_hist WHERE RutFun = '".$rut."' and Maternal = '3'");
	if(mysql_affected_rows())
	{  
	
		while ($filaTalla = mysql_fetch_array($sqlTalla))
		{	
	
			$prodSel=$_POST['mas'.$filaTalla['IDProducto']];
			if(!empty($prodSel))
			{
	
				$contTallas = $contTallas + 1;
			
			}
		}	
	}

if($contTallas == 0)
{
echo "<br><br><br><br><br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>Debe seleccionar al menos una prenda<br><br><center><a href='javascript:window.history.back();'>Volver</a></font></center><br><br><br><br><br><br><br><br>";
}
else{

	
?>

<br><br>
<div align="center">
  <table width="90%" border="1" cellpadding="00" cellspacing="00" class="tabla">
    <tr class="modo1x">
      <td colspan="8"><div align="center">
        <h3><font color="#FFFFFF">DIRECCI&Oacute;N LABORAL Y SEGMENTO </h3>
      </div></td>
    </tr>
    <tr class="modo1" align="center">
      <th width="15%">DIRECCI&Oacute;N SUCURSAL</th>
      <th width="17%">C&Oacute;DIGO SUCURSAL</th>
      <th width="17%">NOMBRE SUCURSAL</th>
      <th width="20%">SEGMENTO</th>
	  <th width="20%">RED</th>
	  
    </tr>
    <tr class="modo2" align="center">
      <td><? echo $dirS;?></td>
      <td><? echo $nomb;?></td>
      <td><? echo $encS;?></td>
      <td><? echo $segmento;?></td>
	  <td><? echo $cargoF;?></td>
    </tr>
  </table>
  	 <br>
</div>
<form action="usu16b.php" method="post">
   <input name="genero1"  type="hidden"  value="<? echo $genero1;?>" />
  
      <div align="center">
      <table border="1" cellpadding="00" width="67%" cellspacing="00" class="tabla">
      
        <tr class="modo1x">
          <td colspan="8"><div align="center">
              <h3><font color="#FFFFFF">DATOS PERSONALES</font></h3>          </td>
        </tr>
        <tr class="modo1" align="left">
          <th width="24%">NOMBRES</th>
          <th colspan="2"><div align="left"><font face="Calibri" size="2"><input name="appF" type="hidden"  value="<? echo $appF;?>" /><? echo $appF;?>
              <input name="appM" type="hidden"  value="<? echo $apmF;?>" />
              <? echo $apmF;?>,
            <input name="nomF" type="hidden"  value="<? echo $nomF;?>" />
              <? echo $nomF;?></font></div></th>
        </tr>
        <tr class="modo1" align="left">
          <th>RUT</th>
          <th colspan="2"><div align="left"><font face="Calibri" size="2"><input name="rutF"   type="hidden" id="rut" value="<? echo $rutF;?>" />
          <? echo $rutF;?></font></div></th>
        </tr>
        
        <?php /*?><tr class="modo1" align="left">
          <th>EMAIL</th>
          <th colspan="2"><div align="left"><font face="Calibri" size="2"><input name="mailF" type="hidden"  value="<? echo $fila4['Email']?>" />
              <? echo $fila4['Email']?></font></div></th>
        </tr>
        <tr class="modo1" align="left">
          <th>TEL&Eacute;FONO </th>
          <th colspan="2"><div align="left"><font face="Calibri" size="2"><input name="fonoF" type="hidden"  value="<? echo $telF;?>" />
              <? echo $telF;?></font></div></th>
        </tr><?php */?>
        
        <tr class="modo1" align="left">
          <?

if($idNego == 7)
{
	echo '<th>RED</th>';
}
else{
	
}
?>
          
          <?
     if($idNego == 7)
	{
	echo '<td><div align="left"><font color="#003366">'.$cargoF.'</font></div></td>';
	}
	else{
	
        }

        ?>
        </tr>
  </table>
  </div>
  
  <div align="center">
  
<br>

 <table border="1" cellpadding="00" width="90%" cellspacing="00" class="tabla" align="center">
<tr class="modo1x" >
  <td colspan="3"><div align="center"><font color="#FFFFFF"><h3>PRODUCTOS</h3></font></div></td>
  </tr>
</table>

<table border="1" cellpadding="00" width="96%" cellspacing="00" class="tabla">
    <tr class="modo1" align="center">
	<th width="90"><div align="center">Prenda</div></th>
<th width="90"><div align="center">Talla Recibida</div></th>
<th width="90"><div align="center">Talla Solicitada</div></th>
<th width="250"><div align="center">Observacion (solo 300 caracteres) </div></th>
<th width="90"><div align="center">Maternal</div></th>



</tr>
</table>

<?
$sql7 = mysql_query("SELECT * FROM tallaje_hist WHERE RutFun = '".$rut."' and Maternal ='3'");
if(mysql_affected_rows())
{  
while ($fila7 = mysql_fetch_array($sql7))
{


$idprod=$_POST['mas'.$fila7['IDProducto']];
if(!empty($idprod))
{
	$idpre = $fila7['IDProducto'];
	//echo "IDP=".$idpre." - ";
	//echo "IDPROD=".$idprod."<br>";
	// en este ciclo va el update a tallaje

	echo '<table border="1" cellpadding="00" width="90%" cellspacing="00" class="tabla">
		  <tr  class="modo1">';
		  
		  $sq9 = mysql_query("SELECT * FROM prenda WHERE ID= '".$idprod."' ORDER BY Modelo");
	$numeroRegistros=mysql_num_rows($sq9);
	while ($fil9 = mysql_fetch_array($sq9))
	{	
		  	?>
						<tr class="modo2">
						<td width="90" align="center">
						<a href="javascript:void(0)"onclick="window.open('http://www.demo.sistal.cl/img.php?imagen=<? echo $fil9['Descripcion']; ?>&emp=<? echo $idNego; ?>', 'View','width=500px,height=450px,menubar=no,status=no')">
						<? echo $fil9['Descripcion']; ?></a>
						</td>
					<? 			
			
	}	
			
	echo "<td width='90'  align='center'>";
	

	
	echo "<select class='combo' name='talla".$idprod."'>";
	//echo "<option>" .$fila7['Talla']."</option>";
	if (empty ($fila7['TallaFinal'])) //si esta vacia talla final para el select
	{
	echo "<option>" .$fila7['Talla']."</option>";
	}
	else 
	{
	echo "<option>" .$fila7['TallaFinal']."</option>";
	}
	//echo "talla final".$fila7['Talla']."<br>";
	$sq9 = mysql_query("SELECT * FROM prenda WHERE ID= '".$idprod."' ORDER BY Modelo");
	echo  "query=".$sq9."";
	$numeroRegistros=mysql_num_rows($sq9);
	while ($fil9 = mysql_fetch_array($sq9))
	{	
	
		//echo "TIPO = ".$fil9['Tipo']."<br>";
		//    muestra talla de polera
					if($fil9['Tipo'] == "SINTALLA") 
					{			
					echo "<option value='ST' selected='true'>ST</option>";
					}
					
					else if ($fil9['Tipo'] == "INTERMEDIA") // si tipo de talla es:
					{
						echo "<option></option>";
						echo "<option>32</option>";
						echo "<option>34</option>";
						echo "<option>36</option>";
						echo "<option>38</option>";
						echo "<option>40</option>";
						echo "<option>42</option>";
						echo "<option>44</option>";
						echo "<option>46</option>";
						echo "<option>48</option>";
						echo "<option>50</option>";
						echo "<option>52</option>";
						echo "<option>54</option>";
						echo "<option>56</option>";
						echo "<option>58</option>";
						echo "<option>60</option>";
						echo "<option>62</option>";
						echo "<option>64</option>";
						echo "<option>66</option>";
						echo "<option>68</option>";
						
					
					}
					else if ($fil9['Tipo'] == "ALTERNATIVA") // si tipo de talla es:
					{
						echo "<option>-</option>";
						echo "<option>32</option>";
						echo "<option>33</option>";
						echo "<option>34</option>";
						echo "<option>35</option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						echo "<option>49</option>";
						echo "<option>50</option>";
						echo "<option>51</option>";
						echo "<option>52</option>";
						echo "<option>53</option>";
						echo "<option>54</option>";
						echo "<option>55</option>";
						echo "<option>56</option>";
						echo "<option>57</option>";
						echo "<option>58</option>";
						echo "<option>59</option>";
						echo "<option>60</option>";
						echo "<option>61</option>";
						echo "<option>62</option>";
						echo "<option>63</option>";
						echo "<option>64</option>";
						echo "<option>65</option>";
						echo "<option>66</option>";
						echo "<option>67</option>";
						echo "<option>68</option>";
				
					}
					else if($fil9['Tipo'] == "CONTINUA") 
					{
						echo "<option></option>";
						echo "<option>32</option>";
						echo "<option>33</option>";
						echo "<option>34</option>";
						echo "<option>35</option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						echo "<option>49</option>";
						echo "<option>50</option>";
						echo "<option>51</option>";
						echo "<option>52</option>";
						echo "<option>53</option>";
						echo "<option>54</option>";
						echo "<option>55</option>";
						echo "<option>56</option>";
						echo "<option>57</option>";
						echo "<option>58</option>";
						echo "<option>59</option>";
						echo "<option>60</option>";
						echo "<option>61</option>";
						echo "<option>62</option>";
						echo "<option>63</option>";
						echo "<option>64</option>";
						echo "<option>65</option>";
						echo "<option>66</option>";
						echo "<option>67</option>";
						echo "<option>68</option>";
											
					}
					else if($fil9['Tipo'] == "LETRAS") 
					{
						echo "<option></option>";
						echo "<option>XXS</option>";
						echo "<option>XS</option>";
						echo "<option>S</option>";
						echo "<option>M</option>";
						echo "<option>L</option>";
						echo "<option>XL</option>";
						echo "<option>XXL</option>";
						echo "<option>XXXL</option>";
						echo "<option>XXXXL</option>";
					
					}
					else if($fil9['Tipo'] == "LETRASV") 
					{
						echo "<option></option>";
						
						echo "<option>S</option>";
						echo "<option>M</option>";
						echo "<option>L</option>";
						echo "<option>XL</option>";
						echo "<option>XXL</option>";
						echo "<option>XXXL</option>";
						echo "<option>XXXXL</option>";
					
					}
					
					else if($fil9['Tipo'] == "ESTATURA") 
					{
						echo "<option></option>";
						echo "<option>21</option>";
						echo "<option>22</option>";
						echo "<option>23</option>";
						echo "<option>24</option>";
						echo "<option>25</option>";
						echo "<option>26</option>";
						echo "<option>27</option>";
						echo "<option>28</option>";
						echo "<option>29</option>";
						echo "<option>30</option>";
						echo "<option>31</option>";
						echo "<option>32</option>";
						echo "<option>33</option>";						
						echo "<option>42</option>";
						echo "<option>44</option>";
						echo "<option>46</option>";
						echo "<option>48</option>";
						echo "<option>50</option>";
						echo "<option>52</option>";
						echo "<option>54</option>";
						echo "<option>56</option>";
						echo "<option>58</option>";
						echo "<option>60</option>";
						echo "<option>62</option>";
						echo "<option>64</option>";
						echo "<option>66</option>";							
						echo "<option>88</option>";
						echo "<option>92</option>";
						echo "<option>96</option>";
						echo "<option>100</option>";
						echo "<option>104</option>";
						echo "<option>108</option>";
						echo "<option>112</option>";
						echo "<option>116</option>";
						echo "<option>120</option>";
						echo "<option>124</option>";						
					}
					
					else if($fil9['Tipo'] == "CAMISA") 					
					{
						echo "<option></option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
							
					}
					
					else if($fil9['Tipo'] == "CENTIMETRO") 					
					{
						echo "<option></option>";
						echo "<option value='50'>50 CM</option>";
						echo "<option value='51'>51 CM</option>";
						echo "<option value='52'>52 CM</option>";
						echo "<option value='53'>53 CM</option>";
						echo "<option value='54'>54 CM</option>";
						echo "<option value='55'>55 CM</option>";
						echo "<option value='56'>56 CM</option>";
						echo "<option value='57'>57 CM</option>";
						echo "<option value='58'>58 CM</option>";
						echo "<option value='59'>59 CM</option>";
						echo "<option value='60'>60 CM</option>";
						echo "<option value='61'>61 CM</option>";
						echo "<option value='62'>62 CM</option>";
						echo "<option value='63'>63 CM</option>";
						
					}
					
					else if($fil9['Tipo'] == "CALZADO") 					
					{
						echo "<option></option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						
					}
		echo "</td>"; 


//	echo "<td width='150' align='center'><input type='text' name='tallaR'  size='10' value='".$fila7['TallaFinal']."' /></td>";
	echo "<td width='90' align='center'><select class='combo' name='tallaR".$idprod."'>";
////**************//////
$sqpp = mysql_query("SELECT * FROM prenda WHERE ID= '".$idprod."' ORDER BY Modelo");
	while ($fil9p = mysql_fetch_array($sqpp))
	{	
		echo "<option>" .$fila7['TallaFinal']."</option>";

		//    muestra talla de polera
		
		//echo "TIPO = ".$fil9p['Tipo']."<br>";
		if($fil9['Tipo'] == "SINTALLA") 
					{			
					echo "<option value='ST' selected='true'>ST</option>";
					}
					
					else if ($fil9['Tipo'] == "INTERMEDIA") // si tipo de talla es:
					{
						echo "<option></option>";
						echo "<option>32</option>";
						echo "<option>34</option>";
						echo "<option>36</option>";
						echo "<option>38</option>";
						echo "<option>40</option>";
						echo "<option>42</option>";
						echo "<option>44</option>";
						echo "<option>46</option>";
						echo "<option>48</option>";
						echo "<option>50</option>";
						echo "<option>52</option>";
						echo "<option>54</option>";
						echo "<option>56</option>";
						echo "<option>58</option>";
						echo "<option>60</option>";
						echo "<option>62</option>";
						echo "<option>64</option>";
						echo "<option>66</option>";
						echo "<option>68</option>";
						
					
					}
					else if ($fil9['Tipo'] == "ALTERNATIVA") // si tipo de talla es:
					{
						echo "<option>-</option>";
						echo "<option>32</option>";
						echo "<option>33</option>";
						echo "<option>34</option>";
						echo "<option>35</option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						echo "<option>49</option>";
						echo "<option>50</option>";
						echo "<option>51</option>";
						echo "<option>52</option>";
						echo "<option>53</option>";
						echo "<option>54</option>";
						echo "<option>55</option>";
						echo "<option>56</option>";
						echo "<option>57</option>";
						echo "<option>58</option>";
						echo "<option>59</option>";
						echo "<option>60</option>";
						echo "<option>61</option>";
						echo "<option>62</option>";
						echo "<option>63</option>";
						echo "<option>64</option>";
						echo "<option>65</option>";
						echo "<option>66</option>";
						echo "<option>67</option>";
						echo "<option>68</option>";
				
					}
					else if($fil9['Tipo'] == "CONTINUA") 
					{
						echo "<option></option>";
						echo "<option>32</option>";
						echo "<option>33</option>";
						echo "<option>34</option>";
						echo "<option>35</option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						echo "<option>49</option>";
						echo "<option>50</option>";
						echo "<option>51</option>";
						echo "<option>52</option>";
						echo "<option>53</option>";
						echo "<option>54</option>";
						echo "<option>55</option>";
						echo "<option>56</option>";
						echo "<option>57</option>";
						echo "<option>58</option>";
						echo "<option>59</option>";
						echo "<option>60</option>";
						echo "<option>61</option>";
						echo "<option>62</option>";
						echo "<option>63</option>";
						echo "<option>64</option>";
						echo "<option>65</option>";
						echo "<option>66</option>";
						echo "<option>67</option>";
						echo "<option>68</option>";
											
					}
					else if($fil9['Tipo'] == "LETRAS") 
					{
						echo "<option></option>";
						echo "<option>XXS</option>";
						echo "<option>XS</option>";
						echo "<option>S</option>";
						echo "<option>M</option>";
						echo "<option>L</option>";
						echo "<option>XL</option>";
						echo "<option>XXL</option>";
						echo "<option>XXXL</option>";
						echo "<option>XXXXL</option>";
					
					}
					else if($fil9['Tipo'] == "LETRASV") 
					{
						echo "<option></option>";
						
						echo "<option>S</option>";
						echo "<option>M</option>";
						echo "<option>L</option>";
						echo "<option>XL</option>";
						echo "<option>XXL</option>";
						echo "<option>XXXL</option>";
						echo "<option>XXXXL</option>";
					
					}
					
					else if($fil9['Tipo'] == "ESTATURA") 
					{
						echo "<option></option>";
						echo "<option>21</option>";
						echo "<option>22</option>";
						echo "<option>23</option>";
						echo "<option>24</option>";
						echo "<option>25</option>";
						echo "<option>26</option>";
						echo "<option>27</option>";
						echo "<option>28</option>";
						echo "<option>29</option>";
						echo "<option>30</option>";
						echo "<option>31</option>";
						echo "<option>32</option>";
						echo "<option>33</option>";						
						echo "<option>42</option>";
						echo "<option>44</option>";
						echo "<option>46</option>";
						echo "<option>48</option>";
						echo "<option>50</option>";
						echo "<option>52</option>";
						echo "<option>54</option>";
						echo "<option>56</option>";
						echo "<option>58</option>";
						echo "<option>60</option>";
						echo "<option>62</option>";
						echo "<option>64</option>";
						echo "<option>66</option>";							
						echo "<option>88</option>";
						echo "<option>92</option>";
						echo "<option>96</option>";
						echo "<option>100</option>";
						echo "<option>104</option>";
						echo "<option>108</option>";
						echo "<option>112</option>";
						echo "<option>116</option>";
						echo "<option>120</option>";
						echo "<option>124</option>";						
					}
					
					else if($fil9['Tipo'] == "CAMISA") 					
					{
						echo "<option></option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
							
					}
					
					else if($fil9['Tipo'] == "CENTIMETRO") 					
					{
						echo "<option></option>";
						echo "<option value='50'>50 CM</option>";
						echo "<option value='51'>51 CM</option>";
						echo "<option value='52'>52 CM</option>";
						echo "<option value='53'>53 CM</option>";
						echo "<option value='54'>54 CM</option>";
						echo "<option value='55'>55 CM</option>";
						echo "<option value='56'>56 CM</option>";
						echo "<option value='57'>57 CM</option>";
						echo "<option value='58'>58 CM</option>";
						echo "<option value='59'>59 CM</option>";
						echo "<option value='60'>60 CM</option>";
						echo "<option value='61'>61 CM</option>";
						echo "<option value='62'>62 CM</option>";
						echo "<option value='63'>63 CM</option>";
						
					}
					
					else if($fil9['Tipo'] == "CALZADO") 					
					{
						echo "<option></option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						
					}
	}	
	echo "</td>";

	///////////////
	////////////////
	$sq9 = mysql_query("SELECT * FROM prenda WHERE ID= '".$idpre."' and Genero= '".$genero1."' and Estado = '".$tipoF."' ORDER BY ID ASC");
			
//echo 	"sq1=SELECT * FROM prenda WHERE ID= '".$idpre."' and Genero= '".$genero1."' and Estado = '".$tipoF."' ORDER BY ID ASC<br>";

	$numeroRegistros=mysql_num_rows($sq9);
	
		
		while ($fil9 = mysql_fetch_array($sq9))
		{	// ciclo consulta prenda								
	
						
/////COLUMNA OBSERVACION EN VEZ DE LARGO SOLICITADO EL 11-11-2015

	echo "<input type='hidden' name='idprod".$idprod."' value='".$idprod."'  />";

echo "<td  width='250'>";////ancho clumna 
?>
<textarea name="obs<? echo $idprod;?>" rows="1" cols="25"><? echo $rsar['Observacion'] ;?></textarea>
<?
echo"</td>";		
		
		}//fin while tabla prenda ID = idpre 	FIN OBSERVACION
	
	////////////////
	////////////////
	
	
	echo "<td  width='90'>";
	echo "<input type='checkbox' name='mat".$idprod."' value='MAT' >";
	
	echo "</td>";


	
	
}		
	}//fin while tabla prenda ID = idpre 
	echo "</tr></table>";	
}//Fin while  sql tallaje RutFun= rut (= 7 filas)
}// fin if afected rows (si hay) sql tallaje RutFun= rut (= 7 filas)

//////////****************************************************************////////////////
else //si no existe rut en tallaje USUARIO NUEVO
{
 	//echo "idNegooo".$idNego."</td>";
$syyl= "select * from prenda where IDNegocio = '".$idNego."' ORDER BY Modelo DESC";
$rslll2=mysql_query($syyl);
while ($flll2 = mysql_fetch_array($rslll2))
{
	
	echo "<td  width='150' ><select  name='talla".$flll2['ID']."'>";
	echo "IDProducto:".$flll2['ID']."<br>";
	
//    muestra talla de polera
	if($fil9['Tipo'] == "SINTALLA") 
					{			
					echo "<option value='ST' selected='true'>ST</option>";
					}
					
					else if ($fil9['Tipo'] == "INTERMEDIA") // si tipo de talla es:
					{
						echo "<option></option>";
						echo "<option>32</option>";
						echo "<option>34</option>";
						echo "<option>36</option>";
						echo "<option>38</option>";
						echo "<option>40</option>";
						echo "<option>42</option>";
						echo "<option>44</option>";
						echo "<option>46</option>";
						echo "<option>48</option>";
						echo "<option>50</option>";
						echo "<option>52</option>";
						echo "<option>54</option>";
						echo "<option>56</option>";
						echo "<option>58</option>";
						echo "<option>60</option>";
						echo "<option>62</option>";
						echo "<option>64</option>";
						echo "<option>66</option>";
						echo "<option>68</option>";
						
					
					}
					else if ($fil9['Tipo'] == "ALTERNATIVA") // si tipo de talla es:
					{
						echo "<option>-</option>";
						echo "<option>32</option>";
						echo "<option>33</option>";
						echo "<option>34</option>";
						echo "<option>35</option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						echo "<option>49</option>";
						echo "<option>50</option>";
						echo "<option>51</option>";
						echo "<option>52</option>";
						echo "<option>53</option>";
						echo "<option>54</option>";
						echo "<option>55</option>";
						echo "<option>56</option>";
						echo "<option>57</option>";
						echo "<option>58</option>";
						echo "<option>59</option>";
						echo "<option>60</option>";
						echo "<option>61</option>";
						echo "<option>62</option>";
						echo "<option>63</option>";
						echo "<option>64</option>";
						echo "<option>65</option>";
						echo "<option>66</option>";
						echo "<option>67</option>";
						echo "<option>68</option>";
				
					}
					else if($fil9['Tipo'] == "CONTINUA") 
					{
						echo "<option></option>";
						echo "<option>32</option>";
						echo "<option>33</option>";
						echo "<option>34</option>";
						echo "<option>35</option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						echo "<option>49</option>";
						echo "<option>50</option>";
						echo "<option>51</option>";
						echo "<option>52</option>";
						echo "<option>53</option>";
						echo "<option>54</option>";
						echo "<option>55</option>";
						echo "<option>56</option>";
						echo "<option>57</option>";
						echo "<option>58</option>";
						echo "<option>59</option>";
						echo "<option>60</option>";
						echo "<option>61</option>";
						echo "<option>62</option>";
						echo "<option>63</option>";
						echo "<option>64</option>";
						echo "<option>65</option>";
						echo "<option>66</option>";
						echo "<option>67</option>";
						echo "<option>68</option>";
											
					}
					else if($fil9['Tipo'] == "LETRAS") 
					{
						echo "<option></option>";
						echo "<option>XXS</option>";
						echo "<option>XS</option>";
						echo "<option>S</option>";
						echo "<option>M</option>";
						echo "<option>L</option>";
						echo "<option>XL</option>";
						echo "<option>XXL</option>";
						echo "<option>XXXL</option>";
						echo "<option>XXXXL</option>";
					
					}
					else if($fil9['Tipo'] == "LETRASV") 
					{
						echo "<option></option>";
						
						echo "<option>S</option>";
						echo "<option>M</option>";
						echo "<option>L</option>";
						echo "<option>XL</option>";
						echo "<option>XXL</option>";
						echo "<option>XXXL</option>";
						echo "<option>XXXXL</option>";
					
					}
					
					else if($fil9['Tipo'] == "ESTATURA") 
					{
						echo "<option></option>";
						echo "<option>21</option>";
						echo "<option>22</option>";
						echo "<option>23</option>";
						echo "<option>24</option>";
						echo "<option>25</option>";
						echo "<option>26</option>";
						echo "<option>27</option>";
						echo "<option>28</option>";
						echo "<option>29</option>";
						echo "<option>30</option>";
						echo "<option>31</option>";
						echo "<option>32</option>";
						echo "<option>33</option>";						
						echo "<option>42</option>";
						echo "<option>44</option>";
						echo "<option>46</option>";
						echo "<option>48</option>";
						echo "<option>50</option>";
						echo "<option>52</option>";
						echo "<option>54</option>";
						echo "<option>56</option>";
						echo "<option>58</option>";
						echo "<option>60</option>";
						echo "<option>62</option>";
						echo "<option>64</option>";
						echo "<option>66</option>";							
						echo "<option>88</option>";
						echo "<option>92</option>";
						echo "<option>96</option>";
						echo "<option>100</option>";
						echo "<option>104</option>";
						echo "<option>108</option>";
						echo "<option>112</option>";
						echo "<option>116</option>";
						echo "<option>120</option>";
						echo "<option>124</option>";						
					}
					
					else if($fil9['Tipo'] == "CAMISA") 					
					{
						echo "<option></option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
							
					}
					
					else if($fil9['Tipo'] == "CENTIMETRO") 					
					{
						echo "<option></option>";
						echo "<option value='50'>50 CM</option>";
						echo "<option value='51'>51 CM</option>";
						echo "<option value='52'>52 CM</option>";
						echo "<option value='53'>53 CM</option>";
						echo "<option value='54'>54 CM</option>";
						echo "<option value='55'>55 CM</option>";
						echo "<option value='56'>56 CM</option>";
						echo "<option value='57'>57 CM</option>";
						echo "<option value='58'>58 CM</option>";
						echo "<option value='59'>59 CM</option>";
						echo "<option value='60'>60 CM</option>";
						echo "<option value='61'>61 CM</option>";
						echo "<option value='62'>62 CM</option>";
						echo "<option value='63'>63 CM</option>";
						
					}
					
					else if($fil9['Tipo'] == "CALZADO") 					
					{
						echo "<option></option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						
					}
echo "</select></td>";

//////////////////////////////

$sq9 = mysql_query("SELECT * FROM prenda WHERE ID= '".$idpre."' and Genero= '".$genero1."' and Estado = '".$tipoF."' ORDER BY ID ASC");
				$numeroRegistros=mysql_num_rows($sq9);
				while ($fil9 = mysql_fetch_array($sq9))
				{	// ciclo consulta prenda								
					
					
					
					
					
					
/////COLUMNA LARGO			
		echo "<td width='90'>";	
			$sq9P = mysql_query("SELECT * FROM prenda WHERE ID= '".$idpre."' and Genero= '".$genero1."' and Estado = '".$tipoF."' ORDER BY Modelo");				
				while ($fil9P = mysql_fetch_array($sq9P))
				{
					echo $fil9P['Ubicacion'];
				}	
		echo "</td>";
				echo "<td width='90'>"; 
				
				if ($fil9['Ubicacion'] ==  "MANGA_BLAZER")
				{			
				echo "<select class='combo'  name='LargoManga".$fila7['IDProducto']."'>";			
					if($fila7['LargoManga']== ""){
						echo '<option selected="true">60</option>';
					}else{			
						echo "<option>" .$fila7['LargoManga']."</option>";
					}
					
					echo "<option value='60'>60</option>";
					echo "<option value='63'>63</option>";
					echo "<option value='66'>66</option>";
					echo "<option value='68'>68</option>";
						
					echo '</select>';			
				
				}
				else if ($fil9['Ubicacion'] ==  "MANGA_BLUSA")
				{			
				echo "<select class='combo'  name='LargoManga".$fila7['IDProducto']."'>";			
					if($fila7['LargoManga']== ""){
						echo '<option selected="true">60</option>';
					}else{			
						echo "<option>" .$fila7['LargoManga']."</option>";
					}
					
					echo "<option value='60'>60</option>";
					echo "<option value='63'>63</option>";
					echo "<option value='66'>66</option>";
					echo "<option value='68'>68</option>";
						
					echo '</select>';			
				
				}
				
				else if($fil9['Ubicacion'] ==  "PANTALON" )
				{
				echo "<select class='combo' name='LargoManga".$fila7['IDProducto']."'>";							
					if($fila7['LargoManga']== ""){
						echo '<option selected="true">100</option>';
					}else{				
						echo "<option>" .$fila7['LargoManga']."</option>";
					}
					
					
				echo '<option >100</option>';
					echo '<option >104</option>';
					echo '<option >108</option>';
					echo '<option >110</option>';
					echo '<option >112</option>';
					echo '<option >115</option>';
					
					echo '</select>';	
						
					
					
				}
				else if($fil9['Ubicacion'] ==  "FALDA" )
				{
					echo "<select class='combo' name='LargoManga".$fila7['IDProducto']."'>";
					if($fila7['LargoManga']== ""){
						echo '<option selected="true">60</option>';
					}else{					
						echo "<option>" .$fila7['LargoManga']."</option>";
					}				
					
					echo '<option >50</option>';
					echo '<option >55</option>';
					echo '<option >60</option>';
					echo '<option >65</option>';
					echo '<option >70</option>';
					echo '<option >75</option>';
					echo '</select>';			
				}				
				else 				
				{
				/*
				echo "<select  name='LargoManga".$fila7['IDProducto']."' visible='false'>";
					echo '<option ></option>';					
				echo '</select>';
				*/
				echo "<input type='hidden' name ='LargoManga".$fila7['IDProducto']."'>";
								
				}
				
				echo "</td>";	
				
				/*				
				echo "<td width='90' >";				
				$sq9 = mysql_query("SELECT * FROM prenda WHERE ID= '".$idpre."' and Genero= '".$genero1."' ORDER BY Modelo");
				$numeroRegistros=mysql_num_rows($sq9);
				while ($fil9 = mysql_fetch_array($sq9))
				{	
					echo $fil9['Ubicacion'];
				}								
				echo "</td>";					
					*/	
		}//fin while tabla prenda ID = idpre 	

//////////////////////

echo "<td  width='150'>".$flll2['Codigo']."</td>";


echo "</tr></table>";

}
} 
?>
<?
/*
$sqlta=mysql_query("select * from tallaje where RutFun='".$rut."' ");
while($rowta=mysql_fetch_array($sqlta))
{
$idprod=$_POST['mas'.$rowta['IDProducto']];

echo $idprod."<br>";

}
//echo "</tr></table>";
*/
?>


<div align="center"></div>
      
  
    <?



if ($genero1 == "DAMA" and $mat == "SI"  )
{

?>

<!--
<table width="60%" align="right" border="00">
<tr>
<td width="7%"></td>
<td width="93%" align="left" >
<?
/*
	echo '<table border="00" width="50%" >';
	echo '<p align="center">&nbsp;  </p>';
	echo "<tr><b><font face='Calibri' color='#003366' size ='2' >SELECCIONE OPCI&Oacute;N MATERNAL</font></b></tr>";
	echo '<tr align="center">';
	echo '<select name="maternal">';
	echo '<option ></option>';
	echo '<option >MAT</option>';
	echo '</select>';
	echo '</tr></table>';
*/
?>
</td>
</tr>
</table>

-->
  <p align="left">&nbsp;</p>
  
   <br>  <br>
<?	
	
}
else
{
	
}


if ($genero1 == "DAMA" and ($idNego=="INGRESAR NEGOCIO" ) )
	{
	echo '<table border="1" cellpadding="00" width="67%" cellspacing="00" class="tabla">';
	echo "<tr class='modo1x'><td colspan='8'><div align='center'><h3><font color='#FFFFFF'>SELECCIONE OPCION DE ENVIO, DEBE ELEGIR AL MENOS UNA ALTERNATIVA</font></h3></td></tr>";
echo '<tr>';
	echo "<td align='left'>
	<input type='radio' value='1' name='opcionUniforme'><font face='BCH Beta Bold' color='#003366' size ='2'>A) VALIJA INTERNA</font><br />
	<input type='radio' value='2' name='opcionUniforme'><font face='BCH Beta Bold' color='#003366' size ='2'>B) CAMBIO PRESENCIAL</font><br /></td>
	";
	
	echo "<td  width='250'>";////ancho clumna 
?>
<font face='BCH Beta Bold' color='#003366' size ='2'>NUMERO VALIJA:</font> <textarea name="valija" rows="1" cols="25"><? echo $fil9['Valija'] ;?></textarea>
<?
echo"</td>";	
	echo '</tr>';
	echo "</table>";

	}
	
	
	if ($cargoF != ""  )
	{
	
	?>
<?php /*?><tr><b><font face='Calibri' color='#003366' size ='2' >CAMBIAR RED</font></b></tr>
<br />
<div align="center">
<select name="cargoFun">
<option value="">Seleccionar Red</option>
<option value="RED CHILE">RED CHILE</option>
<option value="RED EDWARDS">RED EDWARDS</option>
</select>
</div><?php */?>
<?
	

	}
		
	echo "<tr class='modo1x'><td colspan='8'><div align='center'><h3><font color='#003366'>ANTES DE CONTINUAR, VERIFIQUE QUE INGRESO TODOS LOS DATOS INGRESADOS</font></h3></td></tr>";
echo '<tr>';	
		
		
?>


<input name="idnego" type="hidden" value="<? echo $idNego ;?>" />

<table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla"><tr class='modo2'>
<td  align="center"><br>
  <input name="submit" type="submit"  class="btnGuardar" value="" />
  
  </td>
</tr>
</table>

<p>&nbsp;</p>
</form>					
 </body>
</html>

<?php 

	}//si no ingreso productos
  } // SI TIENE PERMISOS, ESTADO != RECHAZADO
}//if isset usuario
//include 'pie.php';

}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>