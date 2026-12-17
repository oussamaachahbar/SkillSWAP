<?php $pageTitle = "Chat with " . $otherName;
require "views/layout/header.php";
require "views/layout/user_sidebar.php";
$meInitial = strtoupper(substr($otherName, 0, 1));
$lastTs = date("Y-m-d H:i:s", time() - 3600 * 24 * 365 * 20);
?>
<div class="content wa-content">
<div class="wa-wrap">
    <aside class="wa-side">
        <div class="wa-side-head">
            <h3>Chats</h3>
        </div>
        <div class="wa-list">
        <?php foreach ($conversations as $c):
            $letter = strtoupper(substr($c["other_first"], 0, 1));
            $preview = $c["last_message"] ?? "No messages yet";
            $isActive = ($c["exchange_id"] == $id);
            $unread = (int)$c["unread"];
        ?>
            <a class="wa-item <?= $isActive ? "active" : "" ?>"
               href="index.php?page=user_messages&id=<?= $c["exchange_id"] ?>">
                <div class="wa-avatar"><?= htmlspecialchars($letter) ?></div>
                <div class="wa-info">
                    <div class="wa-name"><?= htmlspecialchars($c["other_first"] . " " . $c["other_last"]) ?></div>
                    <div class="wa-preview"><?= htmlspecialchars(mb_substr($preview, 0, 40)) ?></div>
                </div>
                <div class="wa-meta">
                    <div class="wa-time"><?= $c["last_message_at"] ? time_ago($c["last_message_at"]) : "" ?></div>
                    <?php if ($unread > 0 && !$isActive): ?><div class="wa-badge"><?= $unread ?></div><?php endif; ?>
                </div>
            </a>
        <?php endforeach; ?>
        </div>
    </aside>

    <section class="wa-chat">
        <header class="wa-chat-head">
            <div class="wa-avatar"><?= htmlspecialchars($meInitial) ?></div>
            <div>
                <div class="wa-name"><?= htmlspecialchars($otherName) ?></div>
                <div class="wa-status">Skill exchange chat</div>
            </div>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                <?php if ($exchange["status"] === "Accepted"): ?>
                    <a class="btn small danger" href="index.php?page=user_complete&id=<?= (int)$id ?>" onclick="return confirm('Do you want to finish this exchange?')">Finish exchange</a>
                <?php elseif ($exchange["status"] === "Completed"): ?>
                    <span class="status success">Exchange completed</span>
                <?php endif; ?>
                <a class="wa-back" href="index.php?page=user_conversations">← All chats</a>
            </div>
        </header>

        <div class="wa-messages" id="waMessages">
        <?php $prevDay = ""; foreach ($messages as $m):
            $day = $m["day"];
            if ($day !== $prevDay):
                $prevDay = $day;
        ?>
            <div class="wa-day"><?= date("l, M j", strtotime($day)) ?></div>
        <?php endif; ?>
            <div class="wa-msg <?= $m["mine"] ? "out" : "in" ?>">
                <div class="wa-bubble"><?= htmlspecialchars($m["body"]) ?></div>
                <div class="wa-time">
                    <?= htmlspecialchars($m["time"]) ?>
                    <?php if ($m["mine"]): ?>
                        <span class="wa-tick <?= $m["is_read"] ? "read" : "" ?>">
                            <?= $m["is_read"] ? "✓✓" : "✓" ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        </div>

        <?php if (in_array($exchange["status"], ["Accepted","Completed"])): ?>
        <form class="wa-input" id="waForm" onsubmit="return sendMessage(event)">
            <input type="text" id="waInput" placeholder="Type a message…" autocomplete="off" required>
            <button type="submit">Send</button>
        </form>
        <?php else: ?>
            <div class="wa-closed">This exchange is closed.</div>
        <?php endif; ?>
    </section>
</div>
</div>

<script>
const exchangeId  = <?= (int)$id ?>;
const csrfToken   = <?= json_encode(csrf_token()) ?>;
let   lastTs      = <?= json_encode($lastTs) ?>;
const box         = document.getElementById("waMessages");

box.scrollTop = box.scrollHeight;

function escapeHtml(s) {
    return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

function appendMessage(m) {
    const wrap = document.createElement("div");
    wrap.className = "wa-msg " + (m.mine ? "out" : "in");
    wrap.innerHTML = '<div class="wa-bubble">' + escapeHtml(m.body) + '</div>' +
        '<div class="wa-time">' + escapeHtml(m.time) +
        (m.mine ? ' <span class="wa-tick">✓</span>' : '') +
        '</div>';
    box.appendChild(wrap);
    box.scrollTop = box.scrollHeight;
}

function sendMessage(e) {
    e.preventDefault();
    const input = document.getElementById("waInput");
    const body  = input.value.trim();
    if (!body) return false;
    input.value = "";
    fetch("index.php?page=user_messages_send&id=" + exchangeId, {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "body=" + encodeURIComponent(body) + "&csrf=" + encodeURIComponent(csrfToken)
    }).then(r => r.json()).then(d => {
        if (d.ok) {
            appendMessage({body: body, mine: true, time: new Date().toTimeString().slice(0,5)});
            lastTs = d.created_at;
        } else {
            alert("Could not send: " + (d.error || "unknown"));
        }
    }).catch(() => alert("Network error"));
    return false;
}

function poll() {
    fetch("index.php?page=user_messages_poll&id=" + exchangeId + "&last=" + encodeURIComponent(lastTs))
        .then(r => r.json())
        .then(d => {
            if (d.messages && d.messages.length) {
                d.messages.forEach(m => {
                    appendMessage(m);
                    lastTs = m.created_at;
                });
            }
        }).catch(() => {});
}
setInterval(poll, 3000);

document.getElementById("waInput").focus();
</script>

<?php require "views/layout/footer.php"; ?>