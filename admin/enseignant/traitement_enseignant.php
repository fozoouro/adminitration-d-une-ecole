<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<?php
    function generateIdentifiant($prefix) {
        return $prefix . rand(1000, 9999);
    }

    function generatePassword($length = 8) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $pwd = '';
        for ($i = 0; $i < $length; $i++) {
            $pwd .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $pwd;
    }

    // Récupération des champs
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $date_naissance = $_POST['date_naissance'] ?? '';
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validation simple
    if (!$nom || !$prenom || !$date_naissance || !$telephone || !$email) {
        $_SESSION['error'] = "Tous les champs obligatoires doivent être remplis.";
        header("Location: ajouter_enseignant.php");
        exit;
    }

    try {
        $pdo->beginTransaction();

        $identifiant = generateIdentifiant('enseignant');
        $mdp = generatePassword();

        // Insertion dans Utilisateur
        $stmt = $pdo->prepare("INSERT INTO Utilisateur (nom, prenom, email, mot_de_passe, role) 
                            VALUES (?, ?, ?, ?, 'enseignant')");
        $stmt->execute([$nom, $prenom, $email, password_hash($mdp, PASSWORD_DEFAULT)]);
        $id_utilisateur = $pdo->lastInsertId();

        // Insertion dans Enseignant (sans matière)
        $stmt = $pdo->prepare("INSERT INTO Enseignant (id_utilisateur, date_naissance, telephone) 
                            VALUES (?, ?, ?)");
        $stmt->execute([$id_utilisateur, $date_naissance, $telephone]);

        $pdo->commit();

        $_SESSION['enseignant_info'] = [
            'identifiant' => $identifiant,
            'mot_de_passe' => $mdp,
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'date_naissance' => $date_naissance,
            'telephone' => $telephone
        ];

        header("Location: enseignant_enregistre.php");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Erreur lors de l'enregistrement : " . $e->getMessage();
        header("Location: ajouter_enseignant.php");
        exit;
    }
?>

<?php include("../footer.php"); ?>