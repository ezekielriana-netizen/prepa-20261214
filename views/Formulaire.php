<h1>Saisie d'une tournee</h1>
<p><?= $message ?></p>

<form method="post" action="/tournee">
    <p>Debut :
        <input type="date" name="date_debut" required>
        <input type="time" name="heure_debut" required></p>
    <p>Fin :
        <input type="date" name="date_fin" required>
        <input type="time" name="heure_fin" required></p>
    <p>Recette : <input type="number" name="recette" min="0" required></p>
    <p>Carburant : <input type="number" name="carburant" min="0" required></p>

    <p>Moto : <select name="moto_id">
        <?php foreach ($motos as $m) { ?>
            <option value="<?= $m['id'] ?>"><?= $m['immatriculation'] ?></option>
        <?php } ?>
    </select></p>

    <p>Livreur : <select name="livreur_id">
        <?php foreach ($livreurs as $l) { ?>
            <option value="<?= $l['id'] ?>"><?= $l['nom'] ?></option>
        <?php } ?>
    </select></p>

    <p>Depot : <select name="depot_id">
        <?php foreach ($depots as $dep) { ?>
            <option value="<?= $dep['id'] ?>"><?= $dep['nom'] ?></option>
        <?php } ?>
    </select></p>

    <p>Zone : <select name="zone_id">
        <?php foreach ($zones as $z) { ?>
            <option value="<?= $z['id'] ?>"><?= $z['nom'] ?></option>
        <?php } ?>
    </select></p>

    <button type="submit">Enregistrer</button>
</form>