<?
           
include('../includes/config_conexion.php');
	
	/*$ADODB_SESSION_DRIVER=DATABASE_DRIVER;
    $ADODB_SESSION_CONNECT=host;
    $ADODB_SESSION_USER =srv_user;
    $ADODB_SESSION_PWD =srv_pass;
    $ADODB_SESSION_DB =db;
	$ADODB_SESSION_TBL = preDB.'sessions';
	include('../connections/session/adodb-session.php');
	session_start();
	*/
	
	include_once("../connections/session/adodb-session2.php");
	$options['table'] = preDB.'sessions2';
	ADOdb_Session::config(DATABASE_DRIVER, host, srv_user, srv_pass, db, $options);
	session_start();
	
	
           session_unset();
           session_destroy();
              
			  /*setcookie( "versado[sess_user]", "", time()-3600 , "/");
			  setcookie( "versado[sess_mail_user]", "", time()-3600 , "/");
			  setcookie( "versado[sess_id_usuario]", "", time()-3600 , "/");
			  setcookie( "versado[sess_nivel]", "", time()-3600 , "/");
			  setcookie( "versado[sess_idioma]", "", time()-3600 , "/");
			  setcookie( "versado[sess_idioma_diccionario]", "", time()-3600 , "/");
			  */
			  
			  unset($_GET);
              unset($_POST);
              unset($_COOKIE);
              unset($_SESSION);
              unset($_SERVER);
			  
			  
           header("location:index.php");
           exit;
?>