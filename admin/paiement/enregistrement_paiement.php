<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<?php

    // Récupérer les années scolaires
    $annees = $pdo->query("SELECT * FROM AnneeScolaire ORDER BY id_annee DESC")->fetchAll();

    // L'année sélectionnée (via GET ou POST) ou vide
    $id_annee_sel = $_GET['id_annee'] ?? '';
?>

<div class="content">
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">✅ Paiement enregistré avec succès.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-danger">❌ Une erreur est survenue lors de l'enregistrement.</div>
    <?php endif; ?>

    <h2>Enregistrement d'un paiement</h2>

    <!-- Sélection année -->
    <form method="GET" id="formSelectAnnee">
        <label><strong>Choisir l'année scolaire :</strong></label>
        <select name="id_annee" id="anneeSelect" class="form-control" required>
            <option value="">-- Sélectionner --</option>
            <?php foreach($annees as $a): ?>
                <option value="<?= $a['id_annee'] ?>" <?= ($id_annee_sel == $a['id_annee']) ? 'selected' : '' ?>><?= $a['libelle'] ?></option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if($id_annee_sel): ?>
    <!-- Formulaire de paiement complet si année choisie -->
    <form method="POST" action="traitement_paiement.php" id="formPaiement" style="margin-top:20px;">
        <input type="hidden" name="id_annee" value="<?= htmlspecialchars($id_annee_sel) ?>">

        <div class="mb-3">
            <label>Rechercher Élève</label>
            <input type="text" id="searchEleve" class="form-control" placeholder="Nom ou prénom...">
            <div id="resultSearch" class="border"></div>
        </div>

        <input type="hidden" name="id_eleve" id="id_eleve" required>

        <div class="mb-3">
            <label>Montant payé</label>
            <input type="number" name="montant" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Reste à payer</label>
            <input type="text" id="reste" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label>Période</label>
            <select name="periode" class="form-control" required>
                <option value="">Sélectionner...</option>
                <option value="1er trimestre">1er trimestre</option>
                <option value="2e trimestre">2e trimestre</option>
                <option value="3e trimestre">3e trimestre</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Mode de paiement</label>
            <select name="mode_paiement" class="form-control" required>
                <option value="">Sélectionner...</option>
                <option value="Espèces">Espèces</option>
                <option value="Mobile Money">Mobile Money</option>
                <option value="Chèque">Chèque</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
    <?php else: ?>
    <p><em>Veuillez sélectionner une année scolaire pour commencer.</em></p>
    <?php endif; ?>
</div>

<script>
    document.getElementById('anneeSelect').addEventListener('change', function(){
        document.getElementById('formSelectAnnee').submit();
    });

    <?php if($id_annee_sel): ?>
    document.getElementById('searchEleve').addEventListener('keyup', function(){
        let query = this.value.trim();
        if(query.length < 1){
            document.getElementById('resultSearch').innerHTML = '';
            return;
        }
        // Recherche filtrée par année
        fetch('recherche_eleves.php?q=' + encodeURIComponent(query) + '&id_annee=<?= $id_annee_sel ?>')
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.forEach(eleve => {
                html += `<div onclick="selectEleve(${eleve.id_eleve}, '${eleve.nom} ${eleve.prenom} - ${eleve.nom_classe}')">
                            ${eleve.nom} ${eleve.prenom} <small class="text-muted">(${eleve.nom_classe})</small>
                        </div>`;
            });
            document.getElementById('resultSearch').innerHTML = html;
        });
    });

    function selectEleve(id, nomClasse){
        document.getElementById('id_eleve').value = id;
        document.getElementById('searchEleve').value = nomClasse;
        document.getElementById('resultSearch').innerHTML = '';

        fetch('get_reste_payer.php?id=' + id + '&id_annee=<?= $id_annee_sel ?>')
        .then(res => res.json())
        .then(data => {
            document.getElementById('reste').value = data.reste + ' FCFA';
        });
    }
    <?php endif; ?>
</script>

<?php include("../footer.php"); ?>