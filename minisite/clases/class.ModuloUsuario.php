<?php

class ModuloUsuario extends Modulo {
	
	/* Propiedades Publicas */
	var $arrayClientes;
	
	/* Propiedades Privadas */
	var $paginado;
	var $total;
	var $mostrarEliminacion;
	var $mostrarEdicion;
	var $cantidad;
	var $proximo;
	var $ultimo;
	var $edicion;
	
	function ModuloUsuario($modAccion,$GET,$POST,$FILES,$objConexion){
		
		$this->permisoId=0;
		$this->permisoModulo='USUARIO';
		$this->permisoTipo='usuario';
		$this->mostrarEliminacion=false;
		$this->mostrarEdicion=false;
		$this->defaultExec='inicio';
		$this->rutaTemplates='mod_usuario/';
		$this->rutaTemp='';
		$this->paginado=15;
		$this->edicion=false;
		$this->Modulo($modAccion,$GET,$POST,$FILES,$objConexion);
		
		$this->execEvents();
		
	}
	
	function inicio(){
		$this->MSG='Testeando el sistema';
		
		
		$this->load('usuario_tpl.php');
	}
	
	function nuevoUsuario(){
		if(!$this->autorizado("C")){
			return;
		}
		
		$this->fillForm('formCliente','accion','cargarUsuario');
		$this->activate('panelForm');
		$this->load('usuario_tpl.php');
	}
	
	function cargarUsuario(){
		if(!$this->autorizado("C")){
			return;
		}
		$this->POST['fecha_caducidad']=I::calendarToDate($this->POST['fecha_caducidad']);
		
		$oCli=new Cliente($this->oDB);
		if($oCli->nuevoCliente($this->POST)){
			$this->MSG='El cliente fue creado';
			$this->verListado();
		}
		else{
			$this->ERROR=true;
			$this->ERRORS=$oCli->aErrors;
			$this->nuevoUsuario();
		}
		
	}
	
	function verListado(){
		if(!$this->autorizado("V")){
			return;
		}
		if($this->autorizado("E",false)){
			$this->mostrarEdicion=true;
		}
		if($this->autorizado("B",false)){
			$this->mostrarEliminacion=true;
		}
		if(!isset($this->GET['inicio'])){
			$this->GET['inicio']=0;
		}
		$oCli=new Cliente($this->oDB);
		$this->arrayClientes=$oCli->getData($this->GET['inicio'],$this->paginado);
		$this->cantidad=$oCli->getTotal();
		$this->proximo=$this->GET['inicio']+$this->paginado;
		$this->anterior=$this->GET['inicio']-$this->paginado;
		if($this->anterior<0){
			$this->anterior=false;
		}
		if($this->proximo>$this->cantidad){
			$this->proximo=false;
		}
		$this->ultimo=0;
		if($this->cantidad>0){
			$this->ultimo=ceil($this->cantidad/$this->paginado)-1;
		}
		$this->activate('panelListado');
		$this->load('usuario_tpl.php');
	}
	
	function editarCliente(){
		if(!$this->autorizado("C")){
			return;
		}
		$this->edicion=true;
		$oCli=new Cliente($this->oDB);
		$this->DATAFORM['formCliente']=$oCli->getRow($this->GET['id_cliente']);
		$this->fillForm('formCliente','accion','actualizarUsuario');
		$this->activate('panelForm');
		$this->load('usuario_tpl.php');
	}
	
	function actualizarUsuario(){
		if(!$this->autorizado("E")){
			return;
		}
		$this->POST['fecha_caducidad']=I::calendarToDate($this->POST['fecha_caducidad']);
		
		$oCli=new Cliente($this->oDB);
		if($oCli->actualizarCliente($this->POST)!==false){
			$this->MSG='El cliente fue actualizado';
			$this->verListado();
		}
		else{
			$this->ERROR=true;
			$this->ERRORS=$oCli->aErrors;
			$this->GET['id_cliente']=$this->POST['id_cliente'];
			$this->editarCliente();
		}
	}
	
	function eliminarCliente(){
		$oCli=new Cliente($this->oDB);
		$oCli->eliminarCliente($this->GET['id_cliente']);
		$this->MSG='El cliente fue eliminado';
			$this->verListado();
	}
		
	
}