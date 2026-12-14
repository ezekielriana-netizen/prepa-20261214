
CREATE DATABASE coop_moto;
USE coop_moto;
CREATE TABLE moto (id INT PRIMARY KEY, immatriculation VARCHAR(50));
CREATE TABLE livreur (id INT PRIMARY KEY, nom VARCHAR(50));
CREATE TABLE depot (id INT PRIMARY KEY, nom VARCHAR(50));
CREATE TABLE zone (id INT PRIMARY KEY, nom VARCHAR(50));

CREATE TABLE distance (
    depot_id INT,
    zone_id INT,
    km DECIMAL(10,2),
    PRIMARY KEY (depot_id, zone_id),
    FOREIGN KEY (depot_id) REFERENCES depot(id),
    FOREIGN KEY (zone_id) REFERENCES zone(id)
);

CREATE TABLE tournee (
    id INT PRIMARY KEY,
    date_tournee DATE,
    heure_debut TIME,
    date_fin DATE,
    heure_fin TIME,
    recette INT,
    carburant INT,
    moto_id INT,
    livreur_id INT,
    depot_id INT,
    zone_id INT,
    FOREIGN KEY (moto_id) REFERENCES moto(id),
    FOREIGN KEY (livreur_id) REFERENCES livreur(id),
    FOREIGN KEY (depot_id, zone_id) REFERENCES distance(depot_id, zone_id)
);

CREATE TABLE panne (
    id INT PRIMARY KEY,
    moto_id INT,
    date_debut DATE,
    date_fin DATE,
    FOREIGN KEY (moto_id) REFERENCES moto(id)
);

CREATE TABLE versement_minimum (
    moto_id INT,
    date_debut DATE,
    montant INT,
    PRIMARY KEY (moto_id, date_debut),
    FOREIGN KEY (moto_id) REFERENCES moto(id)
);
CREATE TABLE parametre (
    date_debut DATE PRIMARY KEY,
    taux_haut DECIMAL(10,2),
    taux_bas DECIMAL(10,2)
);

CREATE TABLE mois (debut DATE PRIMARY KEY, fin DATE);
