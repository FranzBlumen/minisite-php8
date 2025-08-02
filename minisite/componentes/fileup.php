<?php
//echo ini_get('upload_max_filesize');
class fileupload {
	
	var $upload_dir = ".";
	var $max_file_size = "";		// 25MB
	var $overwrite = false;				// sobreescribir archivo destino
	var $rename_file = true;			// renombrar archivo si existe uno igual y no se permite overwrite
	var $msg = "";						// mensaje de error
	var $file_to_upload = array();		// $_FILE['file_field']
	var $file_ext = "";					// extension del archivo
	var $uploaded_file = "";			// referencia al archivo subido
	var $uploaded_file_name = "";		// nombre del archivo subido
	
	var $video_converter = false;		// Habilita la conversion de videos a .flv (ffmpeg debe estar instalado en el servidor)
	var $thumbs_lib = "GD";				// GD, IM. Libreria grafica para crear miniaturas
	var $thumbs = array();				// tamaño de miniaturas en formato {ancho}x{alto}
	var $thumbs_prename = "";			// prefijo para renombrar las miniaturas en caso de que se guarden en el mismo directorio
	var $thumbs_postname = "";			// sufijo para renombrar las miniaturas en caso de que se guarden en el mismo directorio
	var $thumbs_subdir = "";			// prefijo para el nombre del directorio para las miniaturas
	
	var $error = array();
	
	
	function __construct(){
		
		$this->error[0] = "ERROR";
		$this->error[1] = err_file_archivoGrande;			// El archivo es demasiado grande. Intentelo con uno mas pequeño
		$this->error[2] = err_file_archivoNoExiste;			// El archivo no existe o es igual a vacío
		$this->error[3] = err_file_dirNoExiste;				// El directorio indicado no existe o no es un directorio
		$this->error[4] = err_file_dirNoEspacio;			// El directorio indicado no tiene espacio suficiente
		$this->error[5] = err_file_dirNoPerm;				// El directorio indicado no tiene permisos de escritura
		$this->error[6] = err_file_archivoNoPerm;			// Este tipo de archivo no está permitido
		$this->error[7] = err_file_moverDestino;			// Ha ocurrido un error al intentar mover al archivo al directorio de destino
		$this->error[8] = err_file_posibleError;			// Ha ocurrido un posible error al intentar subir el archivo. Intentelo nuevamente
		$this->error[9] = err_file_confNoPerm;				// La configuración del servidor no permite el envío de archivos. Consulte con el administrador del sistema
		$this->error[10] = err_file_archivoNoEncontrado;	// No se encontró el archivo. Intentelo nuevamente
		$this->error[11] = err_file_archivoYaExiste;		// Ya existe un archivo con el mismo nombre en la carpeta de destino
		$this->error[12] = err_down_noArchivo;				// El campo Archivo esta vacío. Seleccione "Examinar"
		
		$this->error[13] = err_noGD;						// No se pueden crear las miniaturas. El servidor no tiene soporte para GD
		$this->error[14] = err_th_file_dirNoExiste;			// El directorio indicado no existe o no es un directorio
		$this->error[15] = err_th_file_dirNoPerm;			// El directorio indicado no tiene permisos de escritura
		
	}
	function fileupload(){
		$this->__construct();
	}
	
	/// generar mensaje de error
	function set_error($errorno = 0){
		if($errorno == 6){ // Este tipo de archivo no está permitido
			$this->msg .= "( ".$this->file_ext." ) ".$this->error[$errorno] . "<br>";
		}else{
			$this->msg .= $this->error[$errorno] . "<br>";
		}
	}
	
	
	
	////////////////////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////////////////////////////////////////////////////////////////////
	/**
	 * Function: upload
	 * @return boolean
	 * @param string $_POSTFILE -> $_FILE['file_field']
	 * @param string $target_dir -> directorio donde guardar el archivo
	 * @param array $allowed_ext -> array de extensiones permitidas
	 * @param string $new_name -> opcional, nuevo nombre para el archivo subido
	 * @desc genera $this->msg y retorna false en caso de error o genera $this->uploaded_file y retorna true en caso de exito
	*/	
	function upload($_POSTFILE = array(), $target_dir = "", $allowed_ext = array(), $new_name = ""){
		
		$this->file_to_upload = $_POSTFILE;
		
		if (ini_get("file_uploads") != 1){
			
			$this->set_error(9);
			return false;
		}
		//if(empty($_POSTFILE['name']) || $_POSTFILE['error'] > 0 || empty($_POSTFILE['size'])){
		if(empty($_POSTFILE['name'])){
			
			$this->set_error(12);
			return false;
		}
		
		// si hay limite de tamaño y es superado
		if( ( !empty($this->max_file_size) && $_POSTFILE['size'] > $this->max_file_size ) || $_POSTFILE['error'] == 1 ){
			$this->set_error(1);
			
			return false;
		}
		
		// si subio
		//if (is_uploaded_file($_POSTFILE['tmp_name'])) {
			// si es tipo de archivo permitido
			if($this->check_ext($allowed_ext)){
				
				// si existe el directorio y tiene permisos de escritura
				if ($this->check_upload_dir($target_dir)){
					// copiar y generar miniaturas si corresponde
					if ($this->copy_file($new_name)){
						
						return true;
						
					}else{
						//$this->set_error(6);
						
						return false;
						
					}
					
				}else{
					
					return false;
				}
								
			/*}else{
				$this->set_error(6);
				return false;
			}*/
			
		}else{
			$this->set_error(8);
			return false;
		}
		
		return false;
		
		
	} // fin upload
	////////////////////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////////////////////////////////////////////////////////////////////
	
	
	/// averiguar si es un tipo de archivo permitido
	function check_ext($allowed_ext = array()){
		
		$this->file_ext = $this->get_ext($this->file_to_upload['name']);
		
		if (in_array($this->file_ext, $allowed_ext)){
			return true;
		}else{
			return false;
		}
	}
	
	// averiguar la extension del archivo
	function get_ext($filename_to_upload = ""){
		return strrchr ( strtolower ($filename_to_upload), "." );
	}
	
	// averiguar si existe el directorio y tiene permisos de escritura
	function check_upload_dir($target_dir = ""){

		if(!empty($target_dir)){
			if (ereg("/$",$target_dir)){
				$this->upload_dir = substr ($target_dir,0,(strlen($target_dir)-1));
			}else{
				$this->upload_dir = $target_dir;
			}
		}
		if (!is_dir($this->upload_dir) && !@mkdir($this->upload_dir, 0777)){
			$this->set_error(3);
			return false;
		}else{
			if (!is_writable($this->upload_dir) && !@chmod($this->upload_dir,0777)){
				$this->set_error(5);
				return false;
			}else{
				return true;
			}
		}
		$this->set_error(0);
		return false;
		
	}
	
	// mover el archivo subido al directorio de destino
	function copy_file($new_name = ""){
		
		if(!empty($new_name)){
			$temp_file_name = split("[.]", $this->file_to_upload['name']);
			$file_name = $new_name . "." . $temp_file_name[1];
		}else{
			$file_name = $this->normalize_name($this->file_to_upload['name']);
		}
		
		if(is_file($this->upload_dir . "/" . $file_name)){
			if(!$this->overwrite){
				if(!$this->rename_file){
					$this->set_error(11);
					return false;
				}else{
					$microtime = gettimeofday();
					$microsegundos = time() . $microtime['usec'];
					$temp_file_name = split("[.]", $file_name);
					$file_name = $temp_file_name[0] . "_" . $microsegundos . "." . $temp_file_name[1];
				}
			}
		}
		
		$full_file_name = $this->upload_dir . "/" . $file_name;
		if (@copy ($this->file_to_upload['tmp_name'], $full_file_name)){
			
			@chmod($full_file_name,0755);
			
			
			
			$arrayExtensionesVideo = array(".avi", ".mov", ".asf", ".avi", ".mpg", ".wmv");
			if(in_array($this->file_ext,$arrayExtensionesVideo) && $this->video_converter){
				
				$temp_file_name = split("[.]", $file_name);
				$file_new_name = $temp_file_name[0] . ".flv";
				$full_file_new_name = $this->upload_dir . "/" . $file_new_name;
				
				if(is_file($full_file_new_name)){
				if(!$this->overwrite){
					if(!$this->rename_file){
						$this->set_error(11);
						return false;
					}else{
						$microtime = gettimeofday();
						$microsegundos = time() . $microtime['usec'];
						$temp_file_name = split("[.]", $file_new_name);
						$file_new_name = $temp_file_name[0] . "_" . $microsegundos . "." . $temp_file_name[1];
					}
				}
				}
				
				// convertir video
				// ffmpeg -i archivo_original.algo -r 10 -s 320x240 -ar 22050  -y archivo_salida.flv
				
				// en windows copiar ffmpeg.exe y pthreadGC2.dll al directorio /control/
				$msg_error = system("ffmpeg -i ".$full_file_name." -r 10 -s 320x240 -ar 22050  -y ".$full_file_new_name);
				
				$msg_error =system("ffmpeg -i ".$full_file_name." -t 00:00:10 -ss 00:00:10 -vframes 1 -s 94x68 ".$this->upload_dir."/mini_93/".$temp_file_name[0]."_%d.jpg");
				/*$msg_error = exec("ffmpeg -i ".$full_file_name." -an -ss 00:00:05 -s 93x67 -r 1 -vframes 1 -y ".$this->upload_dir."/mini_93/".$temp_file_name[0]."_%d.jpg");*/
				@rename($this->upload_dir."/mini_93/".$temp_file_name[0]."_1.jpg",$this->upload_dir."/mini_93/".$temp_file_name[0].".jpg");
				
				if(!empty($msg_error)){
					$this->msg .= $msg_error . "<br />";
				}
				
				$this->uploaded_file_name	= $file_new_name;
				// borro el video original
				@unlink($full_file_name);
				return true;
				
			}else{
			
			
				
				if(count($this->thumbs) > 0){
					$this->crearMiniaturas($this->upload_dir, $file_name, $this->thumbs, $this->thumbs_subdir);
				}
				$this->uploaded_file 		= $full_file_name;
				$this->uploaded_file_name	= $file_name;
				return true;
				
			}
			
		}else{
			$this->set_error(7);
			return false;
		}
		
		
		
	}
	
	// normalizar el nombre de archivo
	function normalize_name($filename_to_upload = ""){
		
		$filename_to_upload = ereg_replace("[^0-9,a-z,A-Z,\.]*", "",$filename_to_upload);
		return $filename_to_upload;
		
	}
	
	
	
	// crea una miniatura para cada tamaño
	function crearMiniaturasTamano($path, $tnpath, $img, $miniatura_ancho, $miniatura_alto, $orig_image, $orig_ancho, $orig_alto){

				 
				 if(($orig_ancho > $miniatura_ancho && $miniatura_ancho > 0) || ($orig_alto > $miniatura_alto && $miniatura_alto > 0)){

					if(empty($miniatura_alto)){ /// alto no definido, se crea proporcional al ancho
						
						$orig_x = 0;
						$orig_y = 0;
						$dst_ancho = $miniatura_ancho;
						$dst_alto = ($orig_alto * $miniatura_ancho) / $orig_ancho;
						
					}else{ // alto definido
						
						$orig_x = 0;
						$orig_y = 0;
						$dst_ancho = $orig_ancho;
						$dst_alto = $orig_alto;

						if($orig_ancho > $miniatura_ancho){
							
							$dst_ancho = $miniatura_ancho;
							$dst_alto = ($orig_alto * $miniatura_ancho) / $orig_ancho;
							
							if($dst_alto > $miniatura_alto){
								
								$orig_y = ($orig_alto - ($miniatura_alto * $orig_ancho) / $miniatura_ancho) / 2;
								$orig_alto = ($miniatura_alto * $orig_ancho) / $miniatura_ancho;
								$dst_alto = $miniatura_alto;
								$dst_ancho = ($miniatura_ancho * $dst_alto) / $miniatura_alto;
								
							
							}else if($orig_alto > $miniatura_alto){
								
								$orig_x = ($orig_ancho - ($miniatura_ancho * $orig_alto) / $miniatura_alto) / 2;
								$orig_ancho = ($miniatura_ancho * $orig_alto) / $miniatura_alto;
								$dst_alto = $miniatura_alto;
								
								
							}else{
								
								$orig_x = ($orig_ancho - $miniatura_ancho) / 2;
								$orig_ancho = $miniatura_ancho;
								$dst_ancho = $miniatura_ancho;
								$dst_alto = $orig_alto;
								
							}

						}else if($orig_alto > $miniatura_alto){
							
							$dst_alto = $miniatura_alto;
							
							$orig_y = ($orig_alto - ($miniatura_alto * $orig_ancho) / $miniatura_ancho) / 2;
							$orig_alto = $miniatura_alto;
							
						}
						
					
					} /// si esta definido el alto
					//////////////////////////////////////////
					
					if (!is_dir($tnpath) && !@mkdir($tnpath, 0777)){
						$this->set_error(14);
						return false;
					}
					if (!is_writable($tnpath) && !@chmod($tnpath,0777)){
						$this->set_error(15);
						return false;
					}
					
					$img_ori = $img;
					$dst_x = $dst_y = 0;
			        if(!empty($this->thumbs_prename)){
						$img = $this->thumbs_prename . $img;
					}
					if(!empty($this->thumbs_postname)){
						$temp_file_name = split("[.]", $img);
						$img = $temp_file_name[0] . $this->thumbs_postname . "." . $temp_file_name[1];
					}
					
					if($this->thumbs_lib == "GD"){
					
						$sm_image = imagecreatetruecolor($dst_ancho, $dst_alto);
						imagecopyresampled($sm_image, $orig_image, $dst_x, $dst_y, $orig_x, $orig_y, $dst_ancho, $dst_alto, $orig_ancho, $orig_alto);
						
						if($this->file_ext == ".jpg" || $this->file_ext == ".jpeg"){
							@imagejpeg($sm_image, $tnpath . "/" . $img, 100);
						}else if($this->file_ext == ".gif"){
							@imagegif($sm_image, $tnpath . "/" . $img);
						}else if($this->file_ext == ".png"){
							@imagepng($sm_image, $tnpath . "/" . $img);
						}
						
						imagedestroy ($sm_image);
						return true;
					
					}else{ // utilizar migrify image magic
						
						$uploaded_file  = realpath($path) . "/" . $img_ori;
						$real_path =  realpath($tnpath);
						$target_file  = realpath($tnpath) . "/" . $img;
						
						$newsize = $dst_ancho . "x" . $dst_alto;
						@copy($uploaded_file, $target_file);
						
						$cmd = "mogrify -resize $newsize $target_file";     
						exec($cmd, $exec_output, $exec_retval);

						$cmd = "mv ". $real_path. "/*.mgk ". $target_file;  
						exec($cmd, $exec_output, $exec_retval);
						return true;
						//exit;
						
					}

				} /// fin si imagen es mas grande que tamaño


	  }

	// crear las miniaturas
	  function crearMiniaturas($path, $img, $tamanio, $subDir){

			
			if($this->thumbs_lib == "GD"){
			
				if (function_exists("imagecreatefromjpeg") and function_exists("imagecreatefromgif") and function_exists("imagecreatefrompng") and function_exists("imagecreatetruecolor") && function_exists("imagecopyresampled")) {
	
					if($this->file_ext == ".jpg" || $this->file_ext == ".jpeg"){
						$orig_image = @imagecreatefromjpeg($path . "/" . $img);
					}else if($this->file_ext == ".gif"){
						$orig_image = @imagecreatefromgif($path . "/" . $img);
					}else if($this->file_ext == ".png"){
						$orig_image = @imagecreatefrompng($path . "/" . $img);
					}else{
						return;
					}
					
				} else {
					$this->set_error(13);
					return false;
				}
			
			}else{ // utilizar migrify image magic
				
				$orig_image = $path . "/" . $img;
				
			}
			
			
			//$currentimagesize = @getimagesize($orig_image);	
			//$orig_ancho = $currentimagesize[0];
			//$orig_alto = $currentimagesize[1];
			$orig_ancho = @imagesx($orig_image);
			$orig_alto = @imagesy($orig_image);

			while(list($id,$tam)=each($tamanio)){
			
			$tam = split("x", $tam);

			if(empty($tam[0]) && !empty($tam[1])){
				$tam[0] = $tam[1];
				$miniatura_ancho = $tam[0];
				$miniatura_alto = 0;
			}else if(!empty($tam[0]) && empty($tam[1])){
				$miniatura_ancho = $tam[0];
				$miniatura_alto = 0;
			}else if(!empty($tam[0]) && !empty($tam[1])){
				$miniatura_ancho = $tam[0];
				$miniatura_alto = $tam[1];
			}
			
			if(!empty($subDir)){
				$tnpath = $path . '/' . $subDir . $tam[0];
			}else if(!empty($this->thumbs_prename)){
				$tnpath = $path;
			}else{
				$tnpath = $path . "/mini_". $tam[0];
			}
			
			/*if(!$this->crearMiniaturasTamano($path, $tnpath, $img, $miniatura_ancho, $miniatura_alto, $orig_image, $orig_ancho, $orig_alto)){
				return false;
			}*/
			$this->crearMiniaturasTamano($path, $tnpath, $img, $miniatura_ancho, $miniatura_alto, $orig_image, $orig_ancho, $orig_alto);
			
			}
			//@imagedestroy ($orig_image);

			//exit;



			/////////////////////////////////

	  }
	
} // fin class fileupload

?>
