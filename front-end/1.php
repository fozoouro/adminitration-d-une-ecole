<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <div class="conteneur">
        <!-- Menu latéral -->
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

        <!-- Contenu principal -->
        <main class="pote" id="mainContent">
        <ul>
                <li>
                    <a href="11.php">INSCRIPTION D'UN NOUVEAU ELEVE</a>
                </li><br><br> <hr>
                <li>
                    <a href="12.php">LISTE DE TOUS LES ELEVES</a>
                </li><br><br> <hr>
                <li>
                    LISTE DES ELEVES PAR CLASSE
                    <form action="13.php" method="post">
                        <select id="nom_classe" name="nom_classe" required>
                            <option value="">-- selectionner le nom de la classe --</option>
                            <option value="SIXIEME">SIXIEME</option>
                            <option value="CINQUIEME">CINQUIEME</option>
                            <option value="QUATRIEME">QUATRIEME</option>
                            <option value="TROISIEME">TROISIEME</option>
                            <option value="SECONDE">SECONDE</option>
                            <option value="PREMIERE">PREMIERE</option>
                            <option value="TERMINALE">TERMINALE</option>
                        </select>
                        <button type="submit" >LISTER</button>
                    </form>
                </li><br> <hr>
                
            </ul>
        </main>        
    </div>

</body>
</html>