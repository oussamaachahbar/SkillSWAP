<?php $pageTitle = "Exchange requests"; require "views/layout/header.php"; require "views/layout/user_sidebar.php"; ?>
<div class="content">
<div class="panel"><table><thead><tr><th>Direction</th><th>Person</th><th>Skill requested</th><th>Sender skill selected</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead><tbody>
<?php if (!$requests): ?><tr><td colspan="7">No exchange requests yet. Browse skills to send your first request.</td></tr><?php endif; ?>
<?php foreach ($requests as $r): $incoming = (int)$r["receiver_id"] === (int)$_SESSION["user_id"]; list($lbl, $cls) = status_label($r["status"]); $rid=(int)$r["id"]; ?>
<tr>
<td><?= $incoming ? '<span class="status info">Received</span>' : '<span class="status">Sent</span>' ?></td>
<td><?= htmlspecialchars($incoming ? $r["sender_first"]." ".$r["sender_last"] : $r["receiver_first"]." ".$r["receiver_last"]) ?></td>
<td><?= htmlspecialchars($r["requested_skill_name"]) ?></td>
<td><?= htmlspecialchars($r["offered_skill_name"] ?: "—") ?></td>
<td><span class="status <?= htmlspecialchars($cls) ?>"><?= htmlspecialchars($lbl) ?></span></td>
<td><?= htmlspecialchars($r["created_at"]) ?></td><td class="btn-row">
<a class="btn small secondary" href="index.php?page=user_request_detail&id=<?= $rid ?>">Details</a>
<?php if ($incoming && $r["status"] === "Pending"): ?>
<a class="btn small" href="index.php?page=user_accept&id=<?= $rid ?>">Accept</a>
<a class="btn small danger" href="index.php?page=user_reject&id=<?= $rid ?>" onclick="return confirm('Reject this request?')">Decline</a>
<?php elseif (in_array($r["status"], ["Accepted","Completed"], true)): ?>
<a class="btn small" href="index.php?page=user_messages&id=<?= $rid ?>">Open chat</a>
<?php endif; ?>
</td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php require "views/layout/footer.php"; ?>
