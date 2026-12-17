<?php $pageTitle = "Inbox"; require "views/layout/header.php"; require "views/layout/user_sidebar.php"; ?>
<div class="content">
<div class="page-heading"><div><p class="eyebrow">REQUESTS</p><h1>Inbox</h1>
    <p class="muted">Requests sent to you.</p></div></div>
<div class="panel"><table><thead><tr>
    <th>From</th><th>Skill</th><th>Status</th><th>Date</th><th>Action</th>
</tr></thead><tbody>
<?php if (!count($requests)): ?><tr><td colspan="5">No requests.</td></tr><?php endif; ?>
<?php foreach ($requests as $r):
    list($lbl, $cls) = status_label($r["status"]); $rid = (int)$r["id"]; ?>
<tr>
    <td><?= htmlspecialchars($r["sender_first"] . " " . $r["sender_last"]) ?></td>
    <td><?= htmlspecialchars($r["skill_name"]) ?></td>
    <td><span class="status <?= $cls ?>"><?= $lbl ?></span></td>
    <td><?= htmlspecialchars($r["created_at"]) ?></td>
    <td>
        <a class="btn small secondary" href="index.php?page=user_request_detail&id=<?= $rid ?>">Open</a>
        <?php if ($r["status"] === "Pending"): ?>
            <a class="btn small" href="index.php?page=user_accept&id=<?= $rid ?>">Accept</a>
            <a class="btn small danger" href="index.php?page=user_reject&id=<?= $rid ?>"
               onclick="return confirm('Reject?')">Reject</a>
        <?php endif; ?>
        <?php if (in_array($r["status"], ["Accepted","Completed"])): ?>
            <a class="btn small" href="index.php?page=user_messages&id=<?= $rid ?>">Chat</a>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</tbody></table></div></div>
<?php require "views/layout/footer.php"; ?>