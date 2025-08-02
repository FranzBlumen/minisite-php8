<? 
require_once('include_comun.php'); 
$_GET['msg']=tex_explicacion_recupera_pass;

if(isset($_POST['accion']) && $_POST['accion']=='enviarPass'){
	$ok=$oCont->recuperarPassword($_POST);
	if($ok){
		$_GET['msg']=tex_pass_enviada;
	}
	else{
		$_GET['msg']=implode('<br>',$oCont->aErrors);
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-2" />
<title>Recover Password</title>
<link href="site.css" rel="stylesheet" type="text/css" />
<!--[if lt IE 7]>
<link href="IE6.css" rel="stylesheet" type="text/css" />
<script defer type="text/javascript" src="pngfix.js"></script>
<![endif]-->
</head>

<body>
<!--<div id="<? echo ($idIdioma==1)? 'esp':'eng'; ?>-h-hd-right">-->
<div style="text-align:center; margin-top:100px;">
<form style="padding:0px; margin:0px;" name="formLogin" id="formLogin" action="recuperarPass.php" method="post"><input type="hidden" name="accion" id="accion" value="enviarPass">
 
<table width="326" border="0" align="center" cellpadding="0" cellspacing="0" style="margin-left:32px; *margin-left:0px">
        <? if(isset($_GET['msg'])){ ?>
<tr>
		    <td colspan="3" align="left" class="orang18"><? echo tex_titulo_recupera_pass; ?></td>
      </tr>
		  <tr>
		    <td colspan="3" align="left" class="lg-td-izq"><? echo urldecode($_GET['msg']); ?></td>
	      </tr>
          <? } ?>
		  <tr>
	    <td width="172" align="left" class="lg-td-izq"><input type="text" class="lg-box" name="user" value="User" /></td>
    	<td width="60" rowspan="2" align="left"><span class="lg-td-izq"><a onclick="document.getElementById('formLogin').submit();" style="cursor:pointer;"><? echo tex_aceptar; ?></a></span></td>
		  <td width="14" rowspan="2" align="left"><a onclick="document.getElementById('formLogin').submit();" style="cursor:pointer;"><img style="margin-top:3px" src="images/a-b.jpg" width="13" height="12" border="0"/></a></td>
		  </tr>
    </table>
	  
<table width="246" border="0" cellspacing="0" cellpadding="0">
		  <tr>
	    <td width="233" class="lg-td-izq2" align="right"><a href="#" onclick="window.close();" class="lg-td-izq2"><? echo tex_volver_sitio; ?></a></td>
    	<td width="13" align="right"><a href="#" onclick="window.close();"><img src="images/a-b.jpg" width="13" height="12" border="0" /></a></td>
		  </tr>
    </table>
  </form>
  </div>
</body>
</html>
