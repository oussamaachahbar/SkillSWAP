<?php $pageTitle = "Historique"; require "view/layout/header.php"; require "view/layout/sidebar.php"; ?>
<div class="content">
<?php require "view/layout/flash.php"; ?>
<div class="page-heading">
    <div><p class="eyebrow">ACTIVITÉ</p><h1>Historique des échanges</h1><p class="muted">Historique global des échanges SkillSwap.</p></div>
</div>
<div class="panel">
<form class="search-form" method="get">
    <input type="hidden" name="page" value="history">
    <select name="status">
        <option value="all" <?= $status === "all" ? "selected" : "" ?>>Tous</option>
        <option value="Pending" <?= $status === "Pending" ? "selected" : "" ?>>En attente</option>
        <option value="Accepted" <?= $status === "Accepted" ? "selected" : "" ?>>Accepté</option>
        <option value="Rejected" <?= $status === "Rejected" ? "selected" : "" ?>>Refusé</option>
        <option value="Completed" <?= $status === "Completed" ? "selected" : "" ?>>Terminé</option>
        <option value="Cancelled" <?= $status === "Cancelled" ? "selected" : "" ?>>Annulé</option>
    </select>
    <button class="btn">Filtrer</button>
</form>
<table><thead><tr><th>#</th><th>Expéditeur</th><th>Destinataire</th><th>Demandée</th><th>Offerte</th><th>Statut</th><th>Date</th><th>Action</th></tr></thead><tbody>
<?php foreach ($history as $h): [$lab, $cls] = status_label($h["status"]); ?>
<tr>
    <td><?= (int)$h["id"] ?></td>
    <td><?= e($h["sender"]) ?></td>
    <td><?= e($h["receiver"]) ?></td>
    <td><?= e($h["skill"]) ?></td>
    <td><?= e($h["offered_skill"] ?? "—") ?></td>
    <td><span class="status <?= $cls ?>"><?= $lab ?></span></td>
    <td><?= e($h["created_at"]) ?></td>
    <td><a class="btn small" href="index.php?page=exchange_detail&id=<?= (int)$h["id"] ?>">Détail</a></td>
</tr>
<?php endforeach; ?>
<?php if (count($history) === 0): ?><tr><td colspan="8">Aucun historique.</td></tr><?php endif; ?>
</tbody></table>
<?= pagination_links($page, $pages, "index.php?page=history&status=".urlencode($status)) ?>
</div>
</div>
<?php require "view/layout/footer.php"; ?>