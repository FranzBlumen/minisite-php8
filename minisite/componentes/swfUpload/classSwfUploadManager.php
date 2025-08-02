<?php
class swfUploadManager{
	
	var $objetoInput;
	var $objetoJava;
	var $objetoLinker;
	var $objetoUpload;
	var $maxFileSize;
	
	
	function swfUploadManager(){
		
		$this->maxFileSize=10240;
		$this->objetoUpload='';
		
		
		$this->objetoInput='
		<!-- INICIO SFW UPLOAD INPUT -->
		<div id="flashUI_archivo_video">
		<!-- The UI only gets displayed if SWFUpload loads properly -->
		<div>
		<input type="text" id="#ID#_txt"  style="border: solid 1px; background-color: #FFFFFF;" /><input id="#ID#_btnBrowse" type="button" value="Browse..." onclick="swfu_fileBrowse(swf_upload_control_#ID#)" /> (#FILESIZE_LIMIT# MB max)
		</div>
		<div class="flash" id="#ID#_fsUploadProgress">
		<!-- This is where the file progress gets shown.  SWFUpload doesn\'t update the UI directly.
		The Handlers (in handlers.js) process the upload events and make the UI updates -->
		</div>
		<input type="hidden" name="#ID#" id="#ID#" value="" />
		<!-- This is where the file ID is stored after SWFUpload uploads the file and gets the ID back from upload.php -->
		</div>
		<!-- FIN SFW UPLOAD INPUT -->
		
		';
		
		$this->objetoJava='
		<script type="text/javascript" defer="defer">
		var swf_upload_control_#ID#;
      
	        swf_upload_control_#ID# = new SWFUpload({
					// Backend settings
					upload_url: "../componentes/swfUpload/swfUpload_upload.php",	// Relative to the SWF file, you can use an absolute URL as well.
					file_post_name: "#ID#",
	
					// Flash file settings
					file_size_limit : "#FILESIZE_LIMIT#",	// #FILESIZE_LIMIT# KB
					file_types : "*.*",	// or you could use something like: "*.doc;*.wpd;*.pdf",
					file_types_description : "All Files",
					file_upload_limit : "0", // Even though I only want one file I want the user to be able to try again if an upload fails
					file_queue_limit : "1", // this isn\'t needed because the upload_limit will automatically place a queue limit
	
					file_queued_handler : swfu_fileQueued,
					file_queue_error_handler : swfu_fileQueueError,
									
					upload_progress_handler : swfu_uploadProgress,
					upload_error_handler : swfu_uploadError,
					upload_success_handler : swfu_uploadSuccess,
					upload_complete_handler : swfu_uploadComplete,
	
					// Flash Settings
					flash_url : "swfupload_f9.swf",	// Relative to this file
	
					// UI settings
					swfupload_element_id : "flashUI_#ID#",		// setting for the graceful degradation plugin
					//degraded_element_id : "degradedUI",
	
					custom_settings : {
						progress_target : "#ID#_fsUploadProgress",
						upload_successful : false
					},
									
					// Debug settings
					debug: false
			});
		</script>
		
		';
		
		
		$this->objetoLinker='
		<script type="text/javascript" defer="defer">
		
       	if(!swfu_form){
			var obj=document.getElementById(\'#ID#_txt\');
			swfu_form=obj.form;
			//DESACTIVADO SOLO EN VERSADO FRAMEWORKS
			/*swfu_form.onsubmit=function(){
			 	return swfu_doSubmit();
			}*/
		}
		
		</script>
		';
		
		
	}
	
	function displayInput($id,$return=false){
		if($return){
			return $this->generarUpload($id);
		}
		else{
			echo $this->generarUpload($id);
		}
	}
	
	function setMaxFileSize($bytes){
		$this->maxFileSize=$bytes/1000;
	}
	
	function generarUpload($id){
		$this->objetoInput=str_replace('#ID#',$id,$this->objetoInput);
		$tamanioMB=sprintf("%d",$this->maxFileSize/1000);
		$this->objetoInput=str_replace('#FILESIZE_LIMIT#',$tamanioMB,$this->objetoInput);
		$_SESSION['SWF_UPLOAD'][]=array('id'=>$id,'maxSize'=>$this->maxFileSize);
		//$this->objetoJava=str_replace('#ID#',$id,$this->objetoJava);
		//$this->objetoJava=str_replace('#FILESIZE_LIMIT#',$this->maxFileSize,$this->objetoJava);
		$this->objetoLinker=str_replace('#ID#',$id,$this->objetoLinker);
		return $this->objetoInput.$this->objetoLinker;
	}
	
	function generarObjsUpload(){
		if(isset($_SESSION['SWF_UPLOAD'])){
			foreach($_SESSION['SWF_UPLOAD'] as $item){
				$objJava=str_replace('#ID#',$item['id'],$this->objetoJava);
				$objJava=str_replace('#FILESIZE_LIMIT#',$item['maxSize'],$objJava);
				echo $objJava;
			}
		}
		$_SESSION['SWF_UPLOAD']=array();
	}
	
	function uploadFiles(){
		$rutaTmp='../../contenido/objetos/swf_upload_tmp';
		if (count($_FILES)>0) {
			foreach($_FILES as $var=>$item){
				$nombreArchivo='swfUpload_'.urlencode($item['name']);
				if(!copy($item['tmp_name'],$rutaTmp.'/'.$nombreArchivo)){
					echo "ERROR.jpg";
				}
				$nombreAnexo=$nombreArchivo.'.DAT';
				$cadenaDatos=base64_encode($var).'_'.base64_encode(serialize($item));
				$fp=fopen($rutaTmp.'/'.$nombreAnexo,"w");
				fwrite($fp,$cadenaDatos);
				fclose($fp);
				echo $nombreArchivo;
			}
		}
	}
	
	function translate(){
		$rutaTmp='../contenido/objetos/swf_upload_tmp/';
		foreach($_POST as $variable => $valor){
			if(ereg('swfUpload_',$valor)){
				$nombreAnexo=$rutaTmp.$valor.'.DAT';
				$fp=fopen($nombreAnexo,"r");
				$cadenaDatos=fread($fp,filesize($nombreAnexo));
				fclose($fp);
				$partes=explode('_',$cadenaDatos);
				$nombreVariable=base64_decode($partes[0]);
				$arrayFile=unserialize(base64_decode($partes[1]));
				$_FILES[$nombreVariable]=$arrayFile;
				$_FILES[$nombreVariable]['tmp_name']=$rutaTmp.$valor;
				//print_r($_FILES);
			}
		}
		if(rand(0,10)==5){
			$dp=opendir($rutaTmp);
			while($archivo=readdir($dp)){
				
			}
			closedir($dp);
		}
	}
	
}