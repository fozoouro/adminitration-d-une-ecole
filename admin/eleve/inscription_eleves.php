<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<?php
// Récupérer niveaux, classes, années scolaires
$niveaux = $pdo->query("SELECT * FROM Niveau")->fetchAll(PDO::FETCH_ASSOC);
$annees = $pdo->query("SELECT * FROM AnneeScolaire")->fetchAll(PDO::FETCH_ASSOC);
$classes = $pdo->query("SELECT * FROM Classe")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content">
    <h2>Inscription d'un élève</h2>
    <form method="POST" action="traitement_inscription.php" id="formInscription">
        <fieldset>
            <legend>Informations élève</legend>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nom_eleve">Nom</label>
                    <input type="text" id="nom_eleve" name="nom_eleve" required class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="prenom_eleve">Prénom</label>
                    <input type="text" id="prenom_eleve" name="prenom_eleve" required class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="date_naissance">Date de naissance</label>
                    <input type="date" id="date_naissance" name="date_naissance" required class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="adresse">Adresse</label>
                    <input type="text" id="adresse" name="adresse" required class="form-control" />
                </div>

                <div class="col-md-6 mb-3">
                    <label for="niveau">Niveau</label>
                    <select id="niveau" name="niveau" required class="form-select">
                        <option value="">-- Sélectionner un niveau --</option>
                        <?php foreach($niveaux as $niveau): ?>
                            <option value="<?= $niveau['id_niveau'] ?>"><?= htmlspecialchars($niveau['nom_niveau']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="classe">Classe</label>
                    <select id="classe" name="classe" required class="form-select" disabled>
                        <option value="">-- Sélectionner une classe --</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="annee">Année scolaire</label>
                    <select id="annee" name="annee" required class="form-select">
                        <option value="">-- Sélectionner une année scolaire --</option>
                        <?php foreach($annees as $annee): ?>
                            <option value="<?= $annee['id_annee'] ?>"><?= htmlspecialchars($annee['libelle']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </fieldset>

        <fieldset class="mt-4">
            <legend>Informations parent</legend>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nom_parent">Nom du parent</label>
                    <input type="text" id="nom_parent" name="nom_parent" required class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="prenom_parent">Prénom du parent</label>
                    <input type="text" id="prenom_parent" name="prenom_parent" required class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tel_parent">Téléphone du parent</label>
                    <input type="text" id="tel_parent" name="tel_parent" required class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email_parent">Email du parent</label>
                    <input type="email" id="email_parent" name="email_parent" required class="form-control" />
                </div>
            </div>
        </fieldset>

        <button type="submit" class="btn btn-primary mt-3">Enregistrer</button>
    </form>
</div>

<script>
    const classes = <?= json_encode($classes) ?>;
    const selectNiveau = document.getElementById('niveau');
    const selectClasse = document.getElementById('classe');

    selectNiveau.addEventListener('change', () => {
        const idNiveau = selectNiveau.value;
        selectClasse.innerHTML = '<option value="">-- Sélectionner une classe --</option>';
        if (!idNiveau) {
            selectClasse.disabled = true;
            return;
        }
        const filteredClasses = classes.filter(c => c.id_niveau == idNiveau);
        filteredClasses.forEach(classe => {
            const option = document.createElement('option');
            option.value = classe.id_classe;
            option.textContent = classe.nom_classe;
            selectClasse.appendChild(option);
        });
        selectClasse.disabled = false;
    });
</script>

<?php include("../footer.php"); ?>