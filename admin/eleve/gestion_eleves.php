<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<div class="content">
    <div class="card shadow-lg p-4 border-0" style="background: #f8f9fa; border-radius: 15px;">
        <h3 class="mb-4 text-primary">
            📚 Gestion des élèves
        </h3>
        <div class="submenu">
            <a href="inscription_eleves.php" class="btn btn-outline-primary w-100 mb-2 text-start">
                📝 Inscription des élèves
            </a>
            <a href="liste_eleves.php" class="btn btn-outline-success w-100 mb-2 text-start">
                📋 Liste des élèves par classe
            </a>
            <a href="recherche_eleve.php" class="btn btn-outline-info w-100 text-start">
                🔍 Recherche d'un élève (proviseur)
            </a>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>