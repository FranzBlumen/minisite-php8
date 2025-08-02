<?php
if(!empty($_GET['accion']) && $_GET['accion'] == "recomendar"){
	
	/*print_r($_POST);
	print_r($_GET);
	exit();*/
	ValidarMailInjection($_POST['id_prod']);
	ValidarMailInjection($_POST['titulo']);
	ValidarMailInjection($_POST['suemail']);
	ValidarMailInjection($_POST['sunombre']);
	ValidarMailInjection($_POST['emailamigo']);
	
	$id_prod = $_POST['id_prod'];
	$titulo = $_POST['titulo'];
	$link = $baseURL . "system/noticias.php?id_prod=" . $id_prod;
	
	include("../includes_FE/FE_mail_recomendar.php");
	
	
	//ValidarMailInjection($buffer);
	
	$mail = new phpmailer();
	$mail->From = strtolower(trim($_POST['suemail']));
	$mail->FromName = $_POST['sunombre'];

	$mail->AddAddress($_POST['emailamigo']);

	$mail->WordWrap = 72;
	$mail->IsHTML(true);

	$mail->Subject = $_POST['sunombre'] . " le recomienda un artículo de leonelfernandez.com";
	$mail->Body    = $buffer;
	
	
	//echo $buffer;
	$mail->Send();
	
	header("location:" . $_SERVER['PHP_SELF'] . "?envio=ok&id_prod=" . $id_prod);
	exit;
	
}



function FE_objeto_detalle($id_prod){

	global $objetos, $id_cat, $conn;

$obj = new objetos($id_prod);
 //echo "OBJETO:". $obj->tipoObj;
switch ($obj->tipoObj){
	
	
	
	
	case 0:


/*<link href="../style/FE_style.css" rel="stylesheet" type="text/css" />*/
?>
<script type="text/javascript">
<!--
function openWindow(theURL,winName,features) { //v2.0
  window.open(theURL,winName,features);
}
//-->
</script>
<div style="padding:15px">
<table width="100%" border="0" cellpadding="2" cellspacing="0">
<tr>
        <td width="87%" valign="top">
        <span class="parrafo_obj">
		<?php /*
		if(empty($_GET['print'])){ ?>
        	<a href="Javascript: openBrWindow('../system/imprimir_nota.php?print=1&id_prod=<?php echo $id_prod; ?>','Imprimir','scrollbars=yes,resizable=yes,width=500,height=550,top=100,left=200');">
            <img src="../images/print.gif" alt="Imprimir art&iacute;culo" width="27" height="28" border="0" align="right" />
           </a><?php 
		} */?><?php echo $conn->UserDate($obj->campo_0_4, formatoFechaMostrar); ?></span>
<div class="titulo"><?php echo $obj->campo_0_0; ?></div></td>
        <td width="13%" valign="top"><a href="impresion/impresion.php?cual=<? echo $id_prod; ?>" target="_blank" style="cursor:pointer;"><img src="../images/pdf_button.png" width="16" height="16" border="0" style="float:left; margin:3px;"/></a><a href="#" style="cursor:pointer;" onclick="openWindow('impresion.php?id_prod=<? echo $id_prod; ?>','impresion','toolbar=no,location=no,status=no,menubar=no,scrollbars=no,resizable=yes,width=100,height=100')"><img src="../images/printButton.png" width="16" height="16" border="0" style="float:left; margin:3px;" /></a><a href="#enviarAmigo" style="cursor:pointer;"><img src="../images/emailButton.png" width="16" height="16" border="0" style="margin:3px;"/></a></td>
</tr>
	  <tr>
        <td colspan="2" valign="top"><a href="Javascript: <? echo detalle_imagen("../contenido/objetos/" . $obj->campo_0_2, urlencode($obj->campo_0_0)) ?>"><?php
	
	$paramTagImg = array();
	if(is_file("../contenido/objetos/mini_144/" . $obj->campo_0_2)){
		$paramTagImg['src'] = "../contenido/objetos/mini_144/" . $obj->campo_0_2;
	}else{
		$paramTagImg['src'] = "../contenido/objetos/" . $obj->campo_0_2;
		
		$size_img = @getimagesize($paramTagImg['src']);
		if($size_img[0] >= 144){
			$paramTagImg['width'] = 144;
		}
	}
	
	$paramTagImg['align'] = "left";
	$paramTagImg['hspace'] = 5;
	$paramTagImg['vspace'] = 5;
	$paramTagImg['alt'] = $obj->campo_0_1;
  
	echo tagIMG($paramTagImg);
	
	?></a><span class="parrafo"><?php echo $obj->campo_0_1; ?></span><br />
	<span class="parrafo"><?php echo $obj->campo_0_3; ?></span></td>
    </tr>
  </table>
  <br />
<br />
<br />
<span>&nbsp;<a href="javascript:history.go(-1)" class="enlaces"><img src="../images/ico_anterior.gif" width="14" height="14" border="0" /> &nbsp;<?php echo tex_volver; ?>
				</a><br />&nbsp;
</span>
</div>
<?php


	if(empty($_GET['print'])){
	
	$objcampo_0_5 = strtolower(str_replace(";", ",", traducirCaracterEspecial($obj->campo_0_5)));
	$palabras_relacionadas = split(",", str_replace(" ", "", traducirCaracterEspecial($objcampo_0_5)));
	
	$arr_noticias = array();
	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido <> ".$id_prod." AND " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos.id_tipo = ".$obj->tipoObj." AND " . preDB . "objetos.activa = 1 AND " . preDB . "objetos_traduccion.id_idioma = " . $_SESSION['sess_id_traduccion']);
	if($rs->RecordCount() > 0){
		$c=0;
		while(!$rs->EOF){
			
			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
			//print_r($arrDatos);
			$arrDatos[5] = strtolower(str_replace(";", ",", traducirCaracterEspecial($arrDatos[5])));
			$tmp_arr_noticias = split(",", str_replace(" ", "", traducirCaracterEspecial($arrDatos[5])));

			if(count($tmp_arr_noticias) == 1 && empty($tmp_arr_noticias[0])){
				$tmp_arr_noticias = array();
			}
			$result = array();
			$result = array_intersect($palabras_relacionadas, $tmp_arr_noticias);
			
			if(count($result) > 0){
				$arr_noticias[$c]['id'] = $rs->fields['id_contenido'];
				$arr_noticias[$c]['titulo'] = $arrDatos[0];
				$arr_noticias[$c]['orden'] = $arrDatos[4];
				$c++;
			}
			
			$rs->MoveNext();
		}
	
	
	
	if(count($arr_noticias) > 0){
	
	//echo "<pre>";
	//print_r($arr_noticias);
	
	for($i=0; $i<count($arr_noticias); $i++){
		$temp_arrOrigen[$i] = $arr_noticias[$i]['orden'];
	}
	arsort($temp_arrOrigen);
	reset($arr_noticias);
	while (list ($i, $valor) = each ($temp_arrOrigen)) {
		$arrayOrigenOrdenado[$i] = $arr_noticias[$i];
	}
	$arr_noticias_final = array_slice ($arrayOrigenOrdenado, 0, 10);
	
	//print_r($arr_noticias_final);
	
	?>
<span class="subtitulo" style="display:block;clear:both;height:20px;padding-left:10px;">Noticias relacionadas</span><br />
    <ul>
      <?php
	  $cate = "";
	  if(!empty($_GET['id_cat'])){
		  $cate = "&id_cat=" . (int) $_GET['id_cat'];
	  }
	  
	while(list($i, $arrnoticia) = each($arr_noticias_final)){
	
	
	?><li><a href="../system/noticias.php?id_prod=<?php echo $arrnoticia['id'] . $cate; ?>" class="enlaces_relacionados"><?php echo $arrnoticia['titulo']; ?></a></li><?php
	
	}
	
	?></ul><br /><?php
	
	
	//echo "</pre>";
	
	}
	

	
	}

	  ?><div style="BACKGROUND-IMAGE: url(../images/fdo_gris_form.jpg); BACKGROUND-COLOR: #6c6d6f; background-repeat:repeat-x"><br />

    <span class="subtitulo" style="display:block;clear:both;white-space:nowrap;height:30px; padding-left:14px"><a id="enviarAmigo"></a>Recomendar art&iacute;culo a un conocido</span><?php
	  
	  if(!empty($_GET['envio']) && $_GET['envio'] == "ok"){
	  
		  ?>
		  <table width="450" border="0" align="center" cellpadding="0" cellspacing="0">
			<tr>
			  <td>&nbsp;</td>
			</tr>
			<tr>
			  <td align="center" class="subtitulo">Su recomendaci&oacute;n fue enviada correctamente.<br />
			  <strong>Muchas gracias</strong> </td>
			</tr>
			<tr>
			  <td>&nbsp;</td>
			</tr>
		  </table>
      <?php
	  
	  }else{
	  
		  ?>
		  <form id="formrecomendar" name="formrecomendar" method="post" action="<?php echo $_SERVER['PHP_SELF'] . "?accion=recomendar"; ?>" style="margin:0">
			<table width="450" border="0" align="center" cellpadding="0" cellspacing="1">
			  <tr>
				<td width="38%" align="left" valign="top" class="texto_noticias">Su nombre: </td>
				<td width="62%" align="left" valign="top"><input name="sunombre" type="text" id="sunombre" class="box" /></td>
			  </tr>
			  <tr>
				<td align="left" valign="top" class="texto_noticias">Su e-Mail: </td>
				<td align="left" valign="top" class="error"><input name="suemail" type="text" id="Su_eMail" class="box" />
				*</td>
			  </tr>
			  <tr>
				<td align="left" valign="top" nowrap="nowrap" class="texto_noticias">Nombre de su conocido: </td>
				<td align="left" valign="top"><input name="nombreamigo" type="text" id="nombreamigo" class="box" /></td>
			  </tr>
			  <tr>
				<td align="left" valign="top" nowrap="nowrap" class="texto_noticias">e-Mail de su conocido: </td>
				<td align="left" valign="top" class="error"><input name="emailamigo" type="text" id="eMail_de_su_conocido" class="box" />
				</td>
			  </tr>
			  <tr>
				<td align="left" valign="top" class="texto_noticias">Comentario: </td>
				<td align="left" valign="top"><textarea name="comentario" cols="35" rows="3" id="comentario" class="box"></textarea></td>
			  </tr>
			  <tr>
				<td align="left" valign="top">
				<input name="id_prod" type="hidden" id="id_prod" value="<?php echo $id_prod; ?>" />
				<input name="titulo" type="hidden" id="titulo" value="<?php echo $obj->campo_0_1; ?>" /></td>
				<td align="left" valign="top"><input type="submit" name="Submit" value="Enviar" class="bot_gris" onclick="Javascript: FE_validateForm('suemail','','RisEmail','emailamigo','','RisEmail');return document.returnValue" /> <!-- <input type="button" name="enviarblogger" value="Enviar comentario a Bloggers" onclick="Javascript: document.location='mailto:<?php echo emailSistema; ?>';" class="bot" />-->
				<br />
				<br /></td>
			  </tr>
			</table>
		  </form><?php
	  }
	  ?></div><?php 
	
	}
	
	
	break;
	
	
	
	
	
	
	
	
	
	
	
	
	
	case 1:
	
?><div style="padding:10px;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="parrafo"><?php echo $objetos[1]['fichas'][0]['campos'][2]['origen'][$obj->campo_0_2] . " - " . $obj->campo_0_6; ?></td>
  </tr>
  <tr>
    <td class="titulo_obj"><?php echo $obj->campo_0_0; ?></td>
  </tr>
  <tr>
    <td class="subtitulo_obj"><?php echo $obj->campo_0_1; ?></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="84%" valign="top">
        <div class="parrafo"><?php echo $obj->campo_0_7; ?></div>
        <div class="parrafo_obj" style="padding-top:10px;"><?php echo $obj->campo_0_8; ?></div>
        </td>
        <td width="16%" valign="top"><a href="Javascript: <? echo detalle_imagen("../contenido/objetos/" . $obj->campo_0_3, urlencode($obj->campo_0_0)) ?>"><?php
	
	$paramTagImg = array();
	if(is_file("../contenido/objetos/mini_144/" . $obj->campo_0_3)){
		$paramTagImg['src'] = "../contenido/objetos/mini_144/" . $obj->campo_0_3;
	}else{
		$paramTagImg['src'] = "../contenido/objetos/" . $obj->campo_0_3;
		
		$size_img = @getimagesize($paramTagImg['src']);
		if($size_img[0] >= 144){
			$paramTagImg['width'] = 144;
		}
	}
	
	$paramTagImg['hspace'] = 5;
	$paramTagImg['vspace'] = 5;
	$paramTagImg['alt'] = $obj->campo_0_0;
  
	echo tagIMG($paramTagImg);
	
	?></a><a href="Javascript: <? echo detalle_imagen("../contenido/objetos/" . $obj->campo_0_4, urlencode($obj->campo_0_0)) ?>"><?php
	
	$paramTagImg = array();
	if(is_file("../contenido/objetos/mini_144/" . $obj->campo_0_4)){
		$paramTagImg['src'] = "../contenido/objetos/mini_144/" . $obj->campo_0_4;
	}else{
		$paramTagImg['src'] = "../contenido/objetos/" . $obj->campo_0_4;
		
		$size_img = @getimagesize($paramTagImg['src']);
		if($size_img[0] >= 144){
			$paramTagImg['width'] = 144;
		}
	}
	
	$paramTagImg['hspace'] = 5;
	$paramTagImg['vspace'] = 5;
	$paramTagImg['alt'] = $obj->campo_0_0;
  
	echo tagIMG($paramTagImg);
	
	?></a><a href="Javascript: <? echo detalle_imagen("../contenido/objetos/" . $obj->campo_0_5, urlencode($obj->campo_0_0)) ?>"><?php
	
	$paramTagImg = array();
	if(is_file("../contenido/objetos/mini_144/" . $obj->campo_0_5)){
		$paramTagImg['src'] = "../contenido/objetos/mini_144/" . $obj->campo_0_5;
	}else{
		$paramTagImg['src'] = "../contenido/objetos/" . $obj->campo_0_5;
		
		$size_img = @getimagesize($paramTagImg['src']);
		if($size_img[0] >= 144){
			$paramTagImg['width'] = 144;
		}
	}
	
	$paramTagImg['hspace'] = 5;
	$paramTagImg['vspace'] = 5;
	$paramTagImg['alt'] = $obj->campo_0_0;
  
	echo tagIMG($paramTagImg);
	
	?></a></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><?php
    if(!empty($_GET['id_cat'])){

	?><div class="titulo_obj"><a href="paisadentro.php?id_cat=<?php echo $_GET['id_cat']; ?>"><img src="../images/ico_principio.gif" width="21" height="14" hspace="10" border="0" align="absmiddle" />Volver</a></div><?php
	
	}

	?></td>
  </tr>
</table></div><?php
	
	break;
	
	
	
	
	
	
	
	
	
	
	
	
	
	case 2:
	
	
	$cate = "";
	if(!empty($id_cat)){
		$cate = "&id_cat=" . $id_cat;
		if(!empty($_GET['mover'])){
			$cate .= "&mover=" . $_GET['mover'];
		}
	}
	
	if(!empty($objetos[$obj->tipoObj]['url'])){
		$linkHojaDetalle = $objetos[$obj->tipoObj]['url'] . urlConcat($objetos[$obj->tipoObj]['url']) . "id_prod=" . $id_prod . $cate;
	}else{
		$linkHojaDetalle = "productos.php?id_prod=" . $id_prod . $cate;
	}
	
	
	
	?><table width="100%" border="0" cellspacing="0" cellpadding="0">
			<tr>
				<td valign="top" width="300">
			  <table width="100%" border="0" cellspacing="0" cellpadding="0">
<tr>
							<td valign="top">
						  <table width="100%" border="0" cellspacing="0" cellpadding="0">
									<tr>
										<td width="8%" style="border-bottom:dashed; border-bottom-width:thin; border-bottom-color:#CCCCCC"><div align="right"><img src="../images/ico_flecha_violeta.gif" /></div></td>
										<td width="92%" height="30" style="border-bottom:dashed; border-bottom-width:1px; border-bottom-color:#a8a9ab"><span class="titulo_obj">&nbsp;<?php echo $obj->campo_0_0; ?><br /></span></td>
							</tr>
							  </table>
					      </td>
			    </tr>
						<tr>
							<td valign="top"><a href="<?php echo $linkHojaDetalle; ?>"><?php
	
								$paramTagImg = array();
								if(is_file("../contenido/objetos/mini_492/" . $obj->campo_0_1)){
									$paramTagImg['src'] = "../contenido/objetos/mini_492/" . $obj->campo_0_1;
								}else{
									$paramTagImg['src'] = "../contenido/objetos/" . $obj->campo_0_1;
									
									$size_img = @getimagesize($paramTagImg['src']);
									if($size_img[0] >= 492){
										$paramTagImg['width'] = 492;
									}
								}
								//$paramTagImg['height'] = 100;
								//$paramTagImg['align'] = "";
								$paramTagImg['vspace'] = 4;
								//$paramTagImg['hspace'] = 10;
								$paramTagImg['alt'] = $obj->campo_0_0;
							  
								echo tagIMG($paramTagImg);
								
								?></a><div style="border-top:dashed; border-top-width:1px; border-top-color:#a8a9ab;padding:10px"><div class="parrafo"><?php echo substr(strip_tags($obj->campo_0_2),0,250); ?></div></div></td>
				</tr>
				  </table>
		      </td>
		  <td valign="top" style="BACKGROUND-IMAGE: url(../images/cont_fondo_gris.jpg); BACKGROUND-COLOR: #6D6D6F; background-repeat:repeat-x">
					<table width="100%" border="0" cellspacing="0" cellpadding="0">
		  <tr>
							<td height="30" bgcolor="#7B2F91" class="titulo_trip_noticias" style="background-image:url(../images/fdo_videos_destacados.jpg); background-repeat:repeat-x; padding-left:12px">Destacadas</td>
					  </tr>
						<tr>
							<td align="left">
						  <div align="center" style="padding:5px;">
									<?php $skin = array();
									$skin['paginado'] = 4;
									$skin['columnas'] = 0;
									$skin['idCampoOferta'] = 3;
									$skin['compCampoOferta'] = 1;
									$skin['objetosEnSubCategorias'] = 0;
									$skin['nombreCampoOrden'] = "id_contenido";
									//$skin['idCampoOrden'] = 1; // id de campo en la ficha 0 por el cual ordenar
									$skin['tipoCampoOrden'] = "DESC"; // tipo de ordenamiento: ASC, DESC, RAND
									$skin['noPaginar'] = 1; // tipo de ordenamiento: ASC, DESC, RAND
									FE_objetos($id_cat,2,$skin); ?>
							  </div>
						  </td>
					  </tr>
					</table>
			  </td>
			</tr>
</table>
        
	    <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <!--  <tr>
            <td background="../images/div_blanco.jpg">
			<IMG height=6 src="../images/div_blanco.jpg" width=5>
		<table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="4%" style="border-bottom:dashed; border-bottom-width:thin; border-bottom-color:#CCCCCC"><div align="right"><img src="../images/ico_flecha_violeta.gif" /></div></td>
                <td width="96%" height="30" style="border-bottom:dashed; border-bottom-width:1px; border-bottom-color:#a8a9ab"><span class="titulo_obj">&nbsp;Mas galer&iacute;as</span></td>
              </tr>
            </table>		</td>
          </tr>-->	
          <tr>
            <td style="border-bottom:dashed; border-bottom-width:thin; border-bottom-color:#CCCCCC"><?Php $skin = array();
			 
			  $skin['paginado'] = 5;
			  $skin['objetosEnSubCategorias'] = 0;
			  $skin['nombreCampoOrden'] = "id_contenido";
			  $skin['tipoCampoOrden'] = "DESC"; // tipo de ordenamiento: ASC, DESC, RAND
			  $skin['columnas'] = 5;
			  
			  $skin['noPaginar'] = 0; // tipo de ordenamiento: ASC, DESC, RAND
			  $skin['especialTiraImagen']=1;
			  $skin['noStatus']=1;
			  FE_objetos($id_cat,2,$skin); 
			  
			  ?></td>
          </tr>
        </table><?php
	
	break;
	
	
	





	case 3:
	
	?><table width="100%" border="0" cellspacing="0" cellpadding="0">
			<tr>
				<td width="461" valign="top">
			  <table width="114%" border="0" cellspacing="0" cellpadding="2">
<tr>
							<td valign="top">
						  <table width="100%" border="0" cellspacing="0" cellpadding="0">
									<tr>
										<td width="8%" style="border-bottom:dashed; border-bottom-width:thin; border-bottom-color:#CCCCCC"><div align="right"><img src="../images/ico_flecha_violeta.gif" /></div></td>
										<td width="92%" height="30" style="border-bottom:dashed; border-bottom-width:1px; border-bottom-color:#a8a9ab"><span class="titulo_obj">&nbsp;<?php echo $obj->campo_0_0; ?><br /></span></td>
							</tr>
							  </table>
					      </td>
			    </tr>
						<tr>
							<td width="334" valign="top">
							<div class="parrafo" align="center" style="padding:10px 10px 10px 10px">
							<?php
	
								$paramTagImg = array();
								if(is_file("../contenido/objetos/" . $obj->campo_0_2)){
									$paramTagImg['src'] = "../contenido/objetos/" . $obj->campo_0_2;
									$size_img = @getimagesize($paramTagImg['src']);
									if($size_img[0] >= 320){
										$paramTagImg['width'] = 320;
									}
								}
	
								$paramTagImg['align'] = "left";
								$paramTagImg['hspace'] = 5;
								$paramTagImg['vspace'] = 5;
								$paramTagImg['alt'] = $obj->campo_0_1;
								
								echo tagIMG($paramTagImg);
								
								?>
								<br />
							</div>
							
						   </td>
						</tr>
				  </table>
		      </td>
		  <td width="289" align="right" valign="top" style="BACKGROUND-IMAGE: url(../images/cont_fondo_gris.jpg); BACKGROUND-COLOR: #6D6D6F; background-repeat:repeat-x">
					<table width="308" border="0" align="right" cellpadding="0" cellspacing="0">
		  <tr>
							<td height="30" align="left" background="../images/fdo_videos_destacados.jpg" bgcolor="#7B2F91" class="titulo_trip_noticias" style="background-image:url(../images/fdo_videos_destacados.jpg); background-repeat:repeat-x; padding-left:12px">Destacados</td>
					  </tr>
						<tr>
							<td align="left">
						  <div align="center" style="padding:5px;">
									<?php $skin = array();
									$skin['paginado'] = 4;
									$skin['columnas'] = 0;
									$skin['idCampoOferta'] = 4;
									$skin['compCampoOferta'] = 1;
									$param['objetosEnSubCategorias'] = 0;
									
									$skin['nombreCampoOrden'] = "id_contenido";
									
									//$skin['idCampoOrden'] = 3; // id de campo en la ficha 0 por el cual ordenar
									$skin['tipoCampoOrden'] = "DESC"; // tipo de ordenamiento: ASC, DESC, RAND
									$skin['noPaginar'] = 1; // tipo de ordenamiento: ASC, DESC, RAND
									FE_objetos($id_cat,3,$skin); ?>
							  </div>
						  </td>
					  </tr>
			</table>
			  </td>
			</tr>
</table>
        
	    <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr>
            <td style="border-bottom:dashed; border-bottom-width:thin; border-bottom-color:#CCCCCC"><?Php $skin = array();
			 
			  $skin['paginado'] = 5;
			  $skin['objetosEnSubCategorias'] = 0;
			  $skin['idCampoOrden'] = 3; // id de campo en la ficha 0 por el cual ordenar
			  $skin['tipoCampoOrden'] = "DESC"; // tipo de ordenamiento: ASC, DESC, RAND
			  $skin['columnas'] = 6;
			  $skin['especialTiraImagen']=1;
			  $skin['noPaginar'] = 0; // tipo de ordenamiento: ASC, DESC, RAND
			  $skin['noStatus']= 1;
			  FE_objetos($id_cat,3,$skin); 
			  
			  ?></td>
          </tr>
        </table><?php
	
	break;
	
	
	
	
	
	
	
	case 4:
	
	?><div style="padding-left:15px"><table width="100%" border="0" cellspacing="0" cellpadding="2">
      <tr>
        <td valign="top"><div class="titulo"><?php echo "Actividad: ".$obj->campo_0_0; ?></div>
            <div style="padding:10px 0px 0px 0px"><a href="Javascript: <? echo detalle_imagen("../contenido/objetos/" . $obj->campo_0_13, urlencode($obj->campo_0_0)) ?>"><?php
            
						
			$paramTagImg = array();
			if(is_file("../contenido/objetos/mini_144/" . $obj->campo_0_13)){
				$paramTagImg['src'] = "../contenido/objetos/mini_144/" .$obj->campo_0_13;
			}else{
				$paramTagImg['src'] = "../contenido/objetos/" . $obj->campo_0_13;
				
				$size_img = @getimagesize($paramTagImg['src']);
				if($size_img[0] >= 144){
					$paramTagImg['width'] = 144;
				}
			}
			//$paramTagImg['height'] = 68;
			$paramTagImg['align'] = "left";
			$paramTagImg['vspace'] = 10;
			$paramTagImg['hspace'] = 10;
			$paramTagImg['alt'] = $obj->campo_0_0;
			$paramTagImg['style'] ="border-width:1px; border-color:#5b5a5f";
			
			$ext = split("[.]", $paramTagImg['src']);
			end($ext);
			$extension = strtolower(current($ext));
			if(strlen($extension) <= 4){
				if($extension != "jpg" && $extension != "jpeg" && $extension != "gif" && $extension != "png" && $extension != "swf"){
					$paramTagImg['src'] = "../control_images/iconos/icono32_avi.gif";
				}
			}
			echo tagIMG($paramTagImg);
			
			?></a><span class="parrafo"><?php echo $obj->campo_0_1; ?></span></div>
            <div style="padding:10px 0px 0px 0px"><span class="parrafo_obj">Lugar: <strong><?php echo $obj->campo_0_2; ?></strong></span></div>
            <div style="padding:10px 0px 0px 0px"><span class="parrafo_obj">Direcci&oacute;n: <strong><?php echo $obj->campo_0_3; ?></strong></span></div>
            <div style="padding:10px 0px 0px 0px"><span class="parrafo_obj">Ciudad: <strong><?php echo $obj->campo_0_4; 
			
			if(!empty($obj->campo_0_5)){
			?> (<?php echo $obj->campo_0_5; ?>)<?php
            }
			
			?></strong></span></div>
            <div style="padding:10px 0px 0px 0px"><span class="parrafo_obj">Estado / Provincia: <strong><?php echo $obj->campo_0_6; ?></strong></span></div>
            <div style="padding:10px 0px 0px 0px"><span class="parrafo_obj">Fecha: <strong><?php echo $obj->campo_0_7; ?>  &nbsp;<?php echo $obj->campo_0_8; ?> : <?php echo $obj->campo_0_9; ?></strong></span></div>
            <?php
            if(!empty($obj->campo_0_6)){
			?>
            <div style="padding:10px 0px 0px 0px"><span class="parrafo_obj">Hasta: <strong><?php echo $obj->campo_0_10; ?></strong></span></div>
            <?php
            }
			?>
            <div style="padding:10px 0px 0px 0px"><span class="parrafo_obj">Contacto: <strong><?php echo $obj->campo_0_11; ?></strong></span></div>
            <div style="padding:10px 0px 0px 0px"><span class="parrafo_obj">Contacto E-Mail: <strong><?php $antispam = split("@", $obj->campo_0_12); ?><script language="javascript" type="text/javascript">mailAntiSpam('<?php echo $antispam[0]; ?>','<?php echo $antispam[1]; ?>')</script></strong></span></div></td>
    </tr>
      <tr>
        <td valign="top">&nbsp;</td>
      </tr>
    </table>
</div><?php
	
	break;
	
	
	
	
	
	
	
	
	
	case 7:
	
	?><table width="100%"  border="0" cellspacing="0" cellpadding="4">
      <tr>
        <td style="padding:20px"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td><div class="parrafo_obj"><?php echo $obj->campo_0_1; ?></div></td>
            </tr>
            <tr>
              <td><div class="titulo_obj"><?php echo $obj->campo_0_0; ?></div></td>
            </tr>
            <tr>
              <td height="50"><?php
	
	$paramTagImg = array();
	$paramTagImg['src'] = "../contenido/objetos/" . $obj->campo_0_2;
	
	$paramTagImg['width'] = "250";
	$paramTagImg['height'] = "26";
	
	$paramTagImg['alt'] = $obj->campo_0_0;
  
	
	echo tagIMG($paramTagImg);
	
	?></td>
          </tr>
        </table></td>
      </tr>
    </table><?php
	
	break;
	
	
	
	
	
} /// fin switch

} // fin funcion 



function FE_objeto_detalle2($id_prod){

	global $objetos, $conn, $id_cat;
	
	if(!empty($_SERVER['QUERY_STRING'])){
		$QUERY_STRING_ACTUAL = $_SERVER['PHP_SELF'] . urlConcat($_SERVER['PHP_SELF']) . str_replace("&", "&amp;", stripURL('mover'));
	}else{
		$QUERY_STRING_ACTUAL = $_SERVER['PHP_SELF'];
	}
	


$obj = new objetos($id_prod);

//switch ($obj->tipoObj){
	//case 0:

?>
<div id="objetoDetalle3"><script type="text/javascript">
		<!--
		
		var myConn = new XHConn();
		if (!myConn) alert("XMLHTTP no disponible. Intente con un navegador mas actualizado. / XMLHTTP not available. Try a newer/better browser.");
		
		var fExito_mostrarMiniatura = function (oXML)
		{
			
			document.getElementById('resultadoAjax').innerHTML = oXML.responseText;
					
		}
		var previewImgFile = function (src, param, alt, desc)
		{
			myConn.connect("galeria_ajax.php", "POST", "src="+src+'&param='+param+'&alt='+alt+'&desc='+desc, fExito_mostrarMiniatura);
			if(document.getElementById('fotoPrincipalDescripcion')){
				document.getElementById('fotoPrincipalDescripcion').innerHTML = '<div class=\"titulo_obj\">'+unescape(alt)+'</div><div class=\"parrafo\">' + unescape(desc) + '</div>';
			}
		}

		
		//-->
		</script><table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td><?php
	  
	  $campo_1_primero = "";
		if(!empty($obj->campo_0_1)){
			
			$campo_1_primero = $obj->campo_0_1;
			if(is_file("../contenido/objetos/mini_492/" . $campo_1_primero)){
				$carpeta_1 = "mini_492/";
			}else{
				$carpeta_1 = "";
			}
		
		}
	  
	  ?><div id="resultadoAjax">
		<?php
		if(empty($_GET['mover']) || !isset($_GET['mover'])){
		?>
		<script type="text/javascript" language="javascript1.2">
		<!--
		
		previewImgFile(escape('<?php echo $carpeta_1 . $campo_1_primero; ?>'), escape('<?php echo $campo_1_primero ?>'), escape('<?php echo htmlspecialchars($obj->campo_0_0); ?>'), escape(''));
		
		//-->
		</script>
		<?php
		}
		?>
		</div></td>
    </tr>
	<tr>
      <td style="padding:2px;"><div id="fotoPrincipalDescripcion" style="padding:10px;"><div class="titulo_obj"><?php echo $obj->campo_0_0; ?></div><div class="parrafo"><?php echo $obj->campo_0_2; ?></div></div></td>
    </tr>
    <tr>
      <td><?php
	  	
		$param = array();
		$param['paginado'] = 18;
		$param['columnas'] = 6;
		//$param['idCampoOrden'] = 3;
		//$param['tipoCampoOrden'] = "DESC";
	
		$ficha = new fichas($id_prod,1, $param);
		if($ficha->RecordCount > 0){
		
		?><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="4%" style="border-bottom:dashed; border-bottom-width:thin; border-bottom-color:#CCCCCC"><div align="right"><img src="../images/ico_flecha_violeta.gif" /></div></td>
                <td width="96%" height="30" style="border-bottom:dashed; border-bottom-width:1px; border-bottom-color:#a8a9ab"><span class="titulo_obj">&nbsp;Mas fotos</span></td>
              </tr>
      </table><?php
		
			$c=0;
			$col=0;
			while(list($clave, $fields) = each($ficha->elementos)){
			
				if($c == 0 && !empty($_GET['mover'])){
					$campo_1_primero = $fields["campo_1"];
					if(is_file("../contenido/objetos/mini_492/" . $campo_1_primero)){
						$carpeta_1 = "mini_492/";
					}else{
						$carpeta_1 = "";
					}
					?><script type="text/javascript" language="javascript1.2">
					<!--
					previewImgFile(escape('<?php echo $carpeta_1 . $fields["campo_1"]; ?>'), escape('<?php echo $fields["campo_1"] ?>'), escape('<?php echo htmlspecialchars($fields["campo_0"]); ?>'), escape('<?php echo htmlspecialchars($fields["campo_2"]); ?>'));
					//-->
					</script><?php
				}
				$c++;
				
				
				if(is_file("../contenido/objetos/mini_492/" . $fields["campo_1"])){
					$srcPreview = "mini_492/" . $fields["campo_1"];
				}else{
					$srcPreview = $fields["campo_1"];
				}
				$parametrosBig = $fields["campo_1"];
				
				?><div id="fotoMini" onclick="Javascript: previewImgFile(escape('<?php echo $srcPreview; ?>'), escape('<?php echo $parametrosBig ?>'), escape('<?php echo htmlspecialchars($fields["campo_0"]); ?>'), escape('<?php echo htmlspecialchars($fields["campo_2"]); ?>'));"><?php
				
				$paramTagImg = array();
				if(is_file("../contenido/objetos/mini_93/" . $fields["campo_1"])){
					$paramTagImg['src'] = "../contenido/objetos/mini_93/" . $fields["campo_1"];
				}else{
					$paramTagImg['src'] = "../contenido/objetos/" . $fields["campo_1"];
					
					$size_img = @getimagesize($paramTagImg['src']);
					if($size_img[0] >= 93){
						$paramTagImg['width'] = 93;
					}
				}
				$paramTagImg['alt'] = $fields["campo_0"];
			  	
				$ext = split("[.]", $paramTagImg['src']);
				end($ext);
				$extension = strtolower(current($ext));
				if(strlen($extension) <= 4){
					if($extension != "jpg" && $extension != "jpeg" && $extension != "gif" && $extension != "png" && $extension != "swf"){
						$paramTagImg['src'] = "../images/multimedia.jpg";
					}
				}
				
				
				echo tagIMG($paramTagImg);
				
				?></div><?php
				
				$col++;
				if($col == $param['columnas']){
					echo "<br clear=\"all\" />";
					$col=0;
				}
				
			}
		}
		
	  ?></td>
    </tr>
    <tr>
      <td align="center"><div id="objPaginador" class="parrafo"><?php
	  
	  if(!empty($param['paginado']) && $ficha->registro_total > $param['paginado']){ 
		
			
			if($ficha->registro > 1){
			
			?><a href="<? echo $QUERY_STRING_ACTUAL ?>&mover=<? echo $ficha->mover_anterior ?>" title="<? echo FE_tex_anterior ?>"><img src="../images/ico_principio.gif" width="21" height="14" hspace="10" border="0" align="absmiddle" /></a><? 
			
			}
			
			echo $ficha->registro . " ".tex_a." " . $ficha->registro_al . " ".tex_de." " . $ficha->registro_total;
			
			if($ficha->registro_al < $ficha->registro_total){
			
			?><a href="<? echo $QUERY_STRING_ACTUAL ?>&mover=<? echo $ficha->mover_siguiente ?>" title="<? echo FE_tex_siguiente ?>"><img src="../images/ico_ultimo.gif" width="21" height="14" hspace="10" border="0" align="absmiddle" /></a><? 
			
			}
			
			
			
			}
			
		?></div></td>
    </tr>
  </table>
</div><?php

if(!empty($_GET['id_cat'])){

?><div class="titulo_obj" style="padding:10px"><a href="galeria.php?id_cat=<?php echo $_GET['id_cat']; ?>"><img src="../images/ico_principio.gif" width="21" height="14" hspace="10" border="0" align="absmiddle" />Volver</a></div>
<?php

}

	//break;
	
	

}


?>