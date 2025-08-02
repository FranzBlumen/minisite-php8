<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-2" />
<title>Untitled Document</title>
</head>

<body>
<? echo $_SERVER['SERVER_SOFTWARE']; ?>
<? echo $_SERVER['HTTP_HOST']; ?>
<p>Ejemplos:</p>
<p>// en windows copiar ffmpeg.exe y pthreadGC2.dll <br />
  ffmpeg -i .$full_file_name -r 10 -s 320x240 -ar 22050  -y $full_file_new_name<br />
<br />
ffmpeg -i $full_file_name -t 00:00:10 -ss 00:00:10 -vframes 1 -s 94x68 $final.jpg<br />
</p>
<form id="form1" name="form1" method="post" action="testFFmpeg.php">
  <label>
  <input name="comando" type="text" id="comando" value="<? echo (isset($_POST['comando']))? $_POST['comando']:''; ?>" size="100" />
  </label>
  <label>
  <input type="submit" name="button" id="button" value="Submit" />
  </label>
  <input name="envio" type="hidden" id="envio" value="1" />
</form>

<? 
if(isset($_POST['envio'])){
	$resultado='vacio';
	$retorno='';
	//$resultado= shell_exec($_POST['comando']);
	exec($_POST['comando'],$resultado,$retorno);
	//system($_POST['comando'],$resultado);
?>
<br />Resultado: <? if(is_array($resultado)){ print_r($resultado);}else{ echo $resultado;} ?> / <? echo $retorno; ?>
<? 
}
?>
</body>
</html>
