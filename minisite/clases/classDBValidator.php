<?php
class DBValidator{

	//Propiedades publicas
	var $tabla;
	var $codigo;
	var $validacionCompleta;
	var $arrayData;
	var $arrayErrores;
	var $diccionarioActivado;
	
		
	//Propiedades privadas
	var $oDBM;
	var $tablaRef;
	var $tablaDiccionario;
	var $campoReferenciaDiccionario;
		
	/**
	 * Constructor
	 *
	 * @param string tabla $tabla
	 * @return bdValidator
	 */
	function DBValidator($oDBM,$tabla){
		$this->oDBM=$oDBM;
		$this->tablaRef="minisite_validacion";
		$this->tabla=$tabla;
		$this->validacionCompleta=true;
		$this->arrayData=array();
		$this->arrayErrores=array();
		$this->diccionarioActivado=false;
		$this->codigo=false;
	}
	
	
	
	/**
	 * Publico: valida un array de datos
	 *
	 * @return bool
	 */
	function validarVector(){
		$errores=false;
		foreach($this->arrayData as $campo => $valor){
			$sql="SELECT 
			validar, 
			parametro, 
			mensaje 
			FROM ".$this->tablaRef." 
			WHERE tabla='".$this->tabla."' AND campo='".$campo."'";
			if($this->codigo){
				$sql.=" AND codigo='".$this->codigo."'";
			}
			$array=$this->oDBM->queryToArray($sql);
			
			foreach($array as $validacion){
				$ok=$this->validar($valor,$validacion['validar'],$validacion['parametro']);
				if(!$ok and !$this->validacionCompleta){
					$this->setError($validacion['mensaje']);
					return false;
				}
				if(!$ok and $this->validacionCompleta){
					$this->setError($validacion['mensaje']);
					$errores=true;
				}
				
			}
		}
		if($errores){
			return false;
		}
		else{
			return true;
		}
	}
	
	
	
	/**
	 * Privado : valida de acuerdo a los datos de tabla
	 *
	 * @param string dato $dato
	 * @param string tipo validacion $validacion
	 * @param string $parametro
	 * @return bool
	 */
	function validar($dato,$validacion,$parametro){
		$correcto=true;
		switch($validacion){
			case 'SOLO_CARACTERES':
				if(ereg("[0-9]",$dato)){
					$correcto=false;
				}
			break;
			case 'OBLIGATORIO':
				if(trim($dato)==''){ $correcto=false; }
			break;
			case 'SOLO_NUMEROS':
				if(!is_numeric($dato)){ $correcto=false; }
			break;
			case 'EMAIL':
				if(!$this->checkmail($dato)){ $correcto=false; }
			break;
			case 'IDENTICO':
				foreach($this->arrayData as $campo => $valor){
					$correcto=false;
					if($campo==$parametro){
						if($valor==$dato){
							$correcto=true;
						}
						break;
					}
				}
			break;
			case 'DISTINTO_DE':
				if($dato==$parametro){ $correcto=false; }
			break;
			case 'EDAD':
				if($dato<1 or $dato>100){ $correcto=false; }
			break;
			case 'FECHA':
				if(!checkdate(substr($dato,4,2),substr($dato,6,2),substr($dato,0,4))){
					$correcto=false;
				}
			break;
			case 'SOLO_CARS_OBLIGATORIO':
				if(trim($dato)=='' || ereg("[0-9]",$dato)){
					$correcto=false;
				}
			break;
		}
		if($correcto){
			return true;
		}
		else{
			return false;
		}
	}
	
	
	
	/**
	 * Privado: Chequea una dirección de email
	 *
	 * @param string email $email
	 * @return bool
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
	 * Privada : filtra los datos contra inyecciones sql
	 *
	 * @param string sentencia sql $cadena
	 * @return string sentencia sql
	 */
	function filtroSQL($cadena){
		$cadena=stripslashes($cadena);
		$datos=array('$','select','SELECT','update','UPDATE','delete','DELETE','insert','INSERT','*');
		foreach($datos as $valor){
			$cadena=str_replace($valor,'x',$cadena);
		}
		if(function_exists('mysql_real_escape_string')){
			$cadena=mysql_real_escape_string($cadena,$this->con->con);
		}
		else{
			if(function_exists('mysql_real_escape_string')){
				$cadena=mysql_real_escape_string($cadena);
			}
			elseif(function_exists('mysql_escape_string')){
				$cadena=mysql_escape_string($cadena);
			}
			else{
				$cadena=addslashes($cadena);
			}
		}
		return $cadena;
	}
	
	
	
	/**
	 * Publico: filtra por SQL un vector
	 *
	 */
	function filtrarVectorSQL(){
		foreach($this->arrayData as $variable => $valor){
			$filtrado=$this->filtroSQL($valor);
			$this->arrayData[$variable]=$filtrado;
		}
	}
	
	
	
	/**
	 * Publico: activa el diccionario indicando de qué tabla se deben traducir los mensajes de error
	 *
	 * @param string $columna
	 */
	function activarDiccionario($columna){
		$this->diccionarioActivado=$columna;
	}
	
	
	
	
	/**
	 * Privado: setea el vector de errores y si es necesario los busca en el diccionario
	 *
	 * @param string texto $error
	 */
	function setError($error){
		if(!$this->diccionarioActivado){
			$this->arrayErrores[]=$error;
		}
		else{
			$sql="SELECT ".$this->diccionarioActivado." FROM ".$this->tablaDiccionario." WHERE ".$this->campoReferenciaDiccionario."='$error'";
			$query=$this->oDBM->query($sql);
			$this->arrayErrores[]=$this->oDBM->result($query,0,0);
		}
	}
	
}
?>