<?php 
    $documento = "05570714000159";
    $documento = str_replace("-", "", (str_replace(".", "", trim($documento))));

    $tamanho = strlen($documento);
    if($tamanho == 11){
        echo substr($documento, 0, 3).".".substr($documento, 3, 3).".".substr($documento, 6, 3)."-".substr($documento, 9, 2);
    }
    else if($tamanho == 14){
        echo substr($documento, 0, 2).".".substr($documento, 2, 3).".".substr($documento, 5, 3)."/".substr($documento, 8, 4)."-".substr($documento, 12, 2);
    }
    else{
        echo "Numero inválido!";
    }
    
?>