<?php
class Interfaz{
	
	function dateToInterfaz($variable){
		$ln="\n";
		$varDia='dia_'.$variable;
		$varMes='mes_'.$variable;
		$varAnio='anio_'.$variable;
			
		$string='<span>D&iacute;a:</span>'.$ln;
        $array=array();
        for($i=1;$i<32;$i++){
            $array[sprintf("%02d",$i)]=sprintf("%02d",$i);
        }
        $string.=Interfaz::armarSelect($array,$varDia);
               
        $string.='<span>Mes:</span>'.$ln;
        $array=array();
        for($i=1;$i<13;$i++){
            $array[sprintf("%02d",$i)]=sprintf("%02d",$i);
        }
        $string.=Interfaz::armarSelect($array,$varMes);
        
        
        $string.='<span>A&ntilde;o:</span>'.$ln;
        $array=array();
        $array[2008]=2008;
        $array[2009]=2009;
        $string.=Interfaz::armarSelect($array,$varAnio);
        
        return $string;
	}
	
	function dateTimeToInterfaz($variable){
		
		$ln="\n";
		$varHora='hora_'.$variable;
		$varMinuto='minuto_'.$variable;
	
		$string=Interfaz::dateToInterfaz($variable);
        
        $string.=' <span>Hora:</span>'.$ln;
        $array=array();
        for($i=1;$i<24;$i++){
            $array[sprintf("%02d",$i)]=sprintf("%02d",$i);
        }
        $string.=Interfaz::armarSelect($array,$varHora);
        
        $string.='<span>Minuto:</span>'.$ln;
        $string.='<input type="text" size="4" maxlength="2" id="'.$varMinuto.'" name="'.$varMinuto.'">'.$ln;           
		return $string;
	}
	
	function interfazToDateTime($variable,$arrayOrigen){
		return interfazToDate($variable,$arrayOrigen).sprintf("%02d",$arrayOrigen['hora_'.$variable]).sprintf("%02d",$arrayOrigen['minuto_'.$variable]).'00';
	}
	
	function interfazToDate($variable,$arrayOrigen){
		return $arrayOrigen['anio_'.$variable].sprintf("%02d",$arrayOrigen['mes_'.$variable]).sprintf("%02d",$arrayOrigen['dia_'.$variable]);
	}
	
	function desdoblarDateTime($variable,&$arrayData){
		$varDia='dia_'.$variable;
		$varMes='mes_'.$variable;
		$varAnio='anio_'.$variable;
		$varHora='hora_'.$variable;
		$varMinuto='minuto_'.$variable;
		
		$partes=explode(' ',$arrayData[$variable]);
		$partesHora=explode(':',$partes[1]);
		$partesFecha=explode('-',$partes[0]);
		
		$arrayData[$varAnio]=$partesFecha[0];
		$arrayData[$varMes]=$partesFecha[1];
		$arrayData[$varDia]=$partesFecha[2];
		$arrayData[$varHora]=$partesHora[0];
		$arrayData[$varMinuto]=$partesHora[1];
	}
	
	function desdoblarDate($variable,&$arrayData){
		$varDia='dia_'.$variable;
		$varMes='mes_'.$variable;
		$varAnio='anio_'.$variable;	
		
		$partesFecha=explode('-',$arrayData[$variable]);
		
		$arrayData[$varAnio]=$partesFecha[0];
		$arrayData[$varMes]=$partesFecha[1];
		$arrayData[$varDia]=$partesFecha[2];
	}
	
	function armarOptions($arrayData,$selected=NULL){
		$aStr=array();
		foreach($arrayData as $ind => $val){
			if(is_null($selected) || $selected!=$ind){
				$aStr[]='<option value="'.$ind.'">'.$val.'</option>';
			}
			else{
				$aStr[]='<option value="'.$ind.'" selected="selected">'.$val.'</option>';
			}
		}
		return implode("\r\n",$aStr);
	}
	
	function armarSelect($array,$id){
		$ln="\n";	
		$string='<select name="'.$id.'"  id="'.$id.'">'.$ln;
        $string.=Interfaz::armarOptions($array);
        $string.='</select>'.$ln;
        return $string;
	}
	
	function displayCalendar($name,$form){
		$cadena='
		<script language="javascript">
		addCalendar("calendar_'.$name.'", "'.$name.'", "'.$name.'", "'.$form.'");
		setColor("#71A4D7", "#E6E0CA", "#ECE9D8", "#F9F8F2", "#23507C", "#E6E0CA", "#ffffff");
		setFontColor("#F9F8F2", "#000000", "#333333", "#ffffff", "#23507C");
		</script>
        <input name="'.$name.'" onClick="Javascript: showCal(\'calendar_'.$name.'\');" type="text" class="box" id="'.$name.'" size="15" maxlength="10" />
        <a href="Javascript: showCal(\'calendar_'.$name.'\')"><img src="../control/contenido/images/icon_cal.gif" border="0" align="absmiddle" alt="" /></a>';
		echo $cadena;
	}
	
	function calendarToDate($data){
		$array=explode('/',$data);
		return $array[2].sprintf("%02d",$array[1]).sprintf("%02d",$array[0]);
	}
}
class I extends Interfaz {
	
}
?>