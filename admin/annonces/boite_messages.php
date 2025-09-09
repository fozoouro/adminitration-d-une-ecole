<?php
include("../header.php");
include("../sidebar.php");

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../connexion.php");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id_user = $_SESSION['id_utilisateur'];

// Messages reçus
$reception = $pdo->prepare("
    SELECT m.id_message, m.sujet, m.date_envoi,
           u.nom, u.prenom, u.role
    FROM Message m
    JOIN Utilisateur u ON m.expediteur_id = u.id_utilisateur
    WHERE m.destinataire_id = ?
    ORDER BY m.date_envoi DESC
");
$reception->execute([$id_user]);
$messages_recus = $reception->fetchAll(PDO::FETCH_ASSOC);

// Messages envoyés
$envoi = $pdo->prepare("
    SELECT m.id_message, m.sujet, m.date_envoi,
           u.nom, u.prenom, u.role
    FROM Message m
    JOIN Utilisateur u ON m.destinataire_id = u.id_utilisateur
    WHERE m.expediteur_id = ?
    ORDER BY m.date_envoi DESC
");
$envoi->execute([$id_user]);
$messages_envoyes = $envoi->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content">
    <h2>Boîte de messages</h2>
    <a href="envoyer_message.php" class="btn btn-primary mb-3">Nouveau message</a>

    <ul class="nav nav-tabs" id="messageTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="recu-tab" data-bs-toggle="tab" href="#recu" role="tab">Reçus</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="envoye-tab" data-bs-toggle="tab" href="#envoye" role="tab">Envoyés</a>
        </li>
    </ul>

    <div class="tab-content mt-3">
        <div class="tab-pane fade show active" id="recu" role="tabpanel">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Expéditeur</th>
                        <th>Sujet</th>
                        <th>Date</th>
                        <th>Lire</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($messages_recus as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['prenom'].' '.$m['nom'].' ('.$m['role'].')') ?></td>
                        <td><?= htmlspecialchars($m['sujet']) ?></td>
                        <td><?= $m['date_envoi'] ?></td>
                        <td>
                            <a href="lire_message.php?id=<?= $m['id_message'] ?>" class="btn btn-sm btn-info">Voir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="tab-pane fade" id="envoye" role="tabpanel">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Destinataire</th>
                        <th>Sujet</th>
                        <th>Date</th>
                        <th>Lire</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($messages_envoyes as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['prenom'].' '.$m['nom'].' ('.$m['role'].')') ?></td>
                        <td><?= htmlspecialchars($m['sujet']) ?></td>
                        <td><?= $m['date_envoi'] ?></td>
                        <td>
                            <a href="lire_message.php?id=<?= $m['id_message'] ?>" class="btn btn-sm btn-info">Voir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>
