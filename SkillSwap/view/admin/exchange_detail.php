<?php $pageTitle = "Détail échange"; require "views/layout/header.php"; require "views/layout/sidebar.php"; ?>
<div class="content">
<?php require "views/layout/flash.php"; ?>
<?php [$lab, $cls] = status_label($exchange["status"]); ?>
<div class="page-heading">
    <div><p class="eyebrow">ÉCHANGE #<?= (int)$exchange["id"] ?></p><h1>Détail de la demande</h1>
    <p class="muted">Créée le <?= e($exchange["created_at"]) ?></p></div>
    <a class="btn secondary" href="index.php?page=exchanges">Retour</a>
</div>
<div class="panel">
    <h3>Participants</h3>
    <p><strong>Expéditeur :</strong> <?= e($exchange["sender"]." ".$exchange["sender_nom"]) ?></p>
    <p><strong>Destinataire :</strong> <?= e($exchange["receiver"]." ".$exchange["receiver_nom"]) ?></p>
</div>
<div class="panel" style="margin-top:17px">
    <h3>Compétences</h3>
    <p><strong>Demandée :</strong> <?= e($exchange["skill"]) ?></p>
    <p class="muted"><?= e($exchange["skill_desc"] ?? "") ?></p>
    <p style="margin-top:14px"><strong>Offerte en retour :</strong> <?= $exchange["offered_skill"] ? e($exchange["offered_skill"]) : "<em>Aucune sélectionnée</em>" ?></p>
    <?php if (!empty($exchange["offered_desc"])): ?><p class="muted"><?= e($exchange["offered_desc"]) ?></p><?php endif; ?>
</div>
<div class="panel" style="margin-top:17px">
    <h3>Message</h3>
    <p class="muted"><?= $exchange["message"] ? nl2br(e($exchange["message"])) : "Aucun message." ?></p>
</div>
<div class="panel" style="margin-top:17px">
    <h3>Statut et dates</h3>
    <p><span class="status <?= $cls ?>"><?= $lab ?></span></p>
    <p><strong>Accepté le :</strong> <?= e($exchange["accepted_at"] ?? "—") ?></p>
    <p><strong>Terminé le :</strong> <?= e($exchange["completed_at"] ?? "—") ?></p>
</div>
</div>
<?php require "views/layout/footer.php"; ?>