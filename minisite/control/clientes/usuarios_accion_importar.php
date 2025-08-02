<?php

if(tienePermisos("CLIENTES", "clientes", $tipoUser, "C") && isset($_POST['importarB']) && $_POST['importarB']){

	$_GET['msg'] = NULL;
	$separador = 0;
	if(!empty($_POST['separador'])){
		$separador = 1;
	}
	if(!isset($_FILES['archivoImportado']['name']) || !$_FILES['archivoImportado']['name']){ // si viene vacio

		$msgError = clientes_archivo . ": " . msg_valid_obligatorio . " ";
		$_GET['msg'] .= urlencode ($msgError);

	}else{

		$tmp_nombreImagen = split("[.]", $_FILES['archivoImportado']['name']);
		end($tmp_nombreImagen);
		$Arr_ext = array(".csv", ".txt");
		
		if(!isset($tmp_nombreImagen[1]) || !in_array("." . current($tmp_nombreImagen), $Arr_ext)){
			$msgError = clientes_archivo . ": (." . current($tmp_nombreImagen) . ") " . err_file_archivoNoPerm . " ";
			$_GET['msg'] .= urlencode ($msgError);
		}

	}
	
	if(empty($_GET['msg'])){
		
		////// subir archivo ///////////////////////////////////////
		$nombreFile = "";
		$up_archivo = new fileupload;
		$up_archivo->overwrite = true;
		if($up_archivo->upload($_FILES['archivoImportado'], "../contenido/clientes", array(".csv", ".txt"), "VSD_datosimportados")){

			$nombreFile = $up_archivo->uploaded_file_name;

		} else {
			$msgError = $up_archivo->msg;
			$_GET['msg'] .= urlencode($msgError);
		}

	}
	
	if(!empty($_GET['msg'])){
		$msg = "?msg=" . $_GET['msg'];
	}else{
		$msg = "?msgx=" . urlencode(clientes_msg_archivosubido) . "&accion=columnas&separador=".$separador."&file=" . $nombreFile;
	}
	header("location:" . $_SERVER['PHP_SELF'] . $msg . "&modAccion=CLIENTES_USUARIOS_IMPORTAR");
   	exit;
	
}



if(tienePermisos("CLIENTES", "clientes", $tipoUser, "C") && isset($_POST['importarBdiscriminado']) && $_POST['importarBdiscriminado']){
	
	$fileImportado = "../contenido/clientes/" . $_POST['archivoImportado'];
		
		$funciones = new funciones;
		$cantidadImportada = $cantidadRepetida = 0;
				
		$fe = fopen($fileImportado, "r");
		$filesize = filesize($fileImportado);
		$separador = ";";
		if(!empty($_POST['separador'])){
			$separador = ",";
		}
		
		
		
		while($linea = fgetcsv($fe, $filesize, $separador)){
		
			/// si la columna email es valida /////
			$emailRepetido = false;
			$usuarioRepetido = false;
			if(isset($_POST['email']) && $_POST['email'] != "_" && isset($linea[$_POST['email']])){
				$emailCheck = trim($linea[$_POST['email']]);
				if(!empty($emailCheck)){
					$emailRepetido = chequearEmailUsado($emailCheck, 0, $tipoUser);
				}
			}
			if(isset($_POST['user']) && $_POST['user'] != "_" && isset($linea[$_POST['user']])){
				$userCheck = trim($linea[$_POST['user']]);
				$usuarioRepetido = chequearUsuarioUsado($userCheck, 0, $tipoUser);
			}
			if(!$emailRepetido && !$usuarioRepetido){
			
				$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = -1");
				$array_add = array();
				
					$array_add["id_tipo"] = $tipoUser;
					
					$array_add["activa"] = 1;
					$array_add["level"] = "customer";
					if(isset($linea[$_POST['email']]) && esEmail(trim($linea[$_POST['email']]))){
						$array_add["email"] = trim($linea[$_POST['email']]);
					}
					if(isset($_POST['user']) && $_POST['user'] != "_" && isset($linea[$_POST['user']])){
						$array_add["user"] = trim($linea[$_POST['user']]);
					}
					if(isset($_POST['pass']) && $_POST['pass'] != "_" && isset($linea[$_POST['pass']])){
						$array_add["pass"] = trim($linea[$_POST['pass']]);
					}
					
					$array_add["idioma"] = (!empty($_SESSION['sess_idioma'])) ? $_SESSION['sess_idioma'] : 1;
					$array_add["fecha_alta"] = date("Y-m-d");
				$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
				if($conn->Execute($insertSQL)){
					
					$id_user = $conn->Insert_ID();
					$microtime = gettimeofday();
					$microsegundos = time() . $microtime['usec'];
					$id_multiple = $microsegundos;
					
					$rsm = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_traduccion = -1");
					$array_add = array();
					$campoDato = NULL;
					
					$array_add['id_usuario'] = $id_user;
					$array_add["id_multiple"] = $id_multiple;
					$array_add["id_ficha"] = 0;
					
					if(isset($clientes[0])){
					for($i = 0; $i < count($clientes[$tipoUser]['fichas'][0]['campos']); $i++){
						if(isset($_POST['campo_0_' . $i]) && $_POST['campo_0_' . $i] != "_" &&  isset($linea[$_POST['campo_0_' . $i]]) && !empty($linea[$_POST['campo_0_' . $i]])){
							if($i > 0){
								$campoDato .= "[_VSD_]";
							}
							$dato = trim($linea[$_POST['campo_0_' . $i]]);
							$formato = $clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'];
							$campoDato .= $funciones->formatearDatoEscritura($dato, $formato);
						}else{
							if($i > 0){
								$campoDato .= "[_VSD_]";
							}
						}
					}
					}
					
					if(isset($campoDato) && !empty($campoDato)){
						$array_add['dato'] = $campoDato;
					}
					//$conn->debug = true;
					
					$insertSQLm = $conn->GetInsertSQL($rsm, $array_add, get_magic_quotes_gpc());
					$conn->Execute($insertSQLm);
					$rsm->Close();
					//////////////////////
					//exit;
					
					$cantidadImportada++;
					
					
				}
				
				$rs->Close();
				
				
				
	
			}else{ /// fin si el email no está repetido
				
				$cantidadRepetida++;
				
			}
			//}/// fin si la columna email es valida
			
			
		}// fin por cada linea
		
		if($cantidadImportada > 0){
		
			logs("Importó " . $clientes[$tipoUser]['nombre'] . ": " . $cantidadImportada . " registros");
			
			fclose($fe);
			@unlink("../contenido/clientes/" . $_POST['archivoImportado']);
			$msg = "?msgx=" . urlencode("<strong>" . $cantidadImportada . "</strong> " . clientes_msg_okimportar);
			
			if($cantidadRepetida > 0){
				$msg .= "&msg=" . urlencode("<br /><br /><strong>" . $cantidadRepetida . "</strong> " . clientes_msg_importarRepetidos);
			}
			
			header("location:" . $_SERVER['PHP_SELF'] . $msg . "&modAccion=CLIENTES_LISTA");
		   	exit;
			
		}else{
			
			$msg = "?msg=" . urlencode(clientes_msg_errorestructura);
			if($cantidadRepetida > 0){
				$msg .= urlencode("<br /><br /><strong>" . $cantidadRepetida . "</strong> " . clientes_msg_importarRepetidos);
			}
			$msg .= "&accion=columnas&separador=".$_POST['separador']."&file=" . $_POST['archivoImportado'];
			
			
			header("location:" . $_SERVER['PHP_SELF'] . $msg . "&modAccion=CLIENTES_USUARIOS_IMPORTAR");
		   	exit;
		}
	
}
?>
