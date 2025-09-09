<div class="sidebar">
    <h4 class="text-center">Admin Panel</h4>
    <a href="../accueil/admin_dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_dashboarde.php' ? 'active' : '' ?>">Accueil</a>
    <a href="../eleve/gestion_eleves.php" class="<?= basename($_SERVER['PHP_SELF']) == 'gestion_eleves.php' ? 'active' : '' ?>">Gestion des élèves</a>
    <a href="../enseignant/gestion_enseignants.php" class="<?= basename($_SERVER['PHP_SELF']) == 'gestion_enseignants.php' ? 'active' : '' ?>">Gestion des enseignants</a>
    <a href="../paiement/gestion_paiements.php" class="<?= basename($_SERVER['PHP_SELF']) == 'gestion_paiements.php' ? 'active' : '' ?>">Gestion des paiements</a>
    <a href="../cours/liste_cours.php" class="<?= basename($_SERVER['PHP_SELF']) == 'gestion_cours.php' ? 'active' : '' ?>">Gestion des cours</a>
    <a href="../emploiDuTemps/emploi_classe.php" class="<?= basename($_SERVER['PHP_SELF']) == 'gestion_emploi.php' ? 'active' : '' ?>">Emploi du temps</a>
    <a href="../bulletins/gestion_bulletins.php" class="<?= basename($_SERVER['PHP_SELF']) == 'gestion_bulletins.php' ? 'active' : '' ?>">Gestion des bulletins</a>
    <a href="../annonces/ajouter_annonce.php" class="<?= basename($_SERVER['PHP_SELF']) == 'gestion_annonces.php' ? 'active' : '' ?>">Annonces</a>
    <a href="gestion_frais.php" class="<?= basename($_SERVER['PHP_SELF']) == 'gestion_frais.php' ? 'active' : '' ?>">Frais de scolarité</a>
    <a href="deconnexion.php">Déconnexion</a>
</div>