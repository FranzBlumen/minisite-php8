<?php
error_reporting(E_ALL ^ E_NOTICE);
if (eregi("config_conexion.php",$_SERVER['PHP_SELF'])) {
    header("location:../control/logout.php");
    die();
}

/////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////
///////////////////////// BD ////////////////////////////

define("DATABASE_DRIVER", "mysql");
define("host", "localhost");
define("srv_user", "root");
define("srv_pass", "ak0li4");
define("db", "minisite");
define("preDB", "vsd_et2_");	//prefijo de los nombres de tablas
/*
define("DATABASE_DRIVER", "mysql");
define("host", "localhost");
define("srv_user", "root");
define("srv_pass", "");
define("db", "minisite");
define("preDB", "vsd_et2_");	//prefijo de los nombres de tablas
*/

/*
///////////////////////// BD ////////////////////////////
define("DATABASE_DRIVER", "mysql");
define("host", "localhost");
define("srv_user", "root");
define("srv_pass", "");
define("db", "leonelfernandez");
define("preDB", "vsd_et2_");	//prefijo de los nombres de tablas
/////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////
*/

$baseURL = dirname($_SERVER['PHP_SELF']);

$baseURL = ereg_replace("/includes", "/", $baseURL);
$baseURL = ereg_replace("/system", "/", $baseURL);
$baseURL = ereg_replace("/control", "/", $baseURL);

//$baseURL = "http://" . $_SERVER['SERVER_NAME'] . $baseURL;
$baseURL = "http://" . $_SERVER['HTTP_HOST'] . $baseURL;

define('BASEURLEDITOR', $baseURL);

include('../connections/adodb.inc.php');

$conn = ADONewConnection(DATABASE_DRIVER);
$conn->Connect(host,srv_user,srv_pass,db);
//$conn->debug = true;


?>
