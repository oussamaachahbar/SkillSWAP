<?php $pageTitle = "Comments";
require "views/layout/header.php";
require "views/layout/sidebar.php"; ?>
<div class="content">
    <?php require "views/layout/flash.php"; ?>
    <div class="page-heading">

        <div class="heading-actions">
            <a class="btn secondary" href="index.php?page=export_comments&format=csv">Export CSV</a>
            <a class="btn secondary" href="index.php?page=export_comments&format=pdf">Export PDF</a>
        </div>
    </div>
    <div class="panel">
        <form class="search-form" method="get">
            <input type="hidden" name="page" value="comments">
            <input name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Author, target or content">
            <select name="filter">
                <option value="all" <?= $filter === "all" ? "selected" : "" ?>>All</option>
                <option value="visible" <?= $filter === "visible" ? "selected" : "" ?>>Visible</option>
                <option value="hidden" <?= $filter === "hidden" ? "selected" : "" ?>>Hidden</option>
            </select>
            <button class="btn">Filter</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>Author</th>
                    <th>Target</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!count($comments)): ?><tr>
                        <td colspan="6">No comments.</td>
                    </tr><?php endif; ?>
                <?php foreach ($comments as $c):
                    $cid = (int)$c["id"];
                    $author = $c["auteur"] . " " . $c["auteur_nom"];
                    $cible = $c["cible"];
                    $rating = $c["rating"];
                    $txt = $c["comment"] ?? "";
                    $created = $c["created_at"];
                    $hidden = (int)$c["is_hidden"];
                ?>
                    <tr>
                        <td><?= htmlspecialchars($author) ?></td>
                        <td><?= htmlspecialchars($cible) ?></td>
                        <td><?= $rating ?>/5</td>
                        <td><?= htmlspecialchars($txt) ?></td>
                        <td><?= htmlspecialchars($created) ?></td>
                        <td>
                            <?php if (!$hidden): ?>
                                <form method="post" onsubmit="return confirm('Hide this comment?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="hide">
                                    <input type="hidden" name="id" value="<?= $cid ?>">
                                    <button class="btn small danger">Hide</button>
                                </form>
                            <?php else: ?>
                                <form method="post" onsubmit="return confirm('Restore this comment?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="restore">
                                    <input type="hidden" name="id" value="<?= $cid ?>">
                                    <button class="btn small secondary">Restore</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php if ($pages > 1):
            $baseUrl = "index.php?page=comments&search=" . urlencode($search) . "&filter=" . urlencode($filter); ?>
            <div class="pagination"><?php for ($i = 1; $i <= $pages; $i++): ?>
                    <?php if ($i == $page): ?><span class="current"><?= $i ?></span>
                    <?php else: ?><a href="<?= $baseUrl ?>&p=<?= $i ?>"><?= $i ?></a><?php endif; ?>
                <?php endfor; ?></div>
        <?php endif; ?>
    </div>
</div>
<?php require "views/layout/footer.php"; ?>