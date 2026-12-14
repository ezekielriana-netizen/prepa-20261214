<?php
function afficher($message) {
    Flight::render('formulaire', array(
        'message' => $message,
        'motos' => liste('moto'),
        'livreurs' => liste('livreur'),
        'depots' => liste('depot'),
        'zones' => liste('zone')));
}

function enregistrer() {
    $d = Flight::request()->data;
    $debut = $d['date_debut'] . ' ' . $d['heure_debut'];
    $fin = $d['date_fin'] . ' ' . $d['heure_fin'];

    if ($fin <= $debut) {
        afficher("Erreur : la fin doit etre apres le debut.");
    } elseif (dejaEnTournee($d['livreur_id'], $d['moto_id'], $debut, $fin)) {
        afficher("Erreur : ce livreur ou cette moto est deja en tournee.");
    } else {
        ajouter($d);
        afficher("Tournee enregistree.");
    }
}