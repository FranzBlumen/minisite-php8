<?php
class funciones
{

	///// funcion que inicializa el editor //////////////
	function init_editor($args = array()){


			//$QUERY_STRING_ACTUAL = $_SERVER['PHP_SELF'] . "?" . stripURL("solapa,msgx,msg,msga");
			$alturaSegura = htmlspecialchars($args['contenido']) != "" ? "100%" : "120px"; //$args['altura'];

			$class = split("[.]", $args['estiloEditor']);
			$styleClass = $class[0];
			
			?><div id="editor_<?php echo $args['nombreCampo']; ?>"><script language="javascript">
			
			var fExitoEditor_<?php  echo $args['nombreCampo']; ?> = function (oXML)
			{
				document.getElementById('editor_<?php  echo $args['nombreCampo']; ?>').innerHTML = oXML.responseText;
			}
			
			var mostrarEditor<?php echo $args['nombreCampo']; ?> = function (p, s){
			
				document.getElementById('editor_<?php  echo $args['nombreCampo']; ?>').innerHTML = "<div align='center'><img src='../control_images/loading.gif' vspace='50' alt='' /></div>";
				
				var parametros<?php echo $args['nombreCampo']; ?> = 'tipoList=mostrarEditorHTML<?php 
				
				echo "&nombreCampo=" . $args['nombreCampo'];
				echo "&IDCampo=" . $args['IDCampo'];
				echo "&idioma=" . $args['idioma'];
				echo "&tipoEditor=" . $args['tipoEditor'];
				echo "&altura=" . $args['altura'];
				echo "&estiloEditor=" . $args['estiloEditor'];
				
				echo "&contenido=" . addslashes(urlencode($args['contenido']));
				
				?>';
				var xmlhttp, bComplete = false;
				try { xmlhttp = new ActiveXObject("Msxml2.XMLHTTP"); }
				catch (e) { try { xmlhttp = new ActiveXObject("Microsoft.XMLHTTP"); }
				catch (e) { try { xmlhttp = new XMLHttpRequest(); }
				catch (e) { xmlhttp = false; }}}
				if (!xmlhttp){
					alert("XMLHTTP no disponible. Intente con un navegador mas actualizado. / XMLHTTP not available. Try a newer/better browser.");
					return false;
				}
	
				sURL = '../includes/ajax_listado.php';
				bComplete = false;
				
				xmlhttp.open('POST', sURL, true);
				xmlhttp.setRequestHeader("Method", "POST "+sURL+" HTTP/1.1");
				xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
				
				xmlhttp.onreadystatechange = function(){
					if (xmlhttp.readyState == 4 && !bComplete){
					  bComplete = true;
					  fExitoEditor_<?php  echo $args['nombreCampo']; ?>(xmlhttp);
					}
				}
				xmlhttp.send(parametros<?php echo $args['nombreCampo']; ?>);
			
			}
		  
			
			<?php
				
			if(!empty($_GET[$args['nombreCampo'] . '_mostrarEditor'])){
			
				echo "mostrarEditor" . $args['nombreCampo'] . "();";
				
			}
				
			?>
			
			</script><?php
			
			if(empty($_GET[$args['nombreCampo'] . '_mostrarEditor'])){
			
			echo "<span style=\"height:100\"><div class=\"" . $styleClass . "\" style=\"padding:10px 10px 10px 10px;border-width:1;border-style:solid;border-color:#E6E0CA;height:" . $alturaSegura . ";\" title=\"" . fra_editar . "\" onclick=\"Javascript: mostrarEditor".$args['nombreCampo']."();\">";
			//echo "<input id=\"mabid\" name=\"" . $args['nombreCampo'] . "\" type=\"hidden\" value=\"" . htmlspecialchars($args['contenido']) . "\" />";
			echo "<input id=\"" . $args['IDCampo'] . "\" name=\"" . $args['nombreCampo'] . "\" type=\"hidden\" value=\"" . htmlspecialchars($args['contenido']) . "\" />";
			echo $args['contenido'];
			echo "</div></span>";
			
			}
			
			?></div><?php
			
			

	} /// fin init_editor



	/// formatear campos de datos desde BD para mostrar ///////
	///////////////////////////////////////////////////////////
	function formatearDatoLectura($dato = "", $formato = "text"){

		switch($formato){

			case "file":
				return $dato;
				break;

			case "image":
				return $dato;
				break;

			case "hidden":
				//$dato = htmlentities($dato);
				return $dato;
				break;

			case "text":
				//$dato = htmlentities($dato);
				return html_entity_decode($dato);
				break;

			case "longText":
				//$dato = htmlentities($dato);
				return html_entity_decode($dato);
				break;

			case "editorLongText":
				return html_entity_decode($dato);
				break;

			case "date":
				if($dato != NULL){
				//// formatear fecha de BD segun formato de idioma
				$leerParte = split(substr(formatoFecha,1,1), formatoFecha);
				$leerFecha = split("-",$dato);
				$leerFechaFinal = "";
				for($l=0;$l<count($leerParte);$l++){
					if($l > 0){
						$leerFechaFinal .= "/";
					}
					if($leerParte[$l] == "d" && isset($leerFecha[2])){
						$leerFechaFinal .= $leerFecha[2];
					}else if(($leerParte[$l] == "m" || $leerParte[$l] == "M" || $leerParte[$l] == "F") && isset($leerFecha[1])){
						$leerFechaFinal .= $leerFecha[1];
					}else if(($leerParte[$l] == "Y" || $leerParte[$l] == "y") && isset($leerFecha[0])){
						$leerFechaFinal .= $leerFecha[0];
					}
				}
				}else{
					$leerFechaFinal = NULL;
				}
				return $leerFechaFinal;
				////////////////////////////////////////////////////
				break;

			case "currency":
				if($dato != NULL){
					return number_format((real) $dato, 2, '.', ''); /// numero(double), decimales, sep_decimal, sep_miles
				}else{
					return NULL;
				}
				break;

			case "int":
				if($dato != NULL){
					return (int) $dato;
				}else{
					return NULL;
				}
				break;

			case "menuSelect":
				return $dato;
				break;

			case "radioButton":
				return $dato;
				break;

			case "checkBox":
				return $dato;
				break;
			
			default:
			 	return $dato;
				break;

		} /// fin switch

	}
	///////////////////////////////////////////////////////////
	///////////////////////////////////////////////////////////
	/// formatear campos de datos desde BD para guardar ///////
	///////////////////////////////////////////////////////////
	function formatearDatoEscritura($dato = NULL, $formato = "text"){

		global $conn;
		$busquedaSeparador = array("[_VSD_]", "\[_VSD_\]");
		$reemplazoSeparador = array("{_VSD_}", "{_VSD_}");


		switch($formato){

			case "file":
				if($dato != NULL){
					return $dato;
				}else{
					return NULL;
				}
				break;

			case "image":
				if($dato != NULL){
					return $dato;
				}else{
					return NULL;
				}
				break;

			case "hidden":
				if($dato != NULL){
					$dato = str_replace($busquedaSeparador, $reemplazoSeparador, $dato);
					//$dato = $conn->qstr($dato);
					return $dato;
				}else{
					return NULL;
				}
				break;

			
			case "text":
				if($dato != NULL){
					$dato = str_replace($busquedaSeparador, $reemplazoSeparador, $dato);
					//$dato = $conn->qstr($dato);
					return htmlentities($dato);
				}else{
					return NULL;
				}
				break;

			case "longText":
				if($dato != NULL){
					$dato = str_replace($busquedaSeparador, $reemplazoSeparador, $dato);
					//$dato = $conn->qstr($dato);
					return htmlentities($dato);
				}else{
					return NULL;
				}
				break;

			case "editorLongText":
				if($dato != NULL){
					$dato = str_replace($busquedaSeparador, $reemplazoSeparador, $dato);
					//$dato = $conn->qstr($dato);
					$dato = html_entity_decode($dato);
					return htmlentities($dato);
				}else{
					return NULL;
				}
				break;

			case "date":
				if($dato != NULL){

				//// formatear fecha de BD segun formato de idioma
				$valParte = split(substr(formatoFecha,1,1), formatoFecha);
				if(strpos ($dato, "/") !== false){
					$valFecha = split("/", $dato);
				}else if(strpos ($dato, "-") !== false){
					$valFecha = split("-", $dato);
				} else if(strpos ($dato, ".") !== false){
					$valFecha = split("[.]", $dato);
				}
				for($i=0;$i<count($valParte);$i++){
					if($valParte[$i] == "d"){
						$valDia = sprintf("%02d", $valFecha[$i]);
					}else if($valParte[$i] == "m" || $valParte[$i] == "M" || $valParte[$i] == "F"){
						$valMes = sprintf("%02d", $valFecha[$i]);
					}else if($valParte[$i] == "Y" || $valParte[$i] == "y"){
						$valAnio = sprintf("%04d", $valFecha[$i]);
					}
				}
				$campoDate = $valAnio . "-" . $valMes . "-" . $valDia;

				}else{
					$campoDate = NULL;
				}
				return $campoDate;
				////////////////////////////////////////////////////
				break;

			case "currency":
				if($dato != NULL){
					return number_format((real) $dato, 2, '.', ''); /// numero(double), decimales, sep_decimal, sep_miles
				}else{
					return NULL;
				}
				break;

			case "int":
				if($dato != NULL){
					return (int) $dato;
				}else{
					return NULL;
				}
				break;

			case "menuSelect":
				if($dato != NULL){
					return $dato;
				}else{
					return NULL;
				}
				break;

			case "radioButton":
				if($dato != NULL){
					return $dato;
				}else{
					return NULL;
				}
				break;

			case "checkBox":
				$arrItems = $dato;
				$campoCheck = NULL;
				if(is_array($arrItems) AND count($arrItems) > 0){
					for ($i = 0; $i < count($arrItems); $i++){
						$campoCheck .= ($i > 0) ? ";" . $arrItems[$i] : $arrItems[$i];
					}
				}
				return $campoCheck;
				break;
				
				
			 default:
			 	return $dato;

		} /// fin switch

	}
	///////////////////////////////////////////////////////////
	///////////////////////////////////////////////////////////
	///////////////////////////////////////////////////////////


	///////////////////////////////////////////////////////////
	/// obtener el campo de formulario ////////////////////////
	function getInputField($arrContenido = array(), $arrContenidoTipo = 0, $j = 0, $i = 0, $arrCampos = NULL){


		$tagID = !empty($arrContenido['fichas'][$j]['campos'][$i]['nombre']) ? $arrContenido['fichas'][$j]['campos'][$i]['nombre'] : "";
		if($arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "text"){



		?><input name="campo_<? echo $j . "_" . $i ?>" type="text" class="box" id="<? echo $tagID; ?>" value="<? if(isset($_POST['campo_' . $j . '_' . $i])){echo $_POST['campo_' . $j . '_' . $i];}else{if(isset($arrCampos[$j][$i]['dato'])){echo $arrCampos[$j][$i]['dato'];};} ?>" size="30" maxlength="250" /><?



		}else if($arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "longText"){



		?><textarea name="campo_<? echo $j . "_" . $i ?>" rows="4" class="box" id="<? echo $tagID; ?>" style="width:100%;padding:5px 5px 5px 5px"><? if(isset($_POST['campo_' . $j . '_' . $i])){echo $_POST['campo_' . $j . '_' . $i];}else{if(isset($arrCampos[$j][$i]['dato'])){echo $arrCampos[$j][$i]['dato'];};} ?></textarea><?




		}else if($arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "editorLongText"){




		echo "&nbsp;</td></tr><tr><td colspan=\"2\" class=\"menu\">";

		if(!empty($arrContenido['editor'])){

			if(!empty($_POST['campo_' . $j . '_' . $i])){
				$args['contenido'] = $_POST['campo_' . $j . '_' . $i];
			}else if(isset($arrCampos[$j][$i]['dato'])){
				$args['contenido'] = $arrCampos[$j][$i]['dato'];
			}else{
				$args['contenido'] = "";
			}
			
			$args['nombreCampo'] = 'campo_' . $j . '_' . $i;
			$args['IDCampo'] = (!empty($arrContenido['fichas'][$j]['campos'][$i]['nombre'])) ? $arrContenido['fichas'][$j]['campos'][$i]['nombre'] : "";
			
			$args['idioma'] = prefijoLen;
			$args['estiloEditor'] = (!empty($arrContenido['editor']['estiloEditor'])) ? $arrContenido['editor']['estiloEditor'] : $estiloEditorDefault;
			$args['tipoEditor'] = (!empty($arrContenido['editor']['tipoEditor'])) ? $arrContenido['editor']['tipoEditor'] : 'full';
			$args['altura'] = 400;
			$this->init_editor($args);

		}else{
		?><textarea name="campo_<?php echo $j . "_" . $i ?>" id="campo_<?php echo $j . "_" . $i ?>" class="box" style="width:100%;height:250;padding:5px 5px 5px 5px"><?php if(!empty($_POST['campo_' . $j . '_' . $i])){echo $_POST['campo_' . $j . '_' . $i];}else{if(isset($arrCampos[$j][$i]['dato'])){echo $arrCampos[$j][$i]['dato'];};} ?></textarea><?php
		} // fin si editor

		echo "&nbsp;";


		
		
		}
		else if($arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "media" || $arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "image" || $arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "file"){
			////////////////////////  FIN CARGA DE ARCHIVOS ////////////////////////////
			
			if((!isset($arrCampos[$j][$i]['dato']) || empty($arrCampos[$j][$i]['dato'])) && (!isset($_POST['campo_' . $j . '_' . $i]) || $_POST['campo_' . $j . '_' . $i] == "")){
				
				
				////////////////// CASO DE QUE NO HAYA DATO ANTERIOR /////////////////
				
				if($arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "media"){
		
					
					////////////////////  "CASO TIPO MEDIA" //////////////////////
					
					?><div id="SWFUpload_<?php echo $j."_".$i; ?>">
					<script type="text/javascript">
						var swf_upload_control_<? echo $j . "_" . $i ?>;
				
						window.onload = function () {
							swf_upload_control_<? echo $j . "_" . $i ?> = new SWFUpload({
								// Backend settings
								<?php
								
								$dir = "";
								if(!empty($arrCampos['esCliente'])){
									$dir = "../contenido/clientes/";
								}else if(!empty($arrCampos['esObjeto'])){
									$dir = "../contenido/objetos/";
								}else{
									$dir = "../contenido/categorias/";
								}
								?>
								
								upload_target_url: "../componentes/swfupload_upload.php?id_ficha=<?php echo $j; ?>&id_campo=<?php echo $i; ?>&dir=<?php echo $dir; ?>",	// Relative to the SWF file
								//upload_target_url: "../componentes/swfupload_upload.php",	// Relative to the SWF file
								file_post_name: "SWFU_campo_<? echo $j . "_" . $i ?>",
				
								// Flash file settings
								file_size_limit : "10240000",	// 10.000 MB
								file_types : "*.gif;*.mov;*.jpg;*.jpeg;*.png;*.swf;*.flv;*.asf;*.asx;*.avi;*.mpeg;*.mpa;*.mpe;*.mpg;*.wav;*.wmv;*.mov;*.mp3;*.mp4;*.qt;*.ra;*.ram;*.rm",	// or you could use something like: "*.doc;*.wpd;*.pdf",
								file_types_description : "All Files",
								file_upload_limit : "1",
								//file_queue_limit : "1", // this isn't needed because the upload_limit will automatically place a queue limit
								begin_upload_on_queue : true,
								use_server_data_event : true,
								validate_files: false,
				
								// Event handler settings
								file_queued_handler : fileQueued,
								file_validation_handler : fileValidation,
								file_progress_handler : fileProgress,
								file_cancelled_handler : uploadCancelled,
								file_complete_handler : fileComplete,
								queue_complete_handler : queueComplete,
								error_handler : uploadError,
				
								// Flash Settings
								flash_url : "../componentes/swfupload.swf",	// Relative to this file
				
								// UI settings
								ui_function: myShowUI_<? echo $j . "_" . $i ?>,
								ui_container_id : "flashUI_<? echo $j . "_" . $i ?>",
								degraded_container_id : "degradedUI_<? echo $j . "_" . $i ?>",
				
								// Debug settings
								debug: false
							});
				
							// This is a setting that my Handlers will use. It's not part of SWFUpload
							// But I can add it to the SWFUpload object and then use it where I need to
							swf_upload_control_<? echo $j . "_" . $i ?>.addSetting("progress_target", "fsUploadProgress_<? echo $j . "_" . $i ?>")
				
						}
				
						function myShowUI_<? echo $j . "_" . $i ?>() {
							document.getElementById("btnSubmit_<? echo $j . "_" . $i ?>").onclick = doSubmit_<? echo $j . "_" . $i ?>;
							this.showUI();  // Let SWFUpload finish loading the UI.
				
						}
				
						// Called by the submit button to start the upload
						function doSubmit_<? echo $j . "_" . $i ?>() {
							try {
								swf_upload_control_<? echo $j . "_" . $i ?>.startUpload();
							} catch (ex) {
				
							}
							return false;
						}
				
						 // Called by the queue complete handler to submit the form
						function uploadDone() {
							try {
								//document.forms[0].submit();
							} catch (ex) {
								alert("Error submitting form");
							}
						}
						
					</script>
			        </div><?php
					
					?>
					<div id="flashUI_<? echo $j . "_" . $i ?>" style="display: none;">
			            <!-- The UI only gets displayed if SWFUpload loads properly -->
			            <input type="text" id="txtFileName" disabled="true" class="box" style="border: solid 1px; background-color: #FFFFFF;" /><input id="btnBrowse" type="button"  class="bot" value="Browse..." onclick="fileBrowse.apply(swf_upload_control_<? echo $j . "_" . $i ?>)" />
			            <div class="flash" id="fsUploadProgress_<? echo $j . "_" . $i ?>">
			                <!-- This is where the file progress gets shown.  SWFUpload doesn't update the UI directly.
			                    The Handlers (in handlers.js) process the upload events and make the UI updates -->
			            </div>
			            <input type="hidden" name="campo_<? echo $j . "_" . $i ?>" id="hidFileID" value="" /><!-- This is where the file ID is stored after SWFUpload uploads the file and gets the ID back from upload.php -->
			            <input type="button" value="Cancel" id="cancelbtnSubmit_<? echo $j . "_" . $i ?>" class="bot" onClick="swf_upload_control_<? echo $j . "_" . $i ?>.cancelQueue();getElementById('fsUploadProgress_<? echo $j . "_" . $i ?>').innerHTML = '';" />
			        </div>
			        <div id="degradedUI_<? echo $j . "_" . $i ?>">
			        	<input name="SWFU_campo_<? echo $j . "_" . $i ?>" type="file" class="box" id="<? echo $tagID; ?>" />
			            <input type="button" value="Upload" id="btnSubmit_<? echo $j . "_" . $i ?>" class="bot" />
			        </div>
					<?
					
					/////////////////  FIN CASO TIPO "MEDIA"  ///////////////////////
				}
				else{ 
		
					/////////////////  CASO TIPO "IMAGE" O TIPO "FILE" //////////////////////
					if(isset($arrContenido['fichas'][$j]['campos'][$i]['fileUpload']) && $arrContenido['fichas'][$j]['campos'][$i]['fileUpload']==1){
						
						//////////////  CASO DE CARGA CON PROGRESO DE ARCHIVOS ////////////////
						require_once('../componentes/swfUpload/classSwfUploadManager.php');
						$oInput=new swfUploadManager();
						$oInput->maxFileSize=10000000;
						$oInput->displayInput('campo_'.$j.'_'.$i);
						
						//////////////FIN  CASO DE CARGA CON PROGRESO DE ARCHIVOS ////////////////
						
					}
					else{
						//////////////  CASO DE CARGA ESTANDAR DE ARCHIVOS ////////////////
				?>
					<input name="campo_<? echo $j . "_" . $i ?>" type="file" value="<? if(isset($_POST['campo_' . $j . '_' . $i])){echo $_POST['campo_' . $j . '_' . $i];} ?>" class="box" id="<? echo $tagID; ?>" />
				<?
						//////////////FIN  CASO DE CARGA ESTANDAR DE ARCHIVOS ////////////////
					}
				}
		
			}else{
				
				//////////////////////  CASO DE QUE EXISTA DATO ////////////////////////////
				
				if(isset($_POST['campo_' . $j . '_' . $i])){
					$datoImageFile = $_POST['campo_' . $j . '_' . $i];
				}else if(isset($arrCampos[$j][$i]['dato'])){
					$datoImageFile = $arrCampos[$j][$i]['dato'];
				}
				if(isset($_POST['trad_campo_' . $j])){
					$tradDatoImageFile = $_POST['trad_campo_' . $j] . "&amp;id_multiple=" . $_POST['id_multiple' . $j];
				}else if(isset($arrCampos[$j]['id_traduccion'])){
					$tradDatoImageFile = $arrCampos[$j]['id_traduccion'] . "&amp;id_multiple=" . $arrCampos[$j]['id_multiple'];
				}

				if(!empty($arrCampos['esCliente'])){
					$dir = "../contenido/clientes/";
					$funcionBorrarImage = "borrarimage" . $arrContenido['fichas'][$j]['multiple'];
					$funcionBorrarFile = "borrarfile" . $arrContenido['fichas'][$j]['multiple'];
					if(tienePermisos("CONFIGURACION", "clientes", $arrContenidoTipo, "E")){
						$iconoBorrar = "<img src=\"../control_images/div_vert.gif\" width=\"2\" height=\"17\" hspace=\"5\" align=\"middle\" alt=\"\" /><a href=\"JavaScript: rusure('" . msg_rusure_archivo . "','" . $datoImageFile . "','" . $_SERVER['PHP_SELF'] . "?accion=" . $funcionBorrarImage . "&amp;id_item=" . $tradDatoImageFile . "&amp;id_ficha=" . $j . "&amp;id_campo=" . $i . "&amp;solapa=" . $arrContenido['fichas'][$j]['solapa'] . "')\" class=\"accion\"><img src=\"../control_images/icon_eliminar.gif\" alt=\"" . fra_eliminar . "\" border=\"0\" align=\"middle\" /></a>";
					}else{
						$iconoBorrar = "";
					}
				}else if(!empty($arrCampos['esObjeto'])){
					$dir = "../contenido/objetos/";
					$funcionBorrarImage = "borrarimage" . $arrContenido['fichas'][$j]['multiple'];
					$funcionBorrarFile = "borrarfile" . $arrContenido['fichas'][$j]['multiple'];
					if(tienePermisos("CONTENIDO", "objetos", $arrContenidoTipo, "E")){
						$iconoBorrar = "<img src=\"../control_images/div_vert.gif\" width=\"2\" height=\"17\" hspace=\"5\" align=\"middle\" alt=\"\" /><a href=\"JavaScript: rusure('" . msg_rusure_archivo . "','" . $datoImageFile . "','" . $_SERVER['PHP_SELF'] . "?accion=" . $funcionBorrarImage . "&amp;id_item=" . $tradDatoImageFile . "&amp;id_ficha=" . $j . "&amp;id_campo=" . $i . "&amp;solapa=" . $arrContenido['fichas'][$j]['solapa'] . "')\" class=\"accion\"><img src=\"../control_images/icon_eliminar.gif\" alt=\"" . fra_eliminar . "\" border=\"0\" align=\"middle\" /></a>";
					}else{
						$iconoBorrar = "";
					}
				}else{
					$dir = "../contenido/categorias/";
					$funcionBorrarImage = "borrarimage" . $arrContenido['fichas'][$j]['multiple'];
					$funcionBorrarFile = "borrarfile" . $arrContenido['fichas'][$j]['multiple'];
					if(tienePermisos("CONTENIDO", "grupos", $arrContenidoTipo, "E")){
						$iconoBorrar = "<img src=\"../control_images/div_vert.gif\" width=\"2\" height=\"17\" hspace=\"5\" align=\"middle\" alt=\"\" /><a href=\"JavaScript: rusure('" . msg_rusure_archivo . "','" . $datoImageFile . "','" . $_SERVER['PHP_SELF'] . "?accion=" . $funcionBorrarFile . "&amp;id_item=" . $tradDatoImageFile . "&amp;id_ficha=" . $j . "&amp;id_campo=" . $i . "&amp;solapa=" . $arrContenido['fichas'][$j]['solapa'] . "')\" class=\"accion\"><img src=\"../control_images/icon_eliminar.gif\" alt=\"" . fra_eliminar . "\" border=\"0\" align=\"middle\" /></a>";
					}else{
						$iconoBorrar = "";
					}
				}


				if($arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "media" || $arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "image"){
					echo " <a href=\"Javascript: " . detalle_imagen($dir . $datoImageFile) . "\" class=\"menu\" title=\"" . tex_ver . "\"><b>" . $datoImageFile . "</b></a>";
					echo $iconoBorrar;
					echo "<input name=\"campo_" . $j . "_" . $i . "\" type=\"hidden\" id=\"campo_" . $j . "_" . $i . "\" value=\"" . $datoImageFile . "\" />";
				}else{
					if(is_file($dir.$datoImageFile)){
						$linkDownload = $dir.$datoImageFile;
					}else{
						$linkDownload = "#";
					}
					
					echo " <a href=\"" . $linkDownload . "\" class=\"menu\" title=\"" . tex_ver . "\"><b>" . $datoImageFile . "</b></a>";
					echo $iconoBorrar;
					echo "<input name=\"campo_" . $j . "_" . $i . "\" type=\"hidden\" id=\"campo_" . $j . "_" . $i . "\" value=\"" . $datoImageFile . "\" />";
					
				}
			}
		////////////////////////  FIN CARGA DE ARCHIVOS ////////////////////////////

		}else if($arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "date"){




		?><script language="javascript">
		addCalendar("calendar_<? echo $j . "_" . $i ?>", "<? echo $arrContenido['fichas'][$j]['campos'][$i]['nombre']; ?>", "campo_<? echo $j . "_" . $i ?>", "ficha_<? echo $j ?>");
		setColor("#71A4D7", "#E6E0CA", "#ECE9D8", "#F9F8F2", "#23507C", "#E6E0CA", "#ffffff");
		setFontColor("#F9F8F2", "#000000", "#333333", "#ffffff", "#23507C");
		</script>
        <input name="campo_<? echo $j . "_" . $i ?>" onClick="Javascript: showCal('calendar_<? echo $j . "_" . $i ?>');" type="text" value="<? if(isset($_POST['campo_' . $j . '_' . $i])){echo $_POST['campo_' . $j . '_' . $i];}else{if(isset($arrCampos[$j][$i]['dato'])){echo $arrCampos[$j][$i]['dato'];};} ?>" class="box" id="<? echo $tagID; ?>" size="15" maxlength="10" />
        <a href="Javascript: showCal('calendar_<? echo $j . "_" . $i ?>')"><img src="../control/contenido/images/icon_cal.gif" border="0" align="absmiddle" alt="" /></a> <span class="status"><? //echo formatoFechaEj ?></span><?




		}else if($arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "int"){




		?><input name="campo_<? echo $j . "_" . $i ?>" type="text" value="<? if(isset($_POST['campo_' . $j . '_' . $i])){echo $_POST['campo_' . $j . '_' . $i];}else{if(isset($arrCampos[$j][$i]['dato'])){echo $arrCampos[$j][$i]['dato'];};} ?>" class="box" id="<? echo $tagID; ?>" size="15" maxlength="150" /><?




		}else if($arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "currency"){




		?><input name="campo_<? echo $j . "_" . $i ?>" type="text" value="<? if(isset($_POST['campo_' . $j . '_' . $i])){echo $_POST['campo_' . $j . '_' . $i];}else{if(isset($arrCampos[$j][$i]['dato'])){echo $arrCampos[$j][$i]['dato'];};} ?>" class="box" id="<? echo $tagID; ?>" size="15" maxlength="150" /><?




		}else if($arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "menuSelect" && isset($arrContenido['fichas'][$j]['campos'][$i]['origen']) && is_array($arrContenido['fichas'][$j]['campos'][$i]['origen'])){




		?><select name="campo_<? echo $j . "_" . $i ?>" id="<? echo $tagID; ?>" class="box"><?php

		while(list($id, $valor) = each($arrContenido['fichas'][$j]['campos'][$i]['origen'])){

		?><option value="<? echo $id ?>" <? if(isset($_POST['campo_' . $j . '_' . $i])){if($_POST['campo_' . $j . '_' . $i] == $id){echo "selected";};}else{if(isset($arrCampos[$j][$i]['dato']) && $arrCampos[$j][$i]['dato'] == $id){echo "selected";};} ?>><? echo $valor ?></option><?

		}

		?></select><?




		}else if($arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "radioButton" && isset($arrContenido['fichas'][$j]['campos'][$i]['origen']) && is_array($arrContenido['fichas'][$j]['campos'][$i]['origen'])){




		$control = true;
		while(list($id, $valor) = each($arrContenido['fichas'][$j]['campos'][$i]['origen'])){

		$valoresRadioButton = "";
		if(isset($_POST['campo_' . $j . '_' . $i]) && $_POST['campo_' . $j . '_' . $i] == $id){

			$valoresRadioButton = "checked";

		}else if(isset($arrCampos[$j][$i]['dato']) && $arrCampos[$j][$i]['dato'] == $id){

			$valoresRadioButton = "checked";

		}elseif($control){

			$valoresRadioButton = "checked";

		}

		?><div style="display:block;float:left;padding-right:20px;width:200px;vertical-align:middle;"><span style="display:block;float:left"><input name="campo_<? echo $j . "_" . $i ?>" id="<?php echo $j . "_" . $i ."_".$id ?>" type="radio" value="<?php echo $id ?>" <? echo $valoresRadioButton ?> /></span>
        <label for="<?php echo $j . "_" . $i."_".$id ?>" style="display:block;float:left;margin-left:2px;"><?php echo $valor ?></label></div><?
  	    $control = false;

		}




		}else if($arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "checkBox" && isset($arrContenido['fichas'][$j]['campos'][$i]['origen']) && is_array($arrContenido['fichas'][$j]['campos'][$i]['origen'])){




		$valoresCheckBox = array();
		if(isset($_POST['campo_' . $j . '_' . $i]) && $_POST['campo_' . $j . '_' . $i] != ""){
			if(is_array($_POST['campo_' . $j . '_' . $i])){
				$valoresCheckBox = $_POST['campo_' . $j . '_' . $i];
			}else{
				$valoresCheckBox = split(";", $_POST['campo_' . $j . '_' . $i]);
			}
		}else if(isset($arrCampos[$j][$i]['dato']) && $arrCampos[$j][$i]['dato'] != ""){
			$valoresCheckBox = split(";", $arrCampos[$j][$i]['dato']);
		}else{
			$valoresCheckBox = NULL;
		}
		while(list($id, $valor) = each($arrContenido['fichas'][$j]['campos'][$i]['origen'])){
		if(isset($valoresCheckBox) && in_array($id, $valoresCheckBox) && !empty($valoresCheckBox)){
			$check = "checked";
		}else{
			$check = "";
		}
		?><div style="display:block;float:left;padding-right:20px;width:200px;vertical-align:middle;"><span style="display:block;float:left"><input name="campo_<? echo $j . "_" . $i ?>[]" id="<?php echo $j . "_" . $i ."_".$id ?>" type="checkbox" value="<?php echo $id ?>" <? echo $check ?> /></span>
        <label for="<?php echo $j . "_" . $i ."_".$id ?>" style="display:block;float:left;margin-left:2px;"><?php echo $valor ?></label></div><?

	    }




		}else if($arrContenido['fichas'][$j]['campos'][$i]['tipo'] == "hidden"){


		if(isset($_POST['campo_' . $j . '_' . $i])){
			echo $_POST['campo_' . $j . '_' . $i];
		}else{
			if(isset($arrCampos[$j][$i]['dato'])){
				echo $arrCampos[$j][$i]['dato'];
			}
		}
		


		} /// fin tipos de datos



		if(!empty($arrContenido['fichas'][$j]['campos'][$i]['esRequerido']) || ($j == 0 && $i == 0)){

		?><span class="error">&nbsp;*</span><?

		}
		if(!empty($arrContenido['fichas'][$j]['campos'][$i]['texto'])){

		?><span class="status">&nbsp;<?php echo $arrContenido['fichas'][$j]['campos'][$i]['texto']; ?></span><?

		}


	} /// fin funcion
	///////////////////////////////////////////////////////////
	///////////////////////////////////////////////////////////
	///////////////////////////////////////////////////////////

	//// armar validacion segun tipo de campo requerido
	function armarValidacionClientes($tipoUser, $i, $j){
		global $clientes;

		$validarQue = "";
		if(!empty($clientes[$tipoUser]['fichas'][$i]['campos'][$j]['esRequerido']) || ($i == 0 && $j == 0)){
			$validarQue .= "R";
		}
		if(!empty($clientes[$tipoUser]['fichas'][$i]['campos'][$j]['esEmail'])){
			$validarQue .= "isEmail";
		}
		if(!empty($clientes[$tipoUser]['fichas'][$i]['campos'][$j]['esNumero'])){
			$validarQue .= "isNaN";
		}
		if(!empty($clientes[$tipoUser]['fichas'][$i]['campos'][$j]['esFecha'])){
			$validarQue .= "isDate";
		}
		if(!empty($clientes[$tipoUser]['fichas'][$i]['campos'][$j]['esNumeroEntre'])){
			$validarQue .= "inRange " . $clientes[$tipoUser]['fichas'][$i]['campos'][$j]['esNumeroEntre'];
		}
		return $validarQue;
	}

	///////////////////////////////////////////////////////////
	
	//// armar validacion segun tipo de campo requerido
	function armarValidacionContenidos($tipoObj, $i, $j){
		global $contenidos;

		$validarQue = "";
		if(!empty($contenidos[$tipoObj]['fichas'][$i]['campos'][$j]['esRequerido']) || ($i == 0 && $j == 0)){
			$validarQue .= "R";
		}
		if(!empty($contenidos[$tipoObj]['fichas'][$i]['campos'][$j]['esEmail'])){
			$validarQue .= "isEmail";
		}
		if(!empty($contenidos[$tipoObj]['fichas'][$i]['campos'][$j]['esNumero'])){
			$validarQue .= "isNaN";
		}
		if(!empty($contenidos[$tipoObj]['fichas'][$i]['campos'][$j]['esFecha'])){
			$validarQue .= "isDate";
		}
		if(!empty($contenidos[$tipoObj]['fichas'][$i]['campos'][$j]['esNumeroEntre'])){
			$validarQue .= "inRange " . $contenidos[$tipoObj]['fichas'][$i]['campos'][$j]['esNumeroEntre'];
		}
		return $validarQue;
	}

	///////////////////////////////////////////////////////////

	//// armar validacion segun tipo de campo requerido
	function armarValidacionObjetos($tipoObj, $i, $j){
		global $objetos;

		$validarQue = "";
		if(!empty($objetos[$tipoObj]['fichas'][$i]['campos'][$j]['esRequerido']) || ($i == 0 && $j == 0)){
			$validarQue .= "R";
		}
		if(!empty($objetos[$tipoObj]['fichas'][$i]['campos'][$j]['esEmail'])){
			$validarQue .= "isEmail";
		}
		if(!empty($objetos[$tipoObj]['fichas'][$i]['campos'][$j]['esNumero'])){
			$validarQue .= "isNaN";
		}
		if(!empty($objetos[$tipoObj]['fichas'][$i]['campos'][$j]['esFecha'])){
			$validarQue .= "isDate";
		}
		if(!empty($objetos[$tipoObj]['fichas'][$i]['campos'][$j]['esNumeroEntre'])){
			$validarQue .= "inRange " . $objetos[$tipoObj]['fichas'][$i]['campos'][$j]['esNumeroEntre'];
		}
		return $validarQue;
	}

	///////////////////////////////////////////////////////////




} /// fin clase funciones
////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////

// devuelve el prefijo del idioma actual
function getIdioma(){

	return prefijoLen;

} // fin funcion getIdioma



function stripURL($var_strip){
     $query = "";
     $reemplazos = split(",", $var_strip);
	 if (!empty($_SERVER['QUERY_STRING'])) {
            $params = explode("&", $_SERVER['QUERY_STRING']);
            $newParams = array();
            foreach ($params as $param) {
                $push = true;
				for($i=0; $i<count($reemplazos); $i++){
					$reem = $reemplazos[$i];
				  	if (stristr($param, "$reem") == true) {
                       	$push = false;
						//echo "param: " . $param . "<br />";
                   	}
				}
				if($push){
					array_push($newParams, $param);
				}
            }
            //echo "--->".count($newParams);
			if (count($newParams) > 0) {
                $query = implode("&", $newParams);
            }
        }
        return  $query;
} ///// fin de stripURL

/// devuelve el texto (para abrir una ventana) para el evento onClick dada una imagen
function detalle_imagen($img, $titulo = ""){

	if($img != "" && is_file($img) && file_exists($img) && function_exists("getimagesize")){
		$scroll = "no";
		$size_img = @getimagesize("$img");
		if($size_img[0] > 778){
			$scroll = "yes";
			$size_img[0] = 778;
		}
		if($size_img[1] > 550){
			$scroll = "yes";
			$size_img[1] = 600;
			$size_img[0] += 25;
		}

		if(empty($size_img[0])){
			$size_img[0] = 320;
			$size_img[1] = 240;
		}
		$onClick = "openBrWindow('../control/contenido/detalle_imagen.php?imagen=" . $img . "&amp;titulo=" . urlencode($titulo) . "','','scrollbars=" . $scroll . ",width=" . $size_img[0] . ",height=" . $size_img[1] . "')";

		return $onClick;
	}else{
		return "";
	}

}

/////////// FUNCION GENERICA PARA ACTIVAR UN ITEM
function activar($tabla, $campoId, $id, $valorActiva, $nombreCampo = "activa")
{
	global $conn;
	if($valorActiva != 0 && $valorActiva != 1){
		$valorActiva = 0;
	}
	if($id > 0){

    	$rs = $conn->Execute("SELECT * FROM " . $tabla . " WHERE " . $campoId . " = " . $id);
    	$array_add = array();
			$array_add[$nombreCampo] = $valorActiva;
    	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
    	$conn->Execute($insertSQL);
    	$rs->Close();
	}
}
/////////// FUNCION GENERICA PARA BORRAR UN ITEM
function borrar($tabla, $campoId, $id)
{
	global $conn;
	if((int) $id > 0){

    	$rs = $conn->Execute("DELETE FROM " . $tabla . " WHERE " . $campoId . " = " . $id);
		$rs = $conn->Execute("OPTIMIZE TABLE " . $tabla);
	}
}

///// funcion para formatear una fecha a mysql
function to_mysql($fecha){
        if (!empty($fecha)){
            list( $dia, $mes, $year ) = split( '[/.-]', $fecha);
            return "$year-$mes-$dia";
        }
        return;
}

////////////// devuelve el proximo autoindex
function get_next_id($tabla){
     global $conn;

     $row = $conn->Execute("SHOW TABLE STATUS LIKE '$tabla'");
     $auto_increment = $row->fields["Auto_increment"];
     return $auto_increment;
}

////////////// Devuelve el caracter separador de url segun si encuentra el caracter '?'
function urlConcat($url = ""){

	if(strstr ($url, '?')){
		//return "&";
		return "&amp;";
	}else{
		return "?";
	}

}


//////////////////////////////////////////////////////////////////////
////////////////// FUNCIONES PARA BORRAR OBJETO //////////////////////
function borrarObjeto($id_prod = 0){

	global $conn, $objetos;

	if((int) $id_prod > 0){

		////////// fichas 0 y 1 /////////////////////////////////////////
		//$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_asignacion," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_asignacion.id_contenido AND " . preDB . "objetos_asignacion.id_multiple = " . preDB . "objetos_traduccion.id_multiple AND " . preDB . "objetos.id_contenido = " . $id_prod);
		$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . $id_prod);
		$arrDatosL = split("\[_VSD_\]",$rs->fields['dato']);
		while(!$rs->EOF){ /// por cada dato

			$idContenidos = $rs->fields['id_tipo'];
			$id_ficha = $rs->fields['id_ficha'];
			$id_multiple = $rs->fields['id_contenido'];
			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);

			reset($objetos[$idContenidos]['fichas'][$id_ficha]['campos']);
			while (list ($id_campo, $vals) = each ($objetos[$idContenidos]['fichas'][$id_ficha]['campos'])) {
				if($objetos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['tipo'] == "image" || $objetos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['tipo'] == "file"){


					$img_borrar = "../contenido/objetos/" . $arrDatos[$id_campo];
					@unlink($img_borrar);

					if(isset($objetos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
						while(list($id,$tam) = each($objetos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
							$tamaniomini = split("x",$tam);
							$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
							$img_borrar = "../contenido/objetos/mini_" . $tam . "/" . $arrDatos[$id_campo];
							@unlink($img_borrar);
						}
					}

				}
			}
			$rs3 = $conn->Execute("DELETE FROM " . preDB . "objetos_traduccion WHERE id_contenido = " . $id_multiple);
			
			

		$rs->MoveNext();
		} /// fin por cada dato
		$rs->Close();
		
		$rs = $conn->Execute("DELETE FROM " . preDB . "objetos WHERE id_contenido = " . $id_prod);
		$rs = $conn->Execute("DELETE FROM " . preDB . "objetos_asignacion WHERE id_contenido = " . $id_prod);
		
		$rsr3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "objetos," . preDB . "objetos_asignacion," . preDB . "objetos_traduccion");
		
		logs("Eliminó ".$objetos[$idContenidos]['nombre'].": " . $arrDatosL[0]);		
		
		if(isset($idContenidos)){
			return $idContenidos;
		}else{
			return;
		}

	}else{ /// si id_prod no > 0
		return false;
	}
} /// fin funcion borrarObjeto
//////////////////////////////////////////////////////////////////////////////////////////

//////////////////////////////////////////////////////////////////////
////////////////// FUNCIONES PARA BORRAR USUARIOS ////////////////////
function borrarCliente($id_prod = 0){

	global $conn, $clientes;

	if((int) $id_prod > 0){

		////////// fichas 0 y 1 /////////////////////////////////////////
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios.id_usuario = " . $id_prod);
		$arrDatosL = split("\[_VSD_\]",$rs->fields['dato']);
		while(!$rs->EOF){ /// por cada dato

			$idContenidos = $rs->fields['id_tipo'];
			$id_ficha = $rs->fields['id_ficha'];
			$id_multiple = $rs->fields['id_usuario'];
			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);

			reset($clientes[$idContenidos]['fichas'][$id_ficha]['campos']);
			while (list ($id_campo, $vals) = each ($clientes[$idContenidos]['fichas'][$id_ficha]['campos'])) {
				if($clientes[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['tipo'] == "image" || $clientes[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['tipo'] == "file"){


					$img_borrar = "../contenido/clientes/" . $arrDatos[$id_campo];
					@unlink($img_borrar);

					if(isset($clientes[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
						while(list($id,$tam) = each($clientes[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
							$tamaniomini = split("x",$tam);
							$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
							$img_borrar = "../contenido/clientes/mini_" . $tam . "/" . $arrDatos[$id_campo];
							@unlink($img_borrar);
						}
					}

				}
			}
			$rs3 = $conn->Execute("DELETE FROM " . preDB . "usuarios_traduccion WHERE id_usuario = " . $id_multiple);
			
			

		$rs->MoveNext();
		} /// fin por cada dato
		$rs->Close();
		
		$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios WHERE id_usuario = " . $id_prod);
		$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios_asignacion WHERE id_usuario = " . $id_prod);
		$rs = $conn->Execute("DELETE FROM " . preDB . "news_grupos_asignacion WHERE id_usuario = " . $id_prod);

		$rsr3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "usuarios," . preDB . "usuarios_asignacion," . preDB . "usuarios_traduccion," . preDB . "news_grupos_asignacion");
		
		logs("Eliminó ".$clientes[$idContenidos]['nombre'].": " . $arrDatosL[0]);

		if(isset($idContenidos)){
			return $idContenidos;
		}else{
			return;
		}

	}else{ /// si id_prod no > 0
		return false;
	}
} /// fin funcion borrarObjeto
//////////////////////////////////////////////////////////////////////////////////////////

function borrar_ficha($id_multiple = 0, $tipo="CTDO"){

	global $conn, $contenidos, $objetos, $clientes, $modulos;

	if((int) $id_multiple > 0){

	if($tipo == "USER"){

		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_multiple = " . $id_multiple);
		while(!$rs->EOF){ /// por cada dato

			$tipoUser = $_SESSION['sess_tipoUser'];
			$id_ficha = $rs->fields['id_ficha'];
			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);

			reset($clientes[$tipoUser]['fichas'][$id_ficha]['campos']);
			while (list ($id_campo, $vals) = each ($clientes[$tipoUser]['fichas'][$id_ficha]['campos'])) {
				if($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$id_campo]['tipo'] == "image" || $clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$id_campo]['tipo'] == "file"){


					$img_borrar = "../contenido/clientes/" . $arrDatos[$id_campo];
					@unlink($img_borrar);

					if(isset($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
						while(list($id,$tam) = each($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
							$tamaniomini = split("x",$tam);
							$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
							$img_borrar = "../contenido/clientes/mini_" . $tam . "/" . $arrDatos[$id_campo];
							@unlink($img_borrar);
						}
					}

				}
			}

		$rs->MoveNext();
		} /// fin por cada dato
		$rs->Close();
		
		logs("Eliminó ".$arrDatos[0] . " de " . $clientes[$tipoUser]['nombre'].": ".$clientes[$tipoUser]['fichas'][$id_ficha]['nombre']);
		
		return true;

	}else if($tipo == "CTDO"){

		$id_cat = (int) $_SESSION['sess_id_cat_BO'];
		$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . (int) $id_cat);
		$arrDatosL = split("\[_VSD_\]",$rsc->fields['dato']);
		$nombrecat = $arrDatosL[0];
		$id_tipo = $rsc->fields['id_tipo'];
		$rsc->Close();
		
		$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_multiple = " . $id_multiple);
		
		while(!$rs->EOF){ /// por cada dato

			$idContenidos = $_SESSION['sess_idContenidos'];
			$id_ficha = $rs->fields['id_ficha'];
			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);

			reset($contenidos[$idContenidos]['fichas'][$id_ficha]['campos']);
			while (list ($id_campo, $vals) = each ($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'])) {
				if($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['tipo'] == "image" || $contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['tipo'] == "file"){


					$img_borrar = "../contenido/categorias/" . $arrDatos[$id_campo];
					@unlink($img_borrar);

					if(isset($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
						while(list($id,$tam) = each($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
							$tamaniomini = split("x",$tam);
							$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
							$img_borrar = "../contenido/categorias/mini_" . $tam . "/" . $arrDatos[$id_campo];
							@unlink($img_borrar);
						}
					}

				}
			}
			

		$rs->MoveNext();
		} /// fin por cada dato
		$rs->Close();
		
		logs("Eliminó ".$arrDatos[0] . " de " . $modulos['CONTENIDO']['grupo'][$id_tipo]['nombre'] . ": ".$nombrecat . " - " . $contenidos[$idContenidos]['fichas'][$id_ficha]['nombre']);
		
		return true;

	}else{ // si es producto

		$id_prod = (int) $_SESSION['sess_id_cat_BO'];
		$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $id_prod);
		$arrDatosL = split("\[_VSD_\]",$rsc->fields['dato']);
		$nombreobj = $arrDatosL[0];
		$id_tipo = $rsc->fields['id_tipo'];
		$rsc->Close();
		
		$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_multiple = " . $id_multiple);
		
		while(!$rs->EOF){ /// por cada dato

			$idContenidos = $_SESSION['sess_tipoObj'];
			$id_ficha = $rs->fields['id_ficha'];
			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);

			reset($objetos[$idContenidos]['fichas'][$id_ficha]['campos']);
			while (list ($id_campo, $vals) = each ($objetos[$idContenidos]['fichas'][$id_ficha]['campos'])) {
				if($objetos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['tipo'] == "image" || $objetos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['tipo'] == "file"){


					$img_borrar = "../contenido/objetos/" . $arrDatos[$id_campo];
					@unlink($img_borrar);

					if(isset($objetos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
						while(list($id,$tam) = each($objetos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
							$tamaniomini = split("x",$tam);
							$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
							$img_borrar = "../contenido/objetos/mini_" . $tam . "/" . $arrDatos[$id_campo];
							@unlink($img_borrar);
						}
					}

				}
			}
			
			

		$rs->MoveNext();
		} /// fin por cada dato
		$rs->Close();
		
		logs("Eliminó ".$arrDatos[0] . " de " . $objetos[$idContenidos]['nombre'] . ": ".$nombreobj . " - " . $objetos[$idContenidos]['fichas'][$id_ficha]['nombre']);
		
		return true;

	} // fin si es producto

	}else{ /// si id_multiple no > 0
		return false;
	}
} /// fin funcion borrar_ficha





// borra los datos de una ficha de la tabla contenido_asignacion
function desvincular_ficha($id_multiple, $id_contenido, $tipo="CTDO")
{
	global $conn, $clientes, $objetos;
	if($id_multiple > 0){

	if($tipo == "USER"){
		
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_multiple = " . $id_multiple);
		$tipoUser = $_SESSION['sess_tipoUser'];
		$id_ficha = $rs->fields['id_ficha'];
		$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
		logs("Desvinculó ".$arrDatos[0] . " de " . $clientes[$tipoUser]['nombre']." - ".$clientes[$tipoUser]['fichas'][$id_ficha]['nombre']);
		
		$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios_asignacion WHERE id_multiple=" . $id_multiple . " AND id_usuario = " . $id_contenido);
		$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "usuarios_asignacion");
	}else if($tipo == "CTDO"){
		
		$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . (int) $id_contenido);
		$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
		$nombrecat = $arrDatos[0];
		$idTipoCat = $rsc->fields['id_tipo'];
		$rsc->Close();
		
		$arrDatos = array();
		$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_multiple = " . $id_multiple);
		$id_ficha = $rs->fields['id_ficha'];
		$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
		logs("Desvinculó ".$arrDatos[0] . " de " . $modulos['CONTENIDO']['grupo'][$idTipoCat]['nombre'].": ".$nombrecat." - ".$contenidos[$modulos['CONTENIDO']['grupo'][$idTipoCat]['contenidos']]['fichas'][$id_ficha]['nombre']);
		
		$rs = $conn->Execute("DELETE FROM " . preDB . "contenido_asignacion WHERE id_multiple=" . $id_multiple . " AND id_contenido = " . $id_contenido);
		$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "contenido_asignacion");
	}else{
		
		$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $id_contenido);
		$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
		$nombreobj = $arrDatos[0];
		$tipoObj = $rsc->fields['id_tipo'];
		$rsc->Close();
		
		$arrDatos = array();
		$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_multiple = " . $id_multiple);
		$id_ficha = $rs->fields['id_ficha'];
		$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
		logs("Desvinculó ".$arrDatos[0] . " de " . $objetos[$tipoObj]['nombre'].": ".$nombreobj." - ".$objetos[$tipoObj]['fichas'][$id_ficha]['nombre']);
		
		$rs = $conn->Execute("DELETE FROM " . preDB . "objetos_asignacion WHERE id_multiple=" . $id_multiple . " AND id_contenido = " . $id_contenido);
		$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "objetos_asignacion");
	}
	}
	return;

}

/// funcion para averiguar si el modulo está seteado ///
/// si existe el archivo home y el directorio        ///
/// y si el usuario tiene permisos					 ///
function existeModulo($nombreModulo){

	global $modulos, $permisos;
	if(!empty($modulos[$nombreModulo]) && (!empty($permisos[$nombreModulo]) || ($permisos['level'] == "root" || $permisos['level'] == "admin"))){
		$nombreModulo = strtolower($nombreModulo);
		if(file_exists("../control/" . $nombreModulo . ".php")){
			return true;
		}else{
			return false;
		}
	}else{
		return false;
	}

}


/// para los tipos de datos menuSelect, radioButton y checkBox
/// devuelve un array de la forma $array[ID] = VALOR
/// para usar como par clave/valor o label en dichos tipos de datos
function origenDatosTiposEspeciales($query = ""){
	global $conn;
	if(!empty($query)){
		if($rs = $conn->Execute($query)){
		if($rs->RecordCount() > 0){

			while(!$rs->EOF){
				$arrDatos[$rs->fields[0]] = $rs->fields[1];
				$rs->MoveNext();
			}
			return $arrDatos;

		}else{
			return false;
		}
		}else{
			return false;
		}
	}else{
		return false;
	}
}
/////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////


/// abre plantilla de mail para confeccion de mail de contacto ///
function leer_archivo($archivo, $parametro="", $reemplazo="")
{

	if (file_exists ($archivo) AND is_file($archivo)){
    	$linea = "";
		$fc = fopen("$archivo", "r+");
    	while (!feof($fc)) {
    		$linea .= fgets($fc, 4096);
    	}
		if ($reemplazo != "" AND $parametro != ""){
			$buffer = str_replace ($parametro, $reemplazo, $linea);
		}

		fclose ($fc);
			return $buffer;
    }

} /// fin leer_archivo



/////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////
//					FUNCIONES FRONT END 					   //
/////////////////////////////////////////////////////////////////
// devuelve el tag select tipo menu
// parametros: origen, class
function tagMenuSelect($param = array()){

	$props = "";

	if(isset($param['origen']) && is_array($param['origen']) && count($param['origen']) > 0){

		if(isset($param['nombre'])){
			$props .= " name=\"" . $param['nombre'] . "\" id=\"" . $param['nombre'] . "\"";
		}else{
			$props .= " name=\"select001\" id=\"select001\"";
		}
		if(isset($param['class'])){
			$props .= " class=\"" . $param['class'] . "\"";
		}else{
			$props .= " class=\"box\"";
		}

		echo "<select " . $props . ">";
		if(isset($param['origenExtra']) && is_array($param['origenExtra'])){
			while(list($id, $valor) = each($param['origenExtra'])){
			if(isset($param['idSelected']) && $param['idSelected'] == $id){
				$selected = "selected";
			}else{
				$selected = "";
			}
			  echo "<option value=\"" . $id . "\" " . $selected . ">" . $valor . "</option>";
			}
		}
		if(isset($param['origen']) && is_array($param['origen'])){
			while(list($id, $valor) = each($param['origen'])){
			if(isset($param['idSelected']) && $param['idSelected'] == $id){
				$selected = "selected";
			}else{
				$selected = "";
			}
			  echo "<option value=\"" . $id . "\" " . $selected . ">" . $valor . "</option>";
			}
		}
		echo "</select>";
	}

}

// devuelve el tag img u object segun si es swf o iamgen
// parametros: src, width, height, align, hspace, vspace, alt
function tagIMG($param = array()){

	if(isset($param['src']) && is_file($param['src'])){

	$img = $param['src'];

	$size_img = @getimagesize("$img"); // obtener tamaño verdadero
	if(empty($size_img[0])){
		$size_img[0] = 320;
		$size_img[1] = 240;
		$size_img_x_js = 320;
		$size_img_y_js = 240;
	}


	$paramImg = "";
	if(isset($param['width'])){
		$paramImg .= " width=\"" . $param['width'] . "\"";
		$size_img_x_js = $param['width'];
		if(!isset($param['height'])){
			$ratioAlto = $size_img[1] * ($param['width'] / $size_img[0]);
			$paramImg .= " height=\"" . $ratioAlto . "\"";
			$size_img_y_js = $ratioAlto;
		}
	}

	if(isset($param['height'])){
		$paramImg .= " height=\"" . $param['height'] . "\"";
		$size_img_y_js = $param['height'];
		if(!isset($param['width'])){
			$ratioAncho = $size_img[0] * ($param['height'] / $size_img[1]);
			$paramImg .= " width=\"" . $ratioAncho . "\"";
			$size_img_x_js = $ratioAncho;

		}
	}
	if(!isset($param['height']) && !isset($param['width'])){
		$paramImg .= " width=\"" . $size_img[0] . "\"";
		$paramImg .= " height=\"" . $size_img[1] . "\"";
		$size_img_x_js = $size_img[0];
		$size_img_y_js = $size_img[1];
	}

	if(isset($param['align'])){
		$paramImg .= " align=\"" . $param['align'] . "\"";
	}
	if(isset($param['vspace'])){
		$paramImg .= " vspace=\"" . $param['vspace'] . "\"";
	}
	if(isset($param['hspace'])){
		$paramImg .= " hspace=\"" . $param['hspace'] . "\"";
	}
	if(isset($param['alt'])){
		$paramImg .= " alt=\"" . $param['alt'] . "\" title=\"" . $param['alt'] . "\"";
	}
	$tagID = "";
	if(isset($param['id'])){
		$paramImg .= " id=\"" . $param['id'] . "\"";
		$tagID = $param['id'];
	}
	
	$ext = split("[.]", $img);
	end($ext);
	$extension = current($ext);
	
	$arrayWMedia = array("asf", "asx", "avi", "mpeg", "mpa", "mpe", "mpg", "wav", "wmv");
	$arrayQTime = array("mov", "mp4", "qt", "gsm");
	$arrayReal = array("ra", "ram", "rm");
	$arraySWFsnd = array("mp3");
	$arraySWFflv = array("flv");
	
	//// windows media
	if(in_array($extension, $arrayWMedia)){

		if(!empty($param['ajax'])){
		
		echo "<embed src=\"" . $img . "\" autoplay=\"true\" controller=\"true\" showcontrols=\"1\" ".$paramImg." pluginspage=\"http://www.microsoft.com/windows/windowsmedia/download\"></embed>";
		
		}else{
		
		echo "<script type=\"text/javascript\" language=\"javascript1.2\">
			 embedWindowsMedia(\"" . $img . "\",".$size_img_x_js.",".$size_img_y_js.");
			 </script>";
		
		}
		
	//// quick time
	}else if(in_array($extension, $arrayQTime)){

		if(!empty($param['ajax'])){
		
		echo "<embed src=\"" . $img . "\" autoplay=\"true\" controller=\"true\" showcontrols=\"1\" ".$paramImg." pluginspage=\"http://www.apple.com/quicktime/download/\"></embed>";

		}else{
		
			echo "<script type=\"text/javascript\" language=\"javascript1.2\">
				embedQuickTime(\"" . $img . "\",".$size_img_x_js.",".$size_img_y_js.");
				</script>";
		
		}
		
	//// real
	}else if(in_array($extension, $arrayReal)){

		if(!empty($param['ajax'])){
		
		echo "<embed src=\"" . $img . "\" autostart=\"true\" controller=\"true\" showcontrols=\"1\" ".$paramImg." type=\"audio/x-pn-realaudio-plugin\"></embed>";
		
		}else{
		
		echo "<script type=\"text/javascript\" language=\"javascript1.2\">
			 embedReal(\"" . $img . "\",".$size_img_x_js.",".$size_img_y_js.");
			 </script>";
		
		}
		
	//// falsh
	}else if(in_array($extension, $arraySWFsnd)){

		$player = "../../control_images/player.swf";
		if(ereg("/system", $_SERVER['PHP_SELF'])){
			$player = "../control_images/player.swf";
		}
		
		$dirname = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);
		$dirname = ereg_replace("/includes/", "/", $dirname);
		$dirname = ereg_replace("/system/", "/", $dirname);
		$dirname = ereg_replace("/control/", "/", $dirname);

		$img = str_replace("../../contenido", $dirname, $img);
		
		if(!empty($param['ajax'])){
		
			echo "<embed src=\"".$player."\" flashvars=\"playerID=id1&amp;soundFile=".$img."\" autostart=\"true\" controller=\"true\" ".$paramImg." type=\"audio/x-pn-realaudio-plugin\"></embed>";
		
		}else{
		
			echo "<script type=\"text/javascript\" language=\"javascript1.2\">
				 embedFlashPlayer(\"" . $player . "\",\"" . $img . "\",".$size_img_x_js.",".$size_img_y_js.",\"id1\");
				 </script>";
			
		}
		
	//// flashplayer
	}else if(in_array($extension, $arraySWFflv)){

		$player = "../../control_images/flvplayer.swf";
		if(ereg("/system", $_SERVER['PHP_SELF'])){
			$player = "../control_images/flvplayer.swf";
		}
		
		$dirname = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);
		$dirname = ereg_replace("/includes/", "/", $dirname);
		$dirname = ereg_replace("/system/", "/", $dirname);
		$dirname = ereg_replace("/control/", "/", $dirname);

		$img = str_replace("../../contenido", $dirname, $img);
		
		
		if(!empty($param['ajax'])){
		
			echo "<embed src=\"".$player."\" flashvars=\"&file=".$img."\" allowfullscreen=\"true\" autostart=\"true\" controller=\"true\" ".$paramImg." type=\"audio/x-pn-realaudio-plugin\"></embed>";
		
		}else{
		
			echo "<script type=\"text/javascript\" language=\"javascript1.2\">
				 embedFlashFLVPlayer(\"" . $player . "\",\"" . $img . "\",".$size_img_x_js.",".$size_img_y_js.",\"id1\");
				 </script>";
			
		}
		
	//// flashFLVplayer
	}else if($extension == "swf"){

		if(!empty($param['ajax'])){
		
		echo "<object classid=\"clsid:D27CDB6E-AE6D-11cf-96B8-444553540000\" codebase=\"http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=8,0,0,0\" ".$paramImg.">
		<param name=\"movie\" value=\"" . $img . "\" />
		<param name=\"quality\" value=\"high\" />
		<embed swliveconnect=\"true\" src=\"" . $img . "\" ".$paramImg." quality=\"high\" pluginspage=\"http://www.macromedia.com/go/getflashplayer\" type=\"application/x-shockwave-flash\"></embed>
		</object>";
		
		}else{
		
		echo "<script type=\"text/javascript\" language=\"javascript1.2\">
			 embedFlash(\"" . $img . "\",".$size_img_x_js.",".$size_img_y_js.",\"".$tagID."\");
			 </script>";
		
		}

	//// imagen
	}else{

		echo "<img src=\"" . $img . "\" " . $paramImg . " border=\"0\" />";

	}

	} /// si esta seteado src

}


//// devuelve el peso del archivo formateado
function formato_peso_archivo($bytes, $decimals = 1)
{
	    $units = array(
	      '1152921504606846976' => 'EB', /* Exa Byte  10^18 */
	      '1125899906842624'    => 'PB', /* Peta Byte 10^15 */
	      '1099511627776'       => 'TB',
	      '1073741824'          => 'GB',
	      '1048576'             => 'MB',
	      '1024'                => 'KB'
	    );

	    if($bytes <= 1024)
	      return $bytes . " Bytes";

	    foreach($units as $base => $title)
	      if(floor($bytes / $base) != 0)
	        return number_format($bytes / $base, $decimals, ".", "'") . ' ' . $title;
} //// fin formato_peso_archivo


//// devuelve el peso del archivo
function peso_archivo($archivo, $depth = NULL) {
	$usage = 0;
	if(is_file($archivo))
	    return filesize($archivo);

	  if(isset($depth) && $depth < 0)
	    return 0;

	  if($archivo[strlen($archivo)-1] != '\\' || $archivo[strlen($archivo)-1] != '/')
	    $archivo .= '/';

	  $dh=@opendir($archivo);
	  if(!$dh)
	    return 0;

	  while($e = readdir($dh))
	    if($e != '.' && $e != '..')
	      $usage += peso_archivo($archivo.$e, isset($depth) ? $depth - 1 : NULL);

	  closedir($dh);

	  return $usage;
} ///// fin peso_archivo


////// devuelve el icono del tipo de archivo indicado en el tamaño indicado
function icono($ext = ".dft",$size = 16){

	global $ICO_EXT;
	$ext = strtolower($ext);
	$ico_asg = !empty($ICO_EXT[$ext][$size]) ? $ICO_EXT[$ext][$size] : "";
	if ($ico_asg != ""){
	   if (file_exists ($ico_asg) AND is_file($ico_asg)){
	         return $ico_asg;
	   } else {
	         $ico_asg = $ICO_EXT[".dft"][$size];
	         return $ico_asg;
	   }
	} else {
	  $ico_asg = $ICO_EXT[".dft"][$size];
	  return $ico_asg;
	}



}
function chequearEmailUsado($emailCheck="", $id_usuario=0, $tipoUser=0){
	global $conn;

	if(!empty($emailCheck)){
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario <> " . $id_usuario . " AND email = '" . $emailCheck . "' AND id_tipo = " . $tipoUser);
		if($rs->RecordCount() > 0){
			$rs->Close();
			return true;
		}else{
			$rs->Close();
			return false;
		}

	}else{
		return true;
	}

}
function chequearUsuarioUsado($userCheck="", $id_usuario=0, $tipoUser=0){
	global $conn;

	if(!empty($userCheck)){
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario <> " . $id_usuario . " AND user = '" . $userCheck . "' AND id_tipo = " . $tipoUser);
		if($rs->RecordCount() > 0){
			$rs->Close();
			return true;
		}else{
			$rs->Close();
			return false;
		}

	}else{
		return true;
	}

}




function traducirCaracterEspecial($busqueda){

	//$busqueda = rawurldecode(utf8_decode(trim($busqueda)));

	$busqueda = str_replace("Ñ", "ñ", $busqueda);
	$busqueda = str_replace("Ã±", "ñ", $busqueda);
	$busqueda = str_replace("Ã?", "ñ", $busqueda);

	$busqueda = str_replace("Ã¡", "a", $busqueda);
	$busqueda = str_replace("Ã©", "e", $busqueda);
	$busqueda = str_replace("Ã­", "i", $busqueda);
	$busqueda = str_replace("Ã³", "o", $busqueda);
	$busqueda = str_replace("Ãº", "u", $busqueda);

	$busqueda = str_replace("Ã ", "a", $busqueda);
	$busqueda = str_replace("Ã¨", "e", $busqueda);
	$busqueda = str_replace("Ã¬", "i", $busqueda);
	$busqueda = str_replace("Ã²", "o", $busqueda);
	$busqueda = str_replace("Ã¹", "u", $busqueda);

	$busqueda = str_replace("Ã¤", "a", $busqueda); //ä
	$busqueda = str_replace("Ã«", "e", $busqueda); //ë
	$busqueda = str_replace("Ã¯", "i", $busqueda); //ï
	$busqueda = str_replace("Ã¶", "o", $busqueda); //ö
	$busqueda = str_replace("Ã¼", "u", $busqueda); //ü

	$busqueda = str_replace("Ã¢", "a", $busqueda);
	$busqueda = str_replace("Ãª", "e", $busqueda);
	$busqueda = str_replace("Ã®", "i", $busqueda);
	$busqueda = str_replace("Ã´", "o", $busqueda);
	$busqueda = str_replace("Ã»", "u", $busqueda);

	$busqueda = str_replace("Ã?", "a", $busqueda);
	$busqueda = str_replace("Ã?", "e", $busqueda);
	$busqueda = str_replace("Ã?", "i", $busqueda);
	$busqueda = str_replace("Ã?", "o", $busqueda);
	$busqueda = str_replace("Ã?", "u", $busqueda);

	$busqueda = str_replace("á", "a", $busqueda);
	$busqueda = str_replace("é", "e", $busqueda);
	$busqueda = str_replace("í", "i", $busqueda);
	$busqueda = str_replace("ó", "o", $busqueda);
	$busqueda = str_replace("ú", "u", $busqueda);

	$busqueda = str_replace("Á", "a", $busqueda);
	$busqueda = str_replace("É", "e", $busqueda);
	$busqueda = str_replace("Í", "i", $busqueda);
	$busqueda = str_replace("Ó", "o", $busqueda);
	$busqueda = str_replace("Ú", "u", $busqueda);

	$busqueda = str_replace("ä", "a", $busqueda);
	$busqueda = str_replace("ë", "e", $busqueda);
	$busqueda = str_replace("ï", "i", $busqueda);
	$busqueda = str_replace("ö", "o", $busqueda);
	$busqueda = str_replace("ü", "u", $busqueda);
	
	$busqueda = str_replace("â", "a", $busqueda);
	$busqueda = str_replace("ê", "e", $busqueda);
	$busqueda = str_replace("î", "i", $busqueda);
	$busqueda = str_replace("ô", "o", $busqueda);
	$busqueda = str_replace("û", "u", $busqueda);
	
	$busqueda = str_replace("Ä", "a", $busqueda);
	$busqueda = str_replace("Ë", "e", $busqueda);
	$busqueda = str_replace("Ï", "i", $busqueda);
	$busqueda = str_replace("Ö", "o", $busqueda);
	$busqueda = str_replace("Ü", "u", $busqueda);
	
	$busqueda = str_replace("Â", "a", $busqueda);
	$busqueda = str_replace("Ê", "e", $busqueda);
	$busqueda = str_replace("Î", "i", $busqueda);
	$busqueda = str_replace("Ô", "o", $busqueda);
	$busqueda = str_replace("Û", "u", $busqueda);
	
	$busqueda = str_replace("à", "a", $busqueda);
	$busqueda = str_replace("è", "e", $busqueda);
	$busqueda = str_replace("ì", "i", $busqueda);
	$busqueda = str_replace("ò", "o", $busqueda);
	$busqueda = str_replace("ù", "u", $busqueda);
	
	$busqueda = str_replace("À", "a", $busqueda);
	$busqueda = str_replace("È", "e", $busqueda);
	$busqueda = str_replace("Ì", "i", $busqueda);
	$busqueda = str_replace("Ò", "o", $busqueda);
	$busqueda = str_replace("Ù", "u", $busqueda);

	$busqueda = htmlentities(addslashes(strtolower($busqueda)));

	return $busqueda;
}





function listadoAJAX($var_listado = "itemgeneral", $urlArgumentos = ""){
	
	
	
	?><div id="resultado_<?php echo $var_listado; ?>"></div><script language="javascript" type="text/javascript">
		
		
		var myConn = new XHConn();
		if (!myConn) alert("XMLHTTP no disponible. Intente con un navegador mas actualizado. / XMLHTTP not available. Try a newer/better browser.");
		
		var fExito_<?php  echo $var_listado; ?> = function (oXML)
		{
			document.getElementById('resultado_<?php  echo $var_listado; ?>').innerHTML = oXML.responseText;
			
			if(oXML.responseText.indexOf('<VSD_MSG_CSV>') !== -1){
				/*ocultarSelect();
				document.getElementById('msg_ajax').className = 'msgVisible';
				document.getElementById('iconoOkMsgAjax').className = 'iconoVisible';
				varTexto = oXML.responseText.substring(oXML.responseText.indexOf('<VSD_MSG_CSV>')+14, oXML.responseText.indexOf('</VSD_MSG_CSV>')-1);
				document.getElementById('textoAvisoOk').innerHTML = varTexto + '<br /><br /><br />';
				document.getElementById('aceptarAdvAjax').focus();
				*/
				mostrarBuscador('msgExportar_<?php echo $var_listado; ?>');
				
			}
			if(oXML.responseText.indexOf('<VSD_MSGOK>') !== -1){
				ocultarSelect();
				document.getElementById('msg_ajax').className = 'msgVisible';
				document.getElementById('iconoOkMsgAjax').className = 'iconoVisible';
				varTexto = oXML.responseText.substring(oXML.responseText.indexOf('<VSD_MSGOK>')+12, oXML.responseText.indexOf('</VSD_MSGOK>')-1);
				document.getElementById('textoAvisoOk').innerHTML = varTexto + '<br /><br /><br />';
				document.getElementById('aceptarAdvAjax').focus();
				
			}
			if(oXML.responseText.indexOf('<VSD_MSGERROR>') !== -1){
				ocultarSelect();
				document.getElementById('msg_ajax').className = 'msgVisible';
				document.getElementById('iconoErrorMsgAjax').className = 'iconoVisible';
				varTexto = oXML.responseText.substring(oXML.responseText.indexOf('<VSD_MSGERROR>')+15, oXML.responseText.indexOf('</VSD_MSGERROR>')-1);
				document.getElementById('textoAvisoError').innerHTML = varTexto + '<br /><br /><br />';
				document.getElementById('aceptarAdvAjax').focus();
				
			}
			
			if(oXML.responseText.indexOf('<VSD_ACCION>') !== -1){
				var responseAction = oXML.responseText.substring(oXML.responseText.indexOf('<VSD_ACCION>')+13, oXML.responseText.indexOf('</VSD_ACCION>')-1);
				//alert(responseAction);
				eval(responseAction + '()');
			}
			
		}
		
		var action_<?php  echo $var_listado; ?> = function (parametros)
		{
			myConn.connect("../includes/ajax_listado.php", "GET", "<?php echo $urlArgumentos; ?>&"+parametros, fExito_<?php  echo $var_listado; ?>);
			document.getElementById('resultado_<?php  echo $var_listado; ?>').innerHTML = "<div align='center'><img src='../control_images/loading.gif' vspace='50' alt='' /></div>";
		}
		var action_<?php  echo $var_listado; ?>_Post = function (parametros)
		{
			myConn.connect("../includes/ajax_listado.php", "POST", "<?php echo $urlArgumentos; ?>&"+parametros, fExito_<?php  echo $var_listado; ?>);
			document.getElementById('resultado_<?php  echo $var_listado; ?>').innerHTML = "<div align='center'><img src='../control_images/loading.gif' vspace='50' alt='' /></div>";
		}
		
		function enviarBusquedaAnterior<?php echo $var_listado ?>(src){
			
			formulario = buscarTagEntrePadres(src, 'FORM');
			textoSelect = escape(formulario.buscarAnteriores<?php echo $var_listado ?>.options[formulario.buscarAnteriores<?php echo $var_listado ?>.selectedIndex].text);
			action_<?php echo $var_listado ?>('buscar=' + textoSelect + '&buscador=<?php echo $var_listado; ?>');
		
		}
			
		action_<?php  echo $var_listado; ?>('urlOrigen=<?php echo $_SERVER["PHP_SELF"] ?>');
		
		
		
		
		
		function actionCheckBox(obj){
					
			var getstr = "";

			  for (i=0; i<obj.elements.length; i++) {
				
				 if (obj.elements[i].tagName == "INPUT") {
					if (obj.elements[i].type == "text") {
					   getstr += obj.elements[i].name + "=" + obj.elements[i].value + "&";
					}
					if (obj.elements[i].type == "checkbox") {
					   if (obj.elements[i].checked) {
						  getstr += obj.elements[i].name + "=" + obj.elements[i].value + "&";
					   } else {
						  //getstr += obj.elements[i].name + "=&";
					   }
					}
					if (obj.elements[i].type == "radio") {
					   if (obj.elements[i].checked) {
						  getstr += obj.elements[i].name + "=" + obj.elements[i].value + "&";
					   }
					}
				 }   
				 // && obj.elements[i].name == "accion_<? echo $var_listado ?>"
				 
				 if (obj.elements[i].tagName == 'SELECT') {
					if(obj.elements[i].name.indexOf('accion_') !== -1){
					//alert(obj.elements[i].name +'  <->  '+ obj.elements[i].options[obj.elements[i].selectedIndex].value);
					getstr += obj.elements[i].name + "=" + obj.elements[i].options[obj.elements[i].selectedIndex].value + "&";
					}
				 }
				 
			  }

		//alert(getstr);
		return getstr;
			
		}
		
		</script><?php
	
}

/////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////

function esEmail($email){
	
	$mail_correcto = 0;
    //compruebo unas cosas primeras
    if ((strlen($email) >= 6) && (substr_count($email,"@") == 1) && (substr($email,0,1) != "@") && (substr($email,strlen($email)-1,1) != "@")){
       if ((!strstr($email,"'")) && (!strstr($email,"\"")) && (!strstr($email,"\\")) && (!strstr($email,"\$")) && (!strstr($email," "))) {
          //miro si tiene caracter .
          if (substr_count($email,".")>= 1){
             //obtengo la terminacion del dominio
             $term_dom = substr(strrchr ($email, '.'),1);
             //compruebo que la terminación del dominio sea correcta
             if (strlen($term_dom)>1 && strlen($term_dom)<5 && (!strstr($term_dom,"@")) ){
                //compruebo que lo de antes del dominio sea correcto
                $antes_dom = substr($email,0,strlen($email) - strlen($term_dom) - 1);
                $caracter_ult = substr($antes_dom,strlen($antes_dom)-1,1);
                if ($caracter_ult != "@" && $caracter_ult != "."){
                   $mail_correcto = 1;
                }
             }
          }
       }
    }
    if ($mail_correcto)
       return true;
    else
       return false; 
	   
}
function ValidarMailInjection($campo){
	
	//Array con las posibles cabeceras a utilizar por un spammer
	$badHeads = array("Content-Type:",
		"MIME-Version:",
		"Content-Transfer-Encoding:",
		"Return-path:",
		"Subject:",
		"From:",
		"Envelope-to:",
		"To:",
		"bcc:",
		"cc:");
	
	//Comprobamos que entre los datos no se encuentre alguna de
	//las cadenas del array. Si se encuentra alguna cadena se
	//dirige a una página de Forbidden
	foreach($badHeads as $valor){
		if(strpos(strtolower($campo), strtolower($valor)) !== false){
			//header("HTTP/1.0 403 Forbidden");
			header("location:".$_SERVER['PHP_SELF']."?msg=Forbidden+-+Possible+Mail+Injection");
			exit;
		}
	}
}


function logs($descripcion = ""){
	global $conn;
	
	$id_usuario = (!empty($_SESSION['sess_id_usuario'])) ? (int) $_SESSION['sess_id_usuario'] : 0;
	if(!empty($id_usuario) && (empty($_SESSION['sess_nivel']) || !isset($_SESSION['sess_nivel']) || (!empty($_SESSION['sess_nivel']) && $_SESSION['sess_nivel'] != "root"))){
	
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $id_usuario);
		if($rs->RecordCount() > 0){
			
			$rsl = $conn->Execute("SELECT * FROM " . preDB . "logs WHERE logs_id = -1");
			$array_add = array();
				$array_add["logs_fecha"] = time();
				$array_add["logs_descripcion"] = html_entity_decode($descripcion);
				$array_add["logs_ip"] = $_SERVER['REMOTE_ADDR'];
				$array_add["logs_usuario"] = $rs->fields['user'] . " (".$rs->fields['email'].")";
				$array_add["logs_usuario_id"] = $id_usuario;
				
			$insertSQL = $conn->GetInsertSQL($rsl, $array_add, get_magic_quotes_gpc());
    		$conn->Execute($insertSQL);
			$rsl->Close();
			
		}
		$rs->Close();

	}
	return;
	
}

function postVisitado($id = 0, $tipo = 0){
	
	global $conn;
	
	$idu = (!empty($_SESSION['id_usuario'])) ? $_SESSION['id_usuario'] : 0;

	if(empty($_SESSION['level']) || !isset($_SESSION['level']) || $_SESSION['level'] != "root"){

			$Vista = array();
			if(isset($_SESSION['posts_vistos'])){
				$Vista = unserialize($_SESSION['posts_vistos']);
			}
			
			$rs = $conn->Execute("SELECT id_contenido, vista FROM " . preDB . "objetos WHERE id_contenido = " . (int) $id . " AND id_tipo = " . $tipo);
			if($rs->RecordCount() > 0){

				if(!isset($Vista[$id]) || empty($Vista[$id])){
						
					$Vista[$id] = 1;
					$_SESSION['posts_vistos'] = serialize($Vista);
					setcookie( "versado[posts_vistos]", serialize($Vista), time()+2592000, "/" );
					
					
					$array_add = array();
						$array_add["vista"] = $rs->fields["vista"] + 1 ;
					$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
					$conn->Execute($insertSQL);
					
					
				}
			
			}
			$rs->Close();
	
	}
	
}


function encodeURL($cadena = ""){

	if(!empty($cadena)){

		$cadena = base64_encode($cadena);
		return $cadena;

	}else{
		return;
	}

}
function decodeURL($cadena = ""){

	if(!empty($cadena)){

		$urlDecoded = array();
		$cadena = base64_decode($cadena);
		$cadena = split("&", $cadena);
		for($i=0; $i<count($cadena); $i++){
			$paresClaveValor = split("=", $cadena[$i]);
			//$urlDecoded[$paresClaveValor[0]] = (isset($paresClaveValor[1])) ? $paresClaveValor[1] : "";
			$_GET[$paresClaveValor[0]] = (isset($paresClaveValor[1])) ? $paresClaveValor[1] : "";
		}
		//return $urlDecoded;
		return;

	}else{
		return;
	}

}

?>
