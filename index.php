<?php
  session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #74ebd5, #ACB6E5);
      font-family: 'Segoe UI', sans-serif;
    }

    .login-card {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.25);
      width: 100%;
      max-width: 400px;
    }

    .login-card h2 {
      text-align: center;
      color: #fff;
      margin-bottom: 30px;
    }

    .form-control {
      border-radius: 10px;
    }

    .btn-primary {
      width: 100%;
      border-radius: 10px;
      background-color: #4e54c8;
      border: none;
      transition: 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #565fc2;
    }

    .form-text {
      text-align: center;
      color: #fff;
    }

    .form-text a {
      color: #fff;
      font-weight: bold;
      text-decoration: none;
    }

    .form-text a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

    <div class="login-card">
        <h2>Connexion</h2>

        <!-- Message d'erreur -->
        <?php if (isset($_SESSION['erreur'])): ?>
            <div class="alert alert-danger">
                <?= $_SESSION['erreur']; ?>
            </div>
            <?php unset($_SESSION['erreur']); // Supprime le message après affichage ?>
        <?php endif; ?>

        <form method="post" action="traitement_connexion.php">
            <div class="mb-3">
                <label for="email" class="form-label text-white">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label text-white">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
        <p class="form-text mt-3">Nouveau eleve ? <a href="inscription.php">Inscrivez-vous</a></p>
    </div>

</body>
</html>
