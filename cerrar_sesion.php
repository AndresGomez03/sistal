<?
session_start();
if(!isset($_SESSION)){
header("location:index.php");
} else {
session_unset();
session_destroy();
header("location:intranet.php");
//echo "Las variables de sesión han sido eliminadas, y la sesión se ha dado por finalizada correctamente da click 
}
?>