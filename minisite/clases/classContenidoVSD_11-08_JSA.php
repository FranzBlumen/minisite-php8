<?php

class ContenidoVSD{
       
        var $oDB;
        
        function ContenidoVSD($objConexion){
                $this->oDB=new ODBCmanager($objConexion);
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
        	
        	$sql="SELECT 
        	SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) as Titulo,
        	SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) ) Contenido
        	FROM 
        	vsd_et2_objetos
        	INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido
        	WHERE 
        	id_tipo =0
        	/* activa indica si el objeto está activo*/	
        	AND activa =1
        	/* ficha indica en que ficha está el dato que busco si no pongo ficha me salen todas, la primera ficha es la 0 */
        	AND id_ficha =0
        	/* idioma indica el idoma. Si hay solo un idioma se puede obviar */
        	AND id_idioma =$idIdioma
        	-- and id_grupo=0
        	ORDER BY 
        	vsd_et2_objetos_traduccion.id_contenido ASC
        	LIMIT 0 , 1 ";
        	$array= $this->oDB->queryToArray($sql);
        	
           return $array[0]['Contenido'];
        	
        }
        
        function getEstudios($cant=3,$idIdioma=false){
        	
        	$idIdioma=$this->getIdioma($idIdioma=false);
        	
        	$sql="SELECT 
        		SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,
        		SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Contenido
        		FROM         		
        		vsd_et2_objetos 
        		inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
        		where 
        		/* id_tipo es el número de objeto*/
        		id_tipo=0 and 
        		/* activa indica si el objeto está activo*/
        		activa=1 and
        		/* ficha indica en que ficha está el dato que busco si no pongo ficha me salen todas, la primera ficha es la 0 */
        		id_ficha=1 and 
        		/* idioma indica el idoma. Si hay solo un idioma se puede obviar */
        		id_idioma=$idIdioma 
        		-- and id_grupo=0
        		order by 
        		vsd_et2_objetos_traduccion.id_contenido asc
        		limit 0,$cant";
        	
        	$array= $this->oDB->queryToArray($sql);
        	if($cant==1){
        		return $array[0];
        	}
        	else{
        		return $array;
        	}
        	
        }
        
        function getNoticias($cant,$idIdioma=false){
        	
        	$idIdioma=$this->getIdioma($idIdioma=false);
        	
        	$sql="
        	SELECT 
        	SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,
        	SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Contenido
        	FROM 
        	vsd_et2_objetos
        	inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
        	where 
        	/* id_tipo es el número de objeto*/
        	id_tipo=0 and 
        	/* activa indica si el objeto está activo*/
        	activa=1 and
        	/* ficha indica en que ficha está el dato que busco si no pongo ficha me salen todas, la primera ficha es la 0 */
        	id_ficha=2 and 
        	/* idioma indica el idoma. Si hay solo un idioma se puede obviar */
        	id_idioma=$idIdioma 
        	-- and id_grupo=0
        	order by vsd_et2_objetos_traduccion.id_contenido asc
        	limit 0,$cant";
        	
        	$array= $this->oDB->queryToArray($sql);
        	if($cant==1){
        		return $array[0];
        	}
        	else{
        		return $array;
        	}
        	
        }
        
        function getContactos($idIdioma=false){
        	$idIdioma=$this->getIdioma($idIdioma=false);
        	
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
        	order by 
        	vsd_et2_objetos_traduccion.id_contenido asc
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
        
        /******************** FIN MINISITE ****************************/
}

?>
