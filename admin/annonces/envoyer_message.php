<?php
include("../header.php");
include("../sidebar.php");

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../connexion.php");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Récupérer uniquement les destinataires élèves, parents ou enseignants
$users = $pdo->query("
    SELECT id_utilisateur, nom, prenom, role 
    FROM Utilisateur 
    WHERE role IN ('eleve', 'parent', 'enseignant')
    ORDER BY role, nom
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content">
    <h2>Envoyer un message</h2>
    <form method="post" action="save_message.php">
        <div class="mb-3">
            <label class="form-label">Destinataire</label>
            <select name="destinataire" class="form-select" required>
                <option value="">-- Choisir --</option>
                <?php foreach($users as $u): ?>
                    <option value="<?= $u['id_utilisateur'] ?>">
                        <?= htmlspecialchars($u['prenom'].' '.$u['nom'].' ('.$u['role'].')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Sujet</label>
            <input type="text" name="sujet" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="contenu" class="form-control" rows="5" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Envoyer</button>
        <a href="boite_messages.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<?php include("../footer.php"); ?>
