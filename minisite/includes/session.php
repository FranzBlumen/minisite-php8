<?

	include('../includes/config_conexion.php');
	
	include_once("../connections/session/adodb-session2.php");
	$options['table'] = preDB.'sessions2';
	ADOdb_Session::config(DATABASE_DRIVER, host, srv_user, srv_pass, db, $options);
	ADOdb_Session::lifetime(14400); // 4 horas
	session_start();

	/*if ( isset( $_COOKIE['versado'] ) ) {
	   while( list( $name, $value ) = each( $_COOKIE['versado'] ) ) {
		  $_SESSION[$name] = $value;
	   }
	}*/

	if (empty ($_SESSION['sess_user']) OR empty ($_SESSION['sess_id_usuario'])){
        header("location:../control/logout.php");
    }





?>
