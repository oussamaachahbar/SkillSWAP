<?php
$pageTitle = "Comments";
require "view/layout/header.php";
require "view/layout/sidebar.php";
?>

<div class="content">

    <?php require "view/layout/flash.php"; ?>

    <div class="page-heading">
        <div>
            <p class="eyebrow">MODERATION</p>
            <h1>Comments</h1>
            <p class="muted">Review, hide or restore reviews.</p>
        </div>
    </div>

    <div class="panel">

        <form class="search-form" method="get">
            <input type="hidden" name="page" value="comments">

            <input name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Author, target or content">

            <select name="filter">
                <option value="all">All</option>
                <option value="visible">Visible</option>
                <option value="hidden">Hidden</option>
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

                <?php
                if (count($comments) == 0) {
                    echo "<tr>";
                    echo "<td colspan='6'>No comments.</td>";
                    echo "</tr>";
                }
                ?>

                <?php
                foreach ($comments as $c) {

                    echo "<tr>";

                    $authorName = $c["auteur"] . " " . $c["auteur_nom"];
                    echo "<td>" . htmlspecialchars($authorName) . "</td>";

                    echo "<td>" . htmlspecialchars($c["cible"]) . "</td>";

                    echo "<td>" . $c["rating"] . "/5</td>";

                    $comment = $c["comment"] ?? "";
                    echo "<td>" . htmlspecialchars($comment) . "</td>";

                    echo "<td>" . htmlspecialchars($c["created_at"]) . "</td>";

                    echo "<td>";

                    if ($c["is_hidden"] == 0) {
                ?>
                        <form method="post" onsubmit="return confirm('Hide this comment?');">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="hide">
                            <input type="hidden" name="id" value="<?php echo $c["id"]; ?>">
                            <button class="btn small danger">Hide</button>
                        </form>
                    <?php
                    } else {
                    ?>
                        <form method="post" onsubmit="return confirm('Restore this comment?');">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="restore">
                            <input type="hidden" name="id" value="<?php echo $c["id"]; ?>">
                            <button class="btn small secondary">Restore</button>
                        </form>
                <?php
                    }

                    echo "</td>";

                    echo "</tr>";
                }
                ?>

            </tbody>
        </table>

        <?php
        if ($pages > 1) {

            $baseUrl = "index.php?page=comments&search=" . urlencode($search) . "&filter=" . urlencode($filter);

            echo "<div class='pagination'>";

            for ($i = 1; $i <= $pages; $i++) {
                if ($i == $page) {
                    echo "<span class='current'>" . $i . "</span>";
                } else {
                    echo "<a href='" . $baseUrl . "&p=" . $i . "'>" . $i . "</a>";
                }
            }

            echo "</div>";
        }
        ?>

    </div>
</div>

<?php require "view/layout/footer.php"; ?>