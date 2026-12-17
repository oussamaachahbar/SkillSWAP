<?php $pageTitle = "Exchange History";
require "views/layout/header.php";
require "views/layout/sidebar.php"; ?>
<div class="content">
    <?php require "views/layout/flash.php"; ?>
    <div class="page-heading">

        <div class="heading-actions">
            <a class="btn secondary" href="index.php?page=export_exchanges&format=csv">Export CSV</a>
            <a class="btn secondary" href="index.php?page=export_exchanges&format=pdf">Export PDF</a>
        </div>
    </div>
    <div class="panel">
        <form class="search-form" method="get">
            <input type="hidden" name="page" value="exchanges">
            <select name="status">
                <?php foreach (["Pending", "Accepted", "Rejected", "Completed", "all"] as $st): ?>
                    <option value="<?= $st ?>" <?= $status === $st ? "selected" : "" ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn">Filter</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Sender</th>
                    <th>Receiver</th>
                    <th>Requested</th>
                    <th>Offered</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!count($exchanges)): ?><tr>
                        <td colspan="8">No requests.</td>
                    </tr><?php endif; ?>
                <?php foreach ($exchanges as $ex):
                    $eid = (int)$ex["id"];
                    $sender = $ex["sender"];
                    $receiver = $ex["receiver"];
                    $skill = $ex["skill"];
                    $offered = $ex["offered_skill"] ?? "-";
                    $created = $ex["created_at"];
                    list($lbl, $cls) = status_label($ex["status"]);
                ?>
                    <tr>
                        <td><?= $eid ?></td>
                        <td><?= htmlspecialchars($sender) ?></td>
                        <td><?= htmlspecialchars($receiver) ?></td>
                        <td><?= htmlspecialchars($skill) ?></td>
                        <td><?= htmlspecialchars($offered) ?></td>
                        <td><span class="status <?= $cls ?>"><?= $lbl ?></span></td>
                        <td><?= htmlspecialchars($created) ?></td>
                        <td><button type="button" class="btn small secondary" onclick="showExchange(<?= $eid ?>)">Details</button></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php if ($pages > 1):
            $baseUrl = "index.php?page=exchanges&status=" . urlencode($status); ?>
            <div class="pagination"><?php for ($i = 1; $i <= $pages; $i++): ?>
                    <?php if ($i == $page): ?><span class="current"><?= $i ?></span>
                    <?php else: ?><a href="<?= $baseUrl ?>&p=<?= $i ?>"><?= $i ?></a><?php endif; ?>
                <?php endfor; ?></div>
        <?php endif; ?>
    </div>
</div>
<div id="exchangeModal" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal('exchangeModal')">&times;</span>
        <div id="exchangeModalBody">Loading...</div>
    </div>
</div>
<script>
    function showExchange(id) {
        const m = document.getElementById("exchangeModal"),
            b = document.getElementById("exchangeModalBody");
        m.style.display = "block";
        b.innerHTML = "Loading...";
        fetch("index.php?page=exchange_json&id=" + id).then(r => r.json()).then(d => {
            if (d.error) {
                b.innerHTML = "Not found.";
                return;
            }
            const x = d.exchange;
            let h = "";
            h += "<h2>Exchange #" + x.id + "</h2>";
            h += "<p><strong>Status:</strong> <span class='status " + x.status_class + "'>" + x.status_label + "</span></p>";
            h += "<hr style='border:0;border-top:1px solid #eee;margin:16px 0'>";
            h += "<p><strong>Sender:</strong> " + x.sender + " " + x.sender_nom + " (" + x.sender_email + ")</p>";
            h += "<p><strong>Receiver:</strong> " + x.receiver + " " + x.receiver_nom + " (" + x.receiver_email + ")</p>";
            h += "<p><strong>Requested skill:</strong> " + x.skill + "</p>";
            h += "<p><strong>Offered skill:</strong> " + (x.offered_skill || "-") + "</p>";
            h += "<p><strong>Message:</strong><br>" + (x.message || "<em>None</em>") + "</p>";
            h += "<p><strong>Created:</strong> " + x.created_at + "</p>";
            h += "<p><strong>Accepted:</strong> " + (x.accepted_at || "-") + "</p>";
            h += "<p><strong>Completed:</strong> " + (x.completed_at || "-") + "</p>";
            b.innerHTML = h;
        }).catch(() => b.innerHTML = "Loading error.");
    }

    function closeModal(id) {
        document.getElementById(id).style.display = "none";
    }
</script>
<?php require "views/layout/footer.php"; ?>