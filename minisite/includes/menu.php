<?php
reset($menu);
$m = count($menu) + 1;
$menu[$m]['indice'] = 0;
$menu[$m]['nombre'] = menuSalir;
$menu[$m]["url"] = "logout.php";
$menu[$m]["icono"] = "../control_images/menu_salir.gif";
?>
<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td height="1" background="../control_images/sol_4.jpg" style="padding-left:10px;"><?
	
	reset($menu);
	$tempMenu = $menu;
	unset($claveAnterior);
	while (list ($claves, $vals) = each ($menu)) {
	    if(!empty($menu[$claves]['nombre']) && $menu[$claves]['indice'] == 0){
	
		$urlTemp = "";
		reset($tempMenu);
		if($menu[$claves]["url"] == ""){
			
			while (list ($clavesT, $valsT) = each ($tempMenu)) {
				if(!empty($menu[$clavesT]['nombre']) && $menu[$clavesT]['indice'] == $claves){
					$urlTemp = $menu[$clavesT]["url"] . urlConcat($menu[$clavesT]["url"]) . "idm=" . $clavesT;
					break;
				}
			}
			$linkMenu = $urlTemp;
		
		}else{
			$linkMenu = $menu[$claves]["url"] . urlConcat($menu[$claves]["url"]) . "idm=" . $claves;
		}
		
		
		
		?><a href="<? echo $linkMenu ?>" class="<? if($id_menu == $claves){echo "menu_actual";}else{echo "menu";} ?>"><? echo $menu[$claves]["nombre"] ?></a><?
  
	  $claveAnterior = $claves;
	  }
  }
  
  ?></td>
  </tr>
  <tr>
    <td height="1" background="../control_images/div_hor_pie.gif" style="background-repeat:repeat-x;"><img src="../control_images/spacer.gif" width="100" height="2"></td>
  </tr>
</table>