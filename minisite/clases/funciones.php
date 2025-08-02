<?
/**
 * permite imprimir una cadena con las trasformaciones de caracteres
 * a html
 *
 * @param strings $string
 */
function html($string,$return=false){
	if($return){
		return htmlspecialchars($string);
	}
	echo htmlspecialchars($string);
}

/*
* cutText
* Permite tomar una porción de una cadena sin danar las palabras
*
*/
function cutText($string, $length) {
  	$string=strip_tags($string);
  	if(strlen($string)<=$length){
   		return $string;
	}
    $string=str_replace('><','> <',$string);
    while ($string[$length] != ' ' && $length>0) {
       	$length--;
    }
    return substr($string, 0, $length);
} 

/*
* Dada la ruta y medidas máximas de una image, devuelve
* las medidas a escala.s
*/
function escalarImagen($ruta,$maxW,$maxH){
	$medidas=getimagesize($ruta);
	if($medidas[0]>$medidas[1]){
		$anchoFinal=$maxH;
		$altoFinal=($medidas[1]*$maxH)/$medidas[0];
	}
	else{
		$altoFinal=$maxH;
		$anchoFinal=($medidas[0]*$altoFinal)/$medidas[1];
	}
	return array($anchoFinal,$altoFinal);
}

/*
* checkmail
* Recibe: string de cadena
* Devuelve: bool
* Indica si el mail es válido
*/
function checkmail($email){
	if(!eregi("^[[:alnum:]][a-z0-9_.-]*@[a-z0-9.-]+\.[a-z]{2,4}$", $email)) {
		 return false;
	}
	else{
		return true;
	}
}

/**
 * Genera el relleno de un formulario
 *
 * @param string $idForm
 * @param string $array
 * @return javascript
 */
function postBack($idForm,$array){
	if(count($array)==0){
		return true;
	}
	$string=array();
	$string[]= '<script type="text/javascript">';
	$string[]='<!--//--><![CDATA[<!--';
	foreach($array as $variable=>$valor){
		if(is_array($valor)){
			foreach($valor as $item2){
				$string[]="HTML.rellenarDato('$idForm','$variable','".rawurlencode($item2)."');";
			}
		}
		else{
			$string[]="HTML.rellenarDato('$idForm','$variable','".rawurlencode($valor)."');";
		}
	}
	$string[]='//--><!]]>';
	$string[]='</script>';
	echo implode("\r\n",$string);
	
}
?>
