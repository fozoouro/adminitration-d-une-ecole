<?php
include "connexion.php";
// Récupérer les données du formulaire
$email = $_POST['email'];
$password = $_POST['password'];

// Rechercher l'utilisateur par email
$sql = "SELECT * FROM Utilisateur WHERE email = ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    // Vérifier le mot de passe
    if (password_verify($password, $user['mot_de_passe'])) {
        // L'utilisateur est connecté : redirection selon le rôle
        session_start();
        $_SESSION['id_utilisateur'] = $user['id_utilisateur'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['role'] = $user['role'];

        switch ($user['role']) {
            case 'admin':
                header('Location: admin.php');
                break;
            case 'enseignant':
                header('Location: enseignant.php');
                break;
            case 'eleve':
                header('Location: eleve.php');
                break;
            case 'parent':
                header('Location: parent.php');
                break;
            default:
                echo "Rôle inconnu.";
        }
        exit;
    } else {
        session_start();
        $_SESSION['erreur'] = "Mot de passe incorrect";
        header("Location: ../front-end/index.php");
        exit;
    }
} else {
    session_start();
    $_SESSION['erreur'] = "Utilisateur non trouvé";
    header("Location: ../front-end/index.php");
    exit;
}
?>