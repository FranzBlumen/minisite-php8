<? if (empty ($_SESSION['sess_id_usuario_FE'])){ ?>
<div id="<? echo ($idIdioma==1)? 'esp':'eng'; ?>-h-hd-right">
<form style="padding:0px; margin:0px;" name="formLogin" id="formLogin" action="login.php" method="post"><input type="hidden" name="accion" id="accion" value="logIn">
	  <div class="w12" id="h-box-r-bar-dots" style="margin-top:85px"></div>
		
		<table width="246" border="0" cellspacing="0" cellpadding="0" style="margin-left:32px; *margin-left:0px">
        <? if(isset($_GET['msg'])){ ?>
		  <tr>
		    <td colspan="3" align="left" class="lg-td-izq"><? echo urldecode($_GET['msg']); ?></td>
	      </tr>
          <? } ?>
		  <tr>
	    <td width="172" align="left" class="lg-td-izq"><input type="text" class="lg-box" name="user" value="User" /></td>
    	<td width="60" rowspan="2" align="left"><span class="lg-td-izq"><a onclick="document.getElementById('formLogin').submit();" style="cursor:pointer;"><? echo tex_registrarse; ?></a></span></td>
		  <td width="14" rowspan="2" align="left"><a onclick="document.getElementById('formLogin').submit();" style="cursor:pointer;"><img style="margin-top:3px" src="images/a-b.jpg" width="13" height="12" border="0"/></a></td>
		  </tr>
		  <tr>
    	<td align="left" class="lg-td-izq"><input type="password" name="pass" class="lg-box" value="Password" /></td>
	    </tr>
	  </table>
	  
<table width="246" border="0" cellspacing="0" cellpadding="0">
		  <tr>
	    <td width="233" class="lg-td-izq2" align="right"><a href="#" onclick="window.open('recuperarPass.php','recpass','toolbar=no,location=no,status=no,menubar=no,scrollbars=no,resizable=yes,width=500,height=300');" class="lg-td-izq2"><? echo tex_olvido_pass; ?></a></td>
    	<td width="13" align="right"><a href="#" onclick="window.open('recuperarPass.php','recpass','toolbar=no,location=no,status=no,menubar=no,scrollbars=no,resizable=yes,width=500,height=300');"><img src="images/a-b.jpg" width="13" height="12" border="0" /></a></td>
	  </tr>
	  </table>
	  </form>
  </div>
<? }else{ 
	require_once('../clases/class.ODBCmanager.php');
	require_once('../clases/classIdioma.php');
	require_once('../../survey/clases/class.User.php');
	require_once('../includes_FE/FE_inicio.php');
	$oDB=new ODBCmanager($conn);
	$oUser=new User($oDB);
	$dataUser=$oUser->getDataUser($_SESSION['sess_id_usuario_FE']);


?>

<div id="<? echo ($idIdioma==1)? 'esp':'eng'; ?>-hd-right">
		<div id="hd-r-user" class="user"><?php if(!empty($_SESSION['sess_nombre_usuario_FE'])){echo $_SESSION['sess_nombre_usuario_FE'];}else{echo tex_usuario;} ?></div>
		<div class="w12" id="box-r-bar-dots"></div>
		<table width="246" border="0" cellspacing="0" cellpadding="0" style="margin-left:32px; *margin-left:0px">
  <tr>
    <td width="219" height="22"><div align="right"></div></td>
    <td width="27">&nbsp;</td>
  </tr>
  <tr>
    <td height="22"><div align="right"><span class="w12"><a href="../../survey/system/index.php" style="text-decoration:none; color:#FFFFFF;" target="_self"><? echo tex_verEncPublicas; ?></a></span></div></td>
    <td><div align="right"><a href="../../survey/system/index.php" style="text-decoration:none; color:#FFFFFF;" target="_blank"><img src="images/a-b.jpg" width="13" height="12" border="0" /></a></div></td>
  </tr>
  <tr>
    <td height="22"><div align="right"><span class="w12"><a href="../../survey/system/index.php" style="text-decoration:none; color:#FFFFFF;" target="_blank"><? echo tex_verEnc; ?></a></span></div></td>
    <td><div align="right"><a href="../../survey/system/index.php" style="text-decoration:none; color:#FFFFFF;" target="_blank"><img src="images/a-b.jpg" width="13" height="12" border="0" /></a></div></td>
  </tr>
</table>
	  	</div>

<? } ?>