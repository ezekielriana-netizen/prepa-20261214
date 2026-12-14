<?php
function liste($table) {
    return Flight::db()->query("SELECT * FROM $table")->fetchAll();
}

function dejaEnTournee($livreur, $moto, $debut, $fin) {
    $req = Flight::db()->prepare("SELECT COUNT(*) FROM tournee
        WHERE (livreur_id = ? OR moto_id = ?)
        AND TIMESTAMP(date_tournee, heure_debut) < ?
        AND TIMESTAMP(date_fin, heure_fin) > ?");
    $req->execute(array($livreur, $moto, $fin, $debut));
    return $req->fetchColumn() > 0;
}

function ajouter($d) {
    $req = Flight::db()->prepare("INSERT INTO tournee
        (date_tournee, heure_debut, date_fin, heure_fin, recette, carburant,
         moto_id, livreur_id, depot_id, zone_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $req->execute(array(
        $d['date_debut'], $d['heure_debut'], $d['date_fin'], $d['heure_fin'],
        $d['recette'], $d['carburant'],
        $d['moto_id'], $d['livreur_id'], $d['depot_id'], $d['zone_id']));
}