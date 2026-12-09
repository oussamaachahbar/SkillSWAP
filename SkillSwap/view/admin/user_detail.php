<?php
$pageTitle = "Détail utilisateur";
require "view/layout/header.php";
require "view/layout/sidebar.php";
?>

<div class="content">

    <?php require "view/layout/flash.php"; ?>

    <div class="page-heading">

        <div>
            <p class="eyebrow">UTILISATEUR</p>

            <?php
            $fullName = $user["first_name"] . " " . $user["last_name"];
            echo "<h1>" . e($fullName) . "</h1>";
            ?>

            <?php
            $email = $user["email"];
            $createdAt = $user["created_at"];
            echo "<p class='muted'>" . e($email) . " — inscrit le " . e($createdAt) . "</p>";
            ?>

        </div>

        <a class="btn secondary" href="index.php?page=users">Retour</a>

    </div>

    <div class="panel">

        <h3>Statut</h3>

        <p style="display:flex;align-items:center;gap:12px">

            <?php
            if ($user["is_blocked"] == 1) {
                echo "<span class='status blocked'>Bloqué</span>";
            } else {
                echo "<span class='status active'>Actif</span>";
            }
            ?>

        <form method="post" class="inline-form" onsubmit="return confirm('Confirmer cette action ?');">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="block">

            <?php
            if ($user["is_blocked"] == 1) {
                echo "<input type='hidden' name='blocked' value='0'>";
                echo "<button class='btn small secondary'>Débloquer</button>";
            } else {
                echo "<input type='hidden' name='blocked' value='1'>";
                echo "<button class='btn small danger'>Bloquer</button>";
            }
            ?>

        </form>

        </p>

    </div>

    <div class="panel" style="margin-top:17px">

        <h3>Note moyenne reçue</h3>

        <?php
        if ($avg > 0) {
            $ratingCount = count($ratings);
            echo "<p class='muted'>" . e($avg) . " / 5 (" . $ratingCount . " avis)</p>";
        } else {
            echo "<p class='muted'>Aucune note.</p>";
        }
        ?>

    </div>

    <div class="panel" style="margin-top:17px">

        <h3>Compétences (<?php echo count($skills); ?>)</h3>

        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Niveau</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>

                <?php
                if (count($skills) == 0) {
                    echo "<tr><td colspan='3'>Aucune compétence.</td></tr>";
                }
                ?>

                <?php
                foreach ($skills as $s) {
                    echo "<tr>";

                    echo "<td>" . e($s["name"]) . "</td>";
                    echo "<td>" . e($s["level"]) . "</td>";

                    $description = $s["description"] ?? "";
                    echo "<td>" . e($description) . "</td>";

                    echo "</tr>";
                }
                ?>

            </tbody>
        </table>

    </div>

    <div class="panel" style="margin-top:17px">

        <h3>Échanges (<?php echo count($exchanges); ?>)</h3>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Expéditeur</th>
                    <th>Destinataire</th>
                    <th>Compétence</th>
                    <th>Statut</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>

                <?php
                if (count($exchanges) == 0) {
                    echo "<tr><td colspan='6'>Aucun échange.</td></tr>";
                }
                ?>

                <?php
                foreach ($exchanges as $ex) {

                    $status = $ex["status"];
                    $label = status_label($status);

                    $statusLabel = $label[0];
                    $statusClass = $label[1];

                    echo "<tr>";

                    echo "<td>" . (int)$ex["id"] . "</td>";
                    echo "<td>" . e($ex["sender"]) . "</td>";
                    echo "<td>" . e($ex["receiver"]) . "</td>";
                    echo "<td>" . e($ex["skill"]) . "</td>";
                    echo "<td><span class='status " . $statusClass . "'>" . $statusLabel . "</span></td>";
                    echo "<td>" . e($ex["created_at"]) . "</td>";

                    echo "</tr>";
                }
                ?>

            </tbody>
        </table>

    </div>

    <div class="panel" style="margin-top:17px">

        <h3>Commentaires reçus (<?php echo count($ratings); ?>)</h3>

        <table>
            <thead>
                <tr>
                    <th>Auteur</th>
                    <th>Note</th>
                    <th>Commentaire</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>

                <?php
                if (count($ratings) == 0) {
                    echo "<tr><td colspan='4'>Aucun commentaire.</td></tr>";
                }
                ?>

                <?php
                foreach ($ratings as $r) {

                    $comment = $r["comment"] ?? "";

                    echo "<tr>";

                    echo "<td>" . e($r["auteur"]) . "</td>";
                    echo "<td>" . (int)$r["rating"] . "/5</td>";
                    echo "<td>" . e($comment) . "</td>";
                    echo "<td>" . e($r["created_at"]) . "</td>";

                    echo "</tr>";
                }
                ?>

            </tbody>
        </table>

    </div>

</div>

<?php require "view/layout/footer.php"; ?>