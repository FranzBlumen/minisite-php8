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
        	
        	$sql="SELECT 
        	/*para el primer dato: SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) ,
        	para los datos que siguen: SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1))*/
        	SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) ) CopeteUltimasEncuestas,
        	SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) SWF
        	FROM 
        	vsd_et2_objetos
        	INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido
        	WHERE 
        	/* id_tipo es el número de objeto*/
        	id_tipo =0
        	/* activa indica si el objeto está activo*/	
        	AND activa =1
        	/* ficha indica en que ficha está el dato que busco si no pongo ficha me salen todas, la primera ficha es la 0 */
        	AND id_ficha =0
        	/* idioma indica el idoma. Si hay solo un idioma se puede obviar */
        	AND id_idioma =$idIdioma
        	-- and id_grupo=0
        	ORDER BY 
        	vsd_et2_objetos_traduccion.id_contenido DESC
        	LIMIT 0 , 1 ";
        	
        	
        	$array= $this->oDB->queryToArray($sql);
        	
        	
        	
           return $array[0];
        	
        }
        
        function getEstudios($cant=3,$idIdioma=false){
        	
        	$idIdioma=$this->getIdioma($idIdioma);
        	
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
        	
        }
        
        function getNoticias($cant,$idIdioma=false){
        	
        	$idIdioma=$this->getIdioma($idIdioma);
        	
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
        	ORDER BY vsd_et2_objetos_traduccion.id_contenido DESC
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
        	$sql="SELECT 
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
        	return $array;
        }
        
        
        
        /******************** FIN MINISITE ****************************/
}

?>
