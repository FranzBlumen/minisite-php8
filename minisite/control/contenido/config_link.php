<?php
$ruta='../../system/configLinks/config.Link.txt';
$msgConfigurado=false;
if(isset($_POST['accion']) && $_POST['accion']=='configurarLinks'){
	$string=$_POST['myspace'].'|'.$_POST['facebook'].'|'.$_POST['youtube'].'|'.$_POST['flickr'].'|'.$_POST['hi5'];
	
	
	$fp=fopen($ruta,"wb");
	fwrite($fp,$string);
	fclose($fp);
	$msgConfigurado=true;
}

if(!file_exists($ruta) || !is_file($ruta)){
	$string='||||';
	$fp=fopen($ruta,"wb");
	fwrite($fp,$string);
	fclose($fp);
}

$fp=fopen($ruta,"rb");
$string=fread($fp,filesize($ruta));
fclose($fp);

$aData=explode('|',$string); 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Configuración de Links</title>
<style type="text/css">
#header{
	background-color:#000000;
	padding:8px;
}
#contenedor{
	margin-left:30px;
	padding:5px;

}
label {
	width:130px;
	display:block;
	float:left;
}
.divText{
	padding:3px;
}
</style>
<link href="../../style/style.css" rel="stylesheet" type="text/css" />
</head>

<body>
<div class="titulo_ext" id="header">Configuración de Links</div>
<div id="contenedor">
<form action="config_link.php" method="post" >
	<div class="subtitulo">Elementos a configurar:</div>
	<div class="divText">
		<label class="menu_sub">My Space</label>
		<input name="myspace" type="text" class="box" id="myspace" value="<? echo $aData[0]; ?>"/>
	</div>
	<div class="divText">
		<label class="menu_sub">Facebook</label>
		<input name="facebook" type="text" class="box" id="facebook" value="<? echo $aData[1]; ?>"/>
	</div>
	<div class="divText">
		<label class="menu_sub">You Tube</label>
		<input name="youtube" type="text" class="box" id="youtube" value="<? echo $aData[2]; ?>"/>
	</div>
	<div class="divText">
		<label class="menu_sub">Flickr</label>
		<input name="flickr" type="text" class="box" id="flickr" value="<? echo $aData[3]; ?>"/>
	</div>
	<div class="divText">
		<label class="menu_sub">hi5</label>
		<input name="hi5" type="text" class="box" id="hi5" value="<? echo $aData[4]; ?>"/>
	</div>
	<input type="hidden" name="accion" value="configurarLinks" />
	<input type="submit" class="bot" value="Actualizar" />
	<input type="button" class="bot" value="Cerrar" onclick="window.close();" />
</form>
</div>
</body>
</html>
