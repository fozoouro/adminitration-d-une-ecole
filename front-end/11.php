<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>gestion des élèves</title>
</head>
<body>
    <div class="conteneur">
        <nav class="aloba" id="menu">
            <h1>GESTION SCOLAIRE</h1>
            <ul class="item">
                <li><a href="accueil.html">ACCUEIL</a></li>
                <li><a href="1.php">GESTION DES ELEVES</a></li>
                <li><a href="2.php">GESTION DES ENSEIGNANTS</a></li>
                <li><a href="3.html">GESTION DES PAIEMENTS</a></li>
                <li><a href="4.html">GESTION DES BULLETINS</a></li>
                <li><a href="5.html">GESTION DES COURS</a></li>
                <li><a href="6.html">EMPLOI DU TEMPS</a></li>
                <li><a href="6.html">LES ANNONCES</a></li>
                <li><a href="logout.php">DECONNEXION</a></li>
            </ul>
        </nav>
        <div class="pote">
            <?php if (!empty($message)): ?>
                <div style="padding: 10px; margin-bottom: 10px; background-color: <?php echo strpos($message, 'succès') !== false ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo strpos($message, 'succès') !== false ? '#155724' : '#721c24'; ?>; border: 1px solid <?php echo strpos($message, 'succès') !== false ? '#c3e6cb' : '#f5c6cb'; ?>;">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

        <div class="enre">
            <form action="traitement1.php" method="post">

                <label for="nom">NOM :</label>
                <input type="text" name="nom" class="sol" required><br>

                <label for="prenom">Prénom :</label>
                <input type="text" name="prenom" class="sol" required><br>

                <label>Sexe :</label>
                <input type="radio" id="sexe_m" name="sexe" value="M" required>
                <label for="sexe_m">Masculin</label>
                <input type="radio" id="sexe_f" name="sexe" value="F" required>
                <label for="sexe_f">Féminin</label><br>

                <label for="date_naissance">Date de naissance :</label>
                <input type="date" name="date_naissance" class="sol" required><br>

                <label for="adresse">Adresse :</label>
                <input type="text" name="adresse" class="sol" required><br>

                <!-- Niveau -->
                <label for="niveau">Niveau :</label>
                <select id="niveau" name="niveau" required>
                    <option value="">-- Choisir le niveau --</option>
                    <?php
                    try {
                        include 'connexion.php';
                        $sql = "SELECT id_niveau, nom_niveau FROM Niveau";
                        $stmt = $bdd->prepare($sql);
                        $stmt->execute();
                        $niveaux = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($niveaux as $niveau) {
                            echo '<option value="' . $niveau['id_niveau'] . '">' . htmlspecialchars($niveau['nom_niveau']) . '</option>';
                        }
                    } catch (PDOException $e) {
                        echo '<option disabled>Erreur : ' . htmlspecialchars($e->getMessage()) . '</option>';
                    }
                    ?>
                </select><br>

                <!-- Classe -->
                <label for="classe">Classe :</label>
                <select id="classe" name="id_classe" required>
                    <option value="">-- Choisir une classe --</option>
                </select><br>

                <label for="nom_parent">Nom du parent :</label>
                <input type="text" name="nom_parent" class="sol" required><br>

                <label for="prenom_parent">Prénom du parent :</label>
                <input type="text" name="prenom_parent" class="sol" required><br>

                <label for="telephone">Téléphone :</label>
                <input type="text" name="telephone" class="sol" required><br><br>

                <button type="submit">Enregistrer</button>
                <button type="reset">Supprimer</button>
            </form>
        </div>

      </div>
      
    <script>
        // Gestion dynamique des classes selon le niveau
        document.getElementById('niveau').addEventListener('change', function () {
            const niveau = this.value; // Récupère la valeur sélectionnée (COLLEGE ou LYCEE)
            const classeSelect = document.getElementById('classe'); // Sélecteur pour la liste déroulante des classes

            // Réinitialise les options de la liste déroulante
            classeSelect.innerHTML = '<option value="">-- Choisir une classe --</option>';

            if (niveau) {
                // Envoie une requête pour obtenir les classes associées
                fetch('traitement.php?niveau=' + niveau)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Erreur réseau : ' + response.status);
                        }
                        return response.json(); // Convertit la réponse JSON
                    })
                    .then(data => {
                        console.log('Données reçues :', data); // Vérifie les données dans la console
                        if (data.length === 0) {
                            console.warn('Aucune classe trouvée pour ce niveau.');
                        }
                        // Ajoute chaque classe à la liste déroulante
                        data.forEach(classe => {
                            const option = document.createElement('option');
                            option.value = classe.ID_CLASSE; // Utilise la clé ID_CLASSE
                            option.textContent = classe.NOM_CLASSE; // Utilise la clé NOM_CLASSE
                            classeSelect.appendChild(option); // Ajoute l'option au menu
                        });
                    })
                    .catch(error => console.error('Erreur AJAX :', error)); // Gère les erreurs
            }
        });
    </script>
</body>
</html>