<?php

//? Cherche un atelier dans le tableau grâce à son id
//? return arrête la fonction IMMÉDIATEMENT dès que l'atelier est trouvé
//? Si la boucle se termine sans rien trouver, la recherche a échoué : on renvoie null
function trouverAtelier($ateliers, $id){
    foreach($ateliers as $atelier){
        if($atelier["id"] == $id){
            return $atelier;
        }
    }
    return null;
}

//? Reçoit la capacité et le nombre d'inscrits, RENVOIE le nombre de places restantes
function placesRestantes($capacite, $inscrits){
    return $capacite - $inscrits;
}

//? Reçoit le nombre de places restantes, RENVOIE le statut à afficher
function statutAtelier($places){
    if($places === 0){
        return "Complet";
    } elseif($places <= 2){
        return "Dernières places";
    } else {
        return "Disponible";
    }
}
