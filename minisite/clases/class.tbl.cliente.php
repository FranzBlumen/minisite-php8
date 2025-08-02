<?php
class Cliente{
	
	//Propiedades públicas
	
	//Propiedades privadas
	var $tabla;
	var $oDBM;
	var $aErrors;
	var $prefijo;
	
	/**
	 * Constructor
	 *
	 * @return Cliente
	 */
	function Cliente($oDBM){
		$this->pref='minisite_';
		$this->tabla=$this->pref.'cliente';
		$this->oDBM=$oDBM;
		$this->aErrors=array();
	
	}
	
	
	/**
	 * Publico: inserta los datos en una tabla
	 *
	 * @param array $arrayData
	 */
	function insert($arrayData){
		/*INSERT*/
/*INSERT INTO ".$this->tabla." (id_cliente,nombre,apellido,email,telefono,fecha_caducidad,id_llave,activo,usuario_cliente,pass_cliente) VALUES (NULL,'$arrayData[nombre]','$arrayData[apellido]','$arrayData[email]','$arrayData[telefono]',$arrayData[fecha_caducidad],'$arrayData[id_llave]',$arrayData[activo],'$arrayData[usuario_cliente]','$arrayData[pass_cliente]') */
		if(!$this->validate($arrayData,'i')){
			return false;
		}
		$sql="INSERT INTO ".$this->tabla." (id_cliente,nombre,apellido,email,telefono,fecha_caducidad,id_llave,activo,usuario_cliente,pass_cliente) VALUES (NULL,'$arrayData[nombre]','$arrayData[apellido]','$arrayData[email]','$arrayData[telefono]',$arrayData[fecha_caducidad],'$arrayData[id_llave]',$arrayData[activo],'$arrayData[usuario_cliente]','$arrayData[pass_cliente]') ";
		echo $sql;
		return $this->oDBM->insertSql($sql);
		
		
	}
	
	
	/**
	 * Público: elimina un registro de la tabla
	 *
	 * @param Primary Key $id
	 */
	function delete($id_cliente){
		/*DELETE*/
/*DELETE FROM ".$this->tabla." WHERE id_cliente=$id_cliente*/
		$sql="DELETE FROM ".$this->tabla." WHERE id_cliente=$id_cliente";
		return $this->oDBM->querySimple($sql);
		
	}
	
	
	/**
	 * Público: actualiza los registros de una tabla
	 *
	 * @param array $arrayData
	 */
	function update($arrayData){
		/*UPDATE*/
/*UPDATE ".$this->tabla." SET nombre='$arrayData[nombre]' , apellido='$arrayData[apellido]' , email='$arrayData[email]' , telefono='$arrayData[telefono]' , fecha_caducidad=$arrayData[fecha_caducidad] , id_llave='$arrayData[id_llave]' , activo=$arrayData[activo] , usuario_cliente='$arrayData[usuario_cliente]' , pass_cliente='$arrayData[pass_cliente]' WHERE id_cliente=$arrayData[id_cliente]*/
		if(!$this->validate($arrayData,'u')){
			return false;
		}
		$sql="UPDATE ".$this->tabla." SET nombre='$arrayData[nombre]' , apellido='$arrayData[apellido]' , email='$arrayData[email]' , telefono='$arrayData[telefono]' , fecha_caducidad=$arrayData[fecha_caducidad] , id_llave='$arrayData[id_llave]' , activo=$arrayData[activo] , usuario_cliente='$arrayData[usuario_cliente]' , pass_cliente='$arrayData[pass_cliente]' WHERE id_cliente=$arrayData[id_cliente]";
		return $this->oDBM->querySimple($sql);
		
	}
	
	
	/**
	 * Público: devuelve los datos de un registro
	 *
	 * @param Primary Key $id
	 */
	function getRow($id_cliente){
		/*GETROW*/
/*SELECT 
id_cliente, 
nombre, 
apellido, 
email, 
telefono, 
fecha_caducidad, 
id_llave, 
activo, 
usuario_cliente, 
pass_cliente 
FROM ".$this->tabla." 
WHERE id_cliente=$id_cliente */
		$sql="SELECT 
id_cliente, 
nombre, 
apellido, 
email, 
telefono, 
fecha_caducidad, 
id_llave, 
activo, 
usuario_cliente, 
pass_cliente 
FROM ".$this->tabla." 
WHERE id_cliente=$id_cliente ";
		$array= $this->oDBM->queryToArray($sql);
		if(count($array)>0){
			return $array[0];
		}
		else{
			return false;
		}
	}
	
	
	/**
	 * Público: devuelve todos los datos de la tabla
	 *
	 */
	function getData($from=NULL,$qty=NULL){
		/*GETDATA*/
/*SELECT 
id_cliente, 
nombre, 
apellido, 
email, 
telefono, 
fecha_caducidad, 
id_llave, 
activo, 
usuario_cliente, 
pass_cliente 
FROM ".$this->tabla." */
		$sql="SELECT 
id_cliente, 
nombre, 
apellido, 
email, 
telefono, 
fecha_caducidad, 
id_llave, 
activo, 
usuario_cliente, 
pass_cliente 
FROM ".$this->tabla." ";
		if(!is_null($from)){
			$sql.= "LIMIT $from, $qty ";
		}
		return $this->oDBM->queryToArray($sql);
	}
	
	function getTotal(){
		$sql="SELECT COUNT(*) as cantidad
		FROM ".$this->tabla." ";
		$array= $this->oDBM->queryToArray($sql);
		return $array[0]['cantidad'];
	}
	
	/**
	 * Privado: Valida el ingreso de datos a una tabla
	 *
	 * @param array datos $arrayData
	 * @return bool
	 */
	function validate($arrayData,$codigo=false){
		$oDBV=new DBValidator($this->oDBM,$this->tabla);
		$oDBV->codigo=$codigo;
		$oDBV->arrayData=$arrayData;
		$b=$oDBV->validarVector();
		if($b){
			return true;
		}
		else{
			$this->aErrors=$oDBV->arrayErrores;
			return false;
		}
	}
	
	function nuevoCliente($arrayData){
		if($this->existeUsuario($arrayData['usuario_cliente'])){
			$this->aErrors[]="El nombre de usuario ya fue utilizado";
			return false;
		}
		if($this->existeLlave($arrayData['id_llave'])){
			$this->aErrors[]="El id de llave ya fue asignado";
			return false;
		}
		return $this->insert($arrayData);
	}
	
	function existeUsuario($username,$cantidad=1){
		if($this->existeData('usuario_cliente',$username,$cantidad)){
			return true;
		}
		return false;
	}
	
	function existeLlave($llave,$cantidad=1){
		if($this->existeData('id_llave',$llave,$cantidad)){
			return true;
		}
		return false;
	}
	
	function existeData($col,$val,$enCantidad=1){
		$sql="
		SELECT 
		COUNT(*) as cant
		FROM ".$this->tabla."
		WHERE $col='$val' ";
		$array=$this->oDBM->queryToArray($sql);
		if($array[0]['cant']>=$enCantidad){
			return true;
		}
		return false;
	}
	
	function actualizarCliente($arrayData){
		$data=$this->getRow($arrayData['id_cliente']);
		if($arrayData['usuario_cliente']!=$data['usuario_cliente']){
			if($this->existeUsuario($arrayData['usuario_cliente'])){
				$this->aErrors[]="El nombre de usuario ya fue utilizado";
				return false;
			}
		}
		if($arrayData['id_llave']!=$data['id_llave']){
			if($this->existeLlave($arrayData['id_llave'])){
				$this->aErrors[]="El id de llave ya fue asignado";
				return false;
			}
		}
		return $this->update($arrayData);
	}
	
	function eliminarCliente($idCli){
		return $this->delete($idCli);
	}
	
	
}
?>