<?php $pageTitle = "Détail utilisateur"; require "views/layout/header.php"; require "views/layout/sidebar.php"; ?>
<div class="content">
<?php require "views/layout/flash.php"; ?>
<div class="page-heading">
    <div><p class="eyebrow">UTILISATEUR</p><h1><?= e($user["first_name"]." ".$user["last_name"]) ?></h1>
    <p class="muted"><?= e($user["email"]) ?> — inscrit le <?= e($user["created_at"]) ?></p></div>
    <a class="btn secondary" href="index.php?page=users">Retour</a>
</div>
<div class="panel">
    <h3>Statut</h3>
    <p style="display:flex;align-items:center;gap:12px">
        <?= $user["is_blocked"] ? '<span class="status blocked">Bloqué</span>' : '<span class="status active">Actif</span>' ?>
        <form method="post" class="inline-form" onsubmit="return confirm('Confirmer cette action ?');">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="block">
            <input type="hidden" name="blocked" value="<?= $user["is_blocked"] ? 0 : 1 ?>">
            <button class="btn small <?= $user["is_blocked"] ? "secondary" : "danger" ?>"><?= $user["is_blocked"] ? "Débloquer" : "Bloquer" ?></button>
        </form>
    </p>
</div>
<div class="panel" style="margin-top:17px">
    <h3>Note moyenne reçue</h3>
    <p class="muted"><?= $avg > 0 ? e($avg) . " / 5 (" . count($ratings) . " avis)" : "Aucune note." ?></p>
</div>
<div class="panel" style="margin-top:17px">
    <h3>Compétences (<?= count($skills) ?>)</h3>
    <table><thead><tr><th>Nom</th><th>Niveau</th><th>Description</th></tr></thead><tbody>
    <?php foreach ($skills as $s): ?>
        <tr><td><?= e($s["name"]) ?></td><td><?= e($s["level"]) ?></td><td><?= e($s["description"] ?? "") ?></td></tr>
    <?php endforeach; ?>
    <?php if (count($skills) === 0): ?><tr><td colspan="3">Aucune compétence.</td></tr><?php endif; ?>
    </tbody></table>
</div>
<div class="panel" style="margin-top:17px">
    <h3>Échanges (<?= count($exchanges) ?>)</h3>
    <table><thead><tr><th>#</th><th>Expéditeur</th><th>Destinataire</th><th>Compétence</th><th>Statut</th><th>Date</th></tr></thead><tbody>
    <?php foreach ($exchanges as $ex): [$lab, $cls] = status_label($ex["status"]); ?>
        <tr>
            <td><?= (int)$ex["id"] ?></td>
            <td><?= e($ex["sender"]) ?></td>
            <td><?= e($ex["receiver"]) ?></td>
            <td><?= e($ex["skill"]) ?></td>
            <td><span class="status <?= $cls ?>"><?= $lab ?></span></td>
            <td><?= e($ex["created_at"]) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (count($exchanges) === 0): ?><tr><td colspan="6">Aucun échange.</td></tr><?php endif; ?>
    </tbody></table>
</div>
<div class="panel" style="margin-top:17px">
    <h3>Commentaires reçus (<?= count($ratings) ?>)</h3>
    <table><thead><tr><th>Auteur</th><th>Note</th><th>Commentaire</th><th>Date</th></tr></thead><tbody>
    <?php foreach ($ratings as $r): ?>
        <tr><td><?= e($r["auteur"]) ?></td><td><?= (int)$r["rating"] ?>/5</td><td><?= e($r["comment"] ?? "") ?></td><td><?= e($r["created_at"]) ?></td></tr>
    <?php endforeach; ?>
    <?php if (count($ratings) === 0): ?><tr><td colspan="4">Aucun commentaire.</td></tr><?php endif; ?>
    </tbody></table>
</div>
</div>
<?php require "views/layout/footer.php"; ?>