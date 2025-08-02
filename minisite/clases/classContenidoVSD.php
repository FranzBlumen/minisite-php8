<?php

class ContenidoVSD{
       
        var $oDB;
        var $aErrors;
        
        function ContenidoVSD($objConexion){
                $this->oDB=new ODBCmanager($objConexion);
                $this->aErrors=array();
        }
        
         

        function getTituloPagina($idIdioma = false){
                
            $idIdioma=$this->getIdioma($idIdioma);

            return tit_pagina;

        }

               
        function getIdioma($idIdioma){
                if($idIdioma===false){
                        return $_SESSION['CONTROL']['IDIOMA'];
                }
                else{
                        return $idIdioma;
                }
        }
        
      
  
        
        /********************* MINISITE ******************************/
        
        
        function getCopete($idIdioma=1){
        	
        	$idIdioma=$this->getIdioma($idIdioma=false);
        	
        	/*$sql="SELECT 
        	SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) as Titulo,
        	SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) ) Contenido
        	FROM 
        	vsd_et2_objetos
        	INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido
        	WHERE 
        	id_tipo =0
        	
        	AND activa =1
        	
        	AND id_ficha =0
        	
        	AND id_idioma =$idIdioma
        	-- and id_grupo=0
        	ORDER BY 
        	vsd_et2_objetos_traduccion.id_contenido DESC
        	LIMIT 0 , 1 ";*/
        	
        	
        	/*para el primer dato: SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) ,
        	para los datos que siguen: SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1))*/
        	
        	/*$sql="SELECT 
        	SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) ) CopeteUltimasEncuestas,
        	SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) SWF
        	FROM 
        	vsd_et2_objetos
        	INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido
        	WHERE 
        
        	id_tipo =0
        	
        	AND activa =1
        	
        	AND id_ficha =0
        	
        	AND id_idioma =$idIdioma
        	-- and id_grupo=0
        	ORDER BY 
        	vsd_et2_objetos_traduccion.id_contenido DESC
        	LIMIT 0 , 1 ";*/
        	
        	$sql="
        	SELECT
		     SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' ,- ( 1 ) ) SWF
		     FROM
		     vsd_et2_objetos
		    INNER JOIN vsd_et2_objetos_traduccion ON
		    vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido
		    WHERE
		    id_tipo =0
		    AND activa =1
		    AND id_ficha =0
		    AND id_idioma =$idIdioma
		    ORDER BY
		    vsd_et2_objetos_traduccion.id_contenido DESC
		    LIMIT 0 , 1";
        	
        	
        	$array= $this->oDB->queryToArray($sql);
        	
        	
        	
           return $array[0];
        	
        }
        
        function getEstudios($cant=3,$idIdioma=false){
        	
        	$idIdioma=$this->getIdioma($idIdioma);
        	require_once('../../survey/clases/class.Encuesta.php');
        	$oE=new Encuesta($this->oDB);
        	return $oE->getEncuestasPublicas(1,3);
        	
        	/*
        	$sql="SELECT 
        		SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,
        		SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Contenido
        		FROM         		
        		vsd_et2_objetos 
        		inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
        		where 
        		
        		id_tipo=0 and 
        		
        		activa=1 and
        		
        		id_ficha=1 and 
        		
        		id_idioma=$idIdioma 
        		-- and id_grupo=0
        		ORDER BY
        		vsd_et2_objetos_traduccion.id_contenido DESC
        		limit 0,$cant";
        	
        	$array= $this->oDB->queryToArray($sql);
        	if($cant==1){
        		return $array[0];
        	}
        	else{
        		return $array;
        	}
        	*/
        	
        }
        
        function getNoticias($cant,$idIdioma=false){
        	
        	$idIdioma=$this->getIdioma($idIdioma);
        	
        	/*$sql="
        	SELECT 
        	SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,
        	SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Contenido
        	FROM 
        	vsd_et2_objetos
        	inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
        	where 
        	
        	id_tipo=0 and 
        	
        	activa=1 and
        	
        	id_ficha=2 and 
        	
        	id_idioma=$idIdioma 
        	-- and id_grupo=0
        	ORDER BY vsd_et2_objetos_traduccion.id_contenido DESC
        	limit 0,$cant";*/
        	
        	$sql=" 
        	SELECT 
        	/* para el primer dato: SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) , para los datos que siguen: SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) */
        	SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) Titulo, SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) ) Contenido
        	FROM vsd_et2_objetos
        	INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido
        	WHERE 
        	/* id_tipo es el número de objeto*/id_tipo =0
        	AND /* activa indica si el objeto está activo*/activa =1
        	AND /* ficha indica en que ficha está el dato que busco si no pongo ficha me salen todas, la primera ficha es la 0 */id_ficha =1
        	AND id_idioma =$idIdioma   
        	AND id_grupo=0
        	ORDER BY vsd_et2_objetos_traduccion.id_contenido DESC
        	LIMIT 0 , $cant ";
        	
        	$array= $this->oDB->queryToArray($sql);
        	if($cant==1){
        		return $array[0];
        	}
        	else{
        		return $array;
        	}
        	
        }
        
        function getContactos($idIdioma=false){
        	$idIdioma=$this->getIdioma($idIdioma);
        	
        	$sql="
        	SELECT 
        	SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Pais,
        	SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Imagen,
        	SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Contacto
        	FROM 
        	vsd_et2_objetos 
        	inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
        	where 
        	/* id_tipo es el número de objeto*/
        	id_tipo=1 and 
        	/* activa indica si el objeto está activo*/
        	activa=1 and
        	/* ficha indica en que ficha está el dato que busco si no pongo ficha me salen todas, la primera ficha es la 0 */
        	id_ficha=0 and 
        	/* idioma indica el idoma. Si hay solo un idioma se puede obviar */
        	id_idioma=$idIdioma 
        	-- and id_grupo=0
        	ORDER BY 
        	vsd_et2_objetos_traduccion.id_contenido DESC
        	limit 0,4
        	";
        	
        	$array= $this->oDB->queryToArray($sql);
        	return $array;
        	
        }
        
        function getEncuestasUser(){
        	
        }
        
        function getEncuestasPublicas(){
        	require_once('../../survey/clases/class.Encuesta.php');
        	$oE=new Encuesta($this->oDB);
        	return $oE->getEncuestasPublicas();
        }
        
         function getUltimaEncuestaPublica(){
        	require_once('../../survey/clases/class.Encuesta.php');
        	$oE=new Encuesta($this->oDB);
        	return $oE->getEncuestasPublicas(0,1);
        }
        
        function getDatosQuienesSomos($idIdioma=false){
        	
        	$idIdioma=$this->getIdioma($idIdioma);
        	
        	$sql="SELECT 
        	SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,
        	SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Subtitulo,
        	SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Texto
        	FROM 
        	vsd_et2_objetos 
        	inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
        	WHERE 
        	id_tipo=2 and 
        	activa=1 and
        	id_ficha=1 and
        	id_idioma=$idIdioma ";
        	
        	$array= $this->oDB->queryToArray($sql);
        	return $array;
        	
        }
        
        function getDatosTituloDerecha($idIdioma=false){
        	
        	$idIdioma=$this->getIdioma($idIdioma);
        	
        	$sql="SELECT 
        	SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,
        	SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Subtitulo,
        	SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Texto
        	FROM 
        	vsd_et2_objetos 
        	inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
        	WHERE 
        	id_tipo=2 and 
        	activa=1 and
        	id_ficha=2 and
        	id_idioma=$idIdioma ";
        	
        	$array= $this->oDB->queryToArray($sql);
        	return $array;
        	
        }
        
        function getEncabezadoQuienesSomos($idIdioma=false){
        	
        	$idIdioma=$this->getIdioma($idIdioma);
        	
        	$sql="SELECT 
        	SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 1 ) , '[_VSD_]' , - ( 1 ) ) Imagen,
        	SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Texto1,
        	SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Texto2,
        	SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) Texto3
        	FROM 
        	vsd_et2_objetos
        	INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido
        	WHERE 
        	id_tipo =2
        	AND activa =1
        	AND id_ficha =0
        	AND id_idioma =1
        	-- and id_grupo=0
        	ORDER BY 
        	vsd_et2_objetos_traduccion.id_contenido DESC
        	LIMIT 0 , 1 ";
        	
        	$array= $this->oDB->queryToArray($sql);
        	return $array[0];
        	
        }
        
        function getDownLoads($idIdioma=false){
        	$idIdioma=$this->getIdioma($idIdioma);
        	require_once('../../survey/clases/class.Encuesta.php');
        	$oE=new Encuesta($this->oDB);
        	return $oE->getEncuestasPublicas(0,10);
        	/*$sql="SELECT 
        	SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) Nombre, 
        	SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]', - ( 1 ) ) Descripcion, 
        	SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 3 ) , '[_VSD_]', - ( 1 ) ) PDF
        	FROM vsd_et2_objetos
        	INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido
        	WHERE id_tipo =3
        	AND activa =1
        	AND id_ficha =0
        	AND id_idioma =$idIdioma
        	ORDER BY vsd_et2_objetos_traduccion.id_contenido DESC ";
        	$array= $this->oDB->queryToArray($sql);
        	return $array;*/
        	
        }
        
        function registrarUsuario($arrayData){
        
        	if(trim($arrayData['nombre'])=='' ||
        	trim($arrayData['apellido'])=='' ||
        	trim($arrayData['user'])=='' ||
        	trim($arrayData['pass'])=='' ||
        	trim($arrayData['email'])=='' ||
        	trim($arrayData['telefono'])=='' ||
        	trim($arrayData['empresa'])==''
        	){
        		$this->aErrors[]=tex_error_debe_completar;
        	}
        	
        	if($arrayData['pass']!=$arrayData['rpass']){
        		$this->aErrors[]=tex_error_pass;
        	}
        	
        	if(!checkmail($arrayData['email'])){
        		$this->aErrors[]=tex_error_mail;
        	}
        	
        	if(count($this->aErrors)>0){
        		return false;
        	}
        		
        	
	        $arrayDataUser['nombre']=$arrayData['nombre'];
			$arrayDataUser['apellido']=$arrayData['apellido'];
			$arrayDataUser['user']=$arrayData['user'];
			$arrayDataUser['pass']=$arrayData['pass'];
			$arrayDataUser['email']=$arrayData['email'];
			$arrayDataUser['empresa']=$arrayData['empresa'];
			$arrayDataUser['direccion1']=$arrayData['direccion1'];
			$arrayDataUser['direccion2']=$arrayData['direccion2'];
			$arrayDataUser['ciudad']=$arrayData['ciudad'];
			$arrayDataUser['cp']=$arrayData['cp'];
			$arrayDataUser['provincia']=$arrayData['provincia'];
			$arrayDataUser['pais']=$arrayData['pais'];
			$arrayDataUser['cargo']=$arrayData['cargo'];
			$arrayDataUser['telefono']=$arrayData['telefono'];
			$arrayDataUser['llave']='';
			$arrayDataUser['fecha_llave']='';
			$arrayDataUser['es_publico']=1;
			$arrayDataUser['activo']=1;
		
        	require_once('../../survey/clases/class.User.php');
        	$oUsu=new User($this->oDB);
        	$idUser=$oUsu->registrarUsuarioPublico($arrayDataUser);
        	if($idUser){
        		$mensaje='  <p><font size="2" face="Arial, Helvetica, sans-serif"><strong>'.$arrayDataUser['nombre'].' '.$arrayDataUser['apellido'].':</strong></font></p>
          <p><font size="2" face="Arial, Helvetica, sans-serif">Su registraci&oacute;n se ha llevado a cabo exitosamente. En breve un operador se comunicar&aacute; con Usted para indicarle los pasos a seguir.<br>
          Usuario: '.$arrayDataUser['user'].'<br>
          Password:'.$arrayDataUser['pass'].'</font></p>';
        		$oUsu->enviarMensaje($idUser,'Registracion Exitosa',$mensaje);
        		
        		require_once('../../survey/clases/class.Encuesta.php');
        		$oE=new Encuesta($this->oDB);
        		
        		$mensaje='  <p><font size="2" face="Arial, Helvetica, sans-serif"><strong> Se ha registrado el usuario '.$arrayDataUser['nombre'].' '.$arrayDataUser['apellido'].' ('.$arrayDataUser['user'].'):</strong></font></p>
          <p><font size="2" face="Arial, Helvetica, sans-serif">
          Encuestas Solicitadas:
          <ul>';
         
        		if(isset($_POST['encuestas'])){
        			foreach($_POST['encuestas'] as $item){
        				$data=$oE->getDatosEncuesta($item);
        				$mensaje.='<li>'.$data['encuestas_id'].' - '.$data['encuestas_nombre'].'</li>';
        			}
        		}
        		
         $mensaje.='</ul>
          </font></p>';	
         	
        		$oUsu->enviarMensaje(emailSistema,'Registracion De Usuario',$mensaje);
        		
        		return true;
        	}
        	else{
        		$this->aErrors[]=tex_error_user;
        		return false;
        	}
        	
        }
        
        function enviarEncuestasUsuario($arrayData){
        	require_once('../../survey/clases/class.User.php');
        	$oUsu=new User($this->oDB);
        	$res=$oUsu->logIn($arrayData['user'],$arrayData['user']);
        	if($res==2 || $res==3 || $res==6){
        		$dataUser=$oUsu->getDataByUsername($arrayData['user']);
        		require_once('../../survey/clases/class.Encuesta.php');
        		$oE=new Encuesta($this->oDB);
        		
        		$mensaje='  <p><font size="2" face="Arial, Helvetica, sans-serif"><strong> Usuario '.$dataUser['nombre'].' '.$dataUser['apellido'].' ('.$dataUser['user'].'):</strong></font></p><p><font size="2" face="Arial, Helvetica, sans-serif">Encuestas Solicitadas:<ul>';
         
        		if(isset($arrayData['encuestas'])){
        			foreach($arrayData['encuestas'] as $item){
        				$data=$oE->getDatosEncuesta($item);
        				$mensaje.='<li>'.$data['encuestas_id'].' - '.$data['encuestas_nombre'].'</li>';
        			}
        		}
        		
         		$mensaje.='</ul></font></p>';	
         	
        		$oUsu->enviarMensaje(emailSistema,'Pedido de Encuestas',$mensaje);
        		
        		return true;
        	}
        	else{
        		$this->aErrors[]=tex_error_user;
        		return false;
        	}
        }
        
        function mailUsuario($idUser,$asunto,$contenido){
        	require_once('../../survey/clases/class.User.php');
        	$oUsu=new User($this->oDB);
        	$oUsu->enviarMensaje($idUser,$asunto,$contenido);
        }
        
        function recuperarPassword($arrayData){
        	require_once('../../survey/clases/class.User.php');
        	$oUsu=new User($this->oDB);
        	$data=$oUsu->getDataByUsername($arrayData['user']);
        	if(!$data){
        		$this->aErrors[]='El usuario no existe';
        		return false;
        	}
        	
        	
        	
        	$mensaje='  <p><font size="2" face="Arial, Helvetica, sans-serif"><strong>'.$data['nombre'].' '.$data['apellido'].':</strong></font></p>
          <p><font size="2" face="Arial, Helvetica, sans-serif">Conforme a su pedido, le enviamos sus datos de ingreso:<br>
          Usuario: '.$data['user'].'<br>
          Password:'.$data['pass'].'<br>
          Si Ud. no había solicitado estos datos, comuníquese con nosotros para informar la novedad.
          </font></p>';
        	$oUsu->enviarMensaje($data['id_usuario'],'Recuperar Password',$mensaje);
        	return true;
        	
        }
        
        
        /******************** FIN MINISITE ****************************/
}

?>
