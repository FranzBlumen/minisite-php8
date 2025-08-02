<?php

function FE_idioma(){

	global $conn;
	
	if(!empty($_SERVER['QUERY_STRING'])){
		$QUERY_STRING_ACTUAL = $_SERVER['PHP_SELF'] . urlConcat($_SERVER['PHP_SELF']) . str_replace("&", "&amp;", $_SERVER['QUERY_STRING']);
	}else{
		$QUERY_STRING_ACTUAL = $_SERVER['PHP_SELF'];
	}
	/////////////////////////////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////////////////////////
	$skin["url"]				=	$QUERY_STRING_ACTUAL;//url
	
	$skin["classActual"]		=	"idiomaActual";		//estilo celda normal
	$skin["class"]				=	"idioma";			//estilo celda normal
	/////////////////////////////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////////////////////////
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE activa = 1");
	if($rs->RecordCount() > 0){
	
	?><div id="menuIdioma"><?php
	
	
	while(!$rs->EOF){ // listado de objetos
	  
	  ?><a href="<?php 
		
		echo $skin["url"] . urlConcat($skin["url"]) . "id_traduccion=" . $rs->fields['id_idioma'];
		
		?>" class="<?php if($_SESSION['sess_id_traduccion'] == $rs->fields['id_idioma']){echo $skin["classActual"];}else{echo $skin["class"];} ?>"><?php

		echo $rs->fields['nombre'];
	
		?></a><?php
		
	  $rs->MoveNext();
	  } // fin listado de idiomas
	
	
	
	?><div><?php
	
	}
	$rs->Close();



} /// fin funcion idioma
?>