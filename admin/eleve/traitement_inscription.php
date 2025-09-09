<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<?php

    // Récupérer et valider les données POST
    $nom_eleve = trim($_POST['nom_eleve'] ?? '');
    $prenom_eleve = trim($_POST['prenom_eleve'] ?? '');
    $date_naissance = $_POST['date_naissance'] ?? '';
    $adresse = trim($_POST['adresse'] ?? '');
    $id_niveau = $_POST['niveau'] ?? null;
    $id_classe = $_POST['classe'] ?? null;
    $id_annee = $_POST['annee'] ?? null;

    $nom_parent = trim($_POST['nom_parent'] ?? '');
    $prenom_parent = trim($_POST['prenom_parent'] ?? '');
    $tel_parent = trim($_POST['tel_parent'] ?? '');
    $email_parent = trim($_POST['email_parent'] ?? '');

    if (!$nom_eleve || !$prenom_eleve || !$date_naissance || !$adresse || !$id_niveau || !$id_classe || !$id_annee
        || !$nom_parent || !$prenom_parent || !$tel_parent || !$email_parent) {
        die("Veuillez remplir tous les champs.");
    }

    // Génération automatique des identifiants
    function generateIdentifiant($prefix) {
        return $prefix . rand(1000, 9999);
    }

    $id_eleve_identifiant = generateIdentifiant('eleve');
    $id_parent_identifiant = generateIdentifiant('parent');

    // Génération de mot de passe
    function generatePassword($length = 8) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $pwd = '';
        for ($i = 0; $i < $length; $i++) {
            $pwd .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $pwd;
    }
    $mdp_eleve = generatePassword();
    $mdp_parent = generatePassword();

    // Vérifier email parent unique
    $stmt = $pdo->prepare("SELECT id_utilisateur FROM Utilisateur WHERE email = ?");
    $stmt->execute([$email_parent]);
    if ($stmt->fetch()) {
        die("Cet email parent existe déjà.");
    }

    try {
        $pdo->beginTransaction();

        // Utilisateur parent
        $stmt = $pdo->prepare("INSERT INTO Utilisateur (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, 'parent')");
        $stmt->execute([$nom_parent, $prenom_parent, $email_parent, password_hash($mdp_parent, PASSWORD_DEFAULT)]);
        $id_utilisateur_parent = $pdo->lastInsertId();

        // Parent
        $stmt = $pdo->prepare("INSERT INTO Parent (id_utilisateur, telephone) VALUES (?, ?)");
        $stmt->execute([$id_utilisateur_parent, $tel_parent]);
        $id_parent = $pdo->lastInsertId();

        // Utilisateur élève
        $email_eleve = $id_eleve_identifiant . '@ecole.local';
        $stmt = $pdo->prepare("INSERT INTO Utilisateur (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, 'eleve')");
        $stmt->execute([$nom_eleve, $prenom_eleve, $email_eleve, password_hash($mdp_eleve, PASSWORD_DEFAULT)]);
        $id_utilisateur_eleve = $pdo->lastInsertId();

        // Élève
        $stmt = $pdo->prepare("INSERT INTO Eleve (id_utilisateur, date_naissance, adresse, id_parent) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id_utilisateur_eleve, $date_naissance, $adresse, $id_parent]);
        $id_eleve = $pdo->lastInsertId();

        // Inscription
        $stmt = $pdo->prepare("INSERT INTO Inscription (id_eleve, id_classe, id_annee, date_inscription) VALUES (?, ?, ?, CURDATE())");
        $stmt->execute([$id_eleve, $id_classe, $id_annee]);

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Erreur lors de l'inscription : " . $e->getMessage());
    }
?>

<div class="content">
    <h3 class="mb-4">✅ Inscription réussie</h3>
    <table class="table table-bordered w-50">
        <thead class="table-light">
            <tr>
                <th>Type de compte</th>
                <th>Identifiant</th>
                <th>Mot de passe</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Élève</td>
                <td><?= htmlspecialchars($id_eleve_identifiant) ?></td>
                <td><?= htmlspecialchars($mdp_eleve) ?></td>
            </tr>
            <tr>
                <td>Parent</td>
                <td><?= htmlspecialchars($id_parent_identifiant) ?></td>
                <td><?= htmlspecialchars($mdp_parent) ?></td>
            </tr>
        </tbody>
    </table>
    <a href="?pdf=1" class="btn btn-danger">📄 Télécharger en PDF</a>
    <a href="inscription_eleves.php" class="btn btn-primary">➕ Inscrire un autre élève</a>
</div>

<?php include("../footer.php"); ?>