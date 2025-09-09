<?php
session_start();
require_once 'connexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $stmt = $bdd->prepare("SELECT * FROM Utilisateur WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['id_utilisateur'] = $user['id_utilisateur'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['prenom'] = $user['prenom'];
            $_SESSION['role'] = $user['role'];

            switch ($user['role']) {
                case 'admin':
                    header("Location: admin/accueil/admin_dashboard.php");
                    break;
                case 'enseignant':
                    header("Location: enseignant_dashboard.php");
                    break;
                case 'eleve':
                    header("Location: eleve_dashboard.php");
                    break;
                case 'parent':
                    header("Location: parent_dashboard.php");
                    break;
                default:
                    header("Location: index.php");
            }
            exit;
        } else {
            $_SESSION['erreur'] = "Email ou mot de passe incorrect.";
            header("Location: index.php");
            exit;
        }
    } else {
        $_SESSION['erreur'] = "Veuillez remplir tous les champs.";
        header("Location: index.php");
        exit;
    }
}
