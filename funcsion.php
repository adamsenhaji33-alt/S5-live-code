<?php 

/**
 * Summary of get_competence
 * @return array
 */
function get_competence(){
    $fichier = '/data/cumpetence.json';
    if(!file_exists($fichier)){
        return[];
    }

    $json_content = file_get_contents($fichier);
    $cumpetence = json_decode($json_content, true);
    return is_array($cumpetence)? $cumpetence:[];
}

/**
 * Summary of get_projets
 * @return array
 */
function get_projets(){
    $fichier = '/data/projets.json';
    if(!file_exists($fichier)){
        return[];
    }

    $json_content = file_get_contents($fichier);
    $projets = json_decode($json_content, true);
    return is_array($projets)? $projets:[];
}