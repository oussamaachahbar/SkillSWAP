<?php
$pageTitle = "Skills";
require "view/layout/header.php";
require "view/layout/sidebar.php";
?>

<div class="content">

    <?php require "view/layout/flash.php"; ?>

    <div class="page-heading">
        <div>
            <p class="eyebrow">CATALOG</p>
            <h1>Skills</h1>
            <p class="muted"><?php echo $total; ?> skill(s) found.</p>
        </div>
    </div>

    <div class="panel">

        <form class="search-form" method="get">
            <input type="hidden" name="page" value="skills">

            <input name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by skill or owner">

            <select name="category">
                <option value="0">All categories</option>
                <?php
                foreach ($categories as $c) {
                    echo "<option value='" . $c["id"] . "'>";
                    echo htmlspecialchars($c["name"]);
                    echo "</option>";
                }
                ?>
            </select>

            <select name="level">
                <option value="">All levels</option>
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
                <option value="Expert">Expert</option>
            </select>

            <select name="active">
                <option value="all">All status</option>
                <option value="active">Active only</option>
                <option value="inactive">Inactive only</option>
            </select>

            <button class="btn">Filter</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Skill</th>
                    <th>Owner</th>
                    <th>Category</th>
                    <th>Level</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

                <?php
                if (count($skills) == 0) {
                    echo "<tr>";
                    echo "<td colspan='8'>No skills found.</td>";
                    echo "</tr>";
                }
                ?>

                <?php
                foreach ($skills as $s) {

                    echo "<tr>";

                    echo "<td>" . $s["id"] . "</td>";

                    echo "<td><strong>" . htmlspecialchars($s["name"]) . "</strong></td>";

                    $ownerName = $s["owner_first"] . " " . $s["owner_last"];
                    echo "<td>" . htmlspecialchars($ownerName) . "</td>";

                    $categoryName = $s["category_name"] ?? "-";
                    echo "<td>" . htmlspecialchars($categoryName) . "</td>";

                    $badgeClass = level_badge($s["level"]);
                    echo "<td><span class='level-badge " . $badgeClass . "'>" . htmlspecialchars($s["level"]) . "</span></td>";

                    echo "<td>";
                    if ($s["is_active"] == 1) {
                        echo "<span class='status active'>Active</span>";
                    } else {
                        echo "<span class='status blocked'>Inactive</span>";
                    }
                    echo "</td>";

                    echo "<td>" . htmlspecialchars($s["created_at"]) . "</td>";

                    echo "<td>";

                ?>

                    <button type="button" class="btn small secondary" onclick="showSkill(<?php echo $s['id']; ?>)">Details</button>

                    <form method="post" class="inline-form" onsubmit="return confirm('Confirm?');">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="toggle">
                        <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
                        <?php
                        if ($s["is_active"] == 1) {
                            echo "<input type='hidden' name='active' value='0'>";
                            echo "<button class='btn small secondary'>Deactivate</button>";
                        } else {
                            echo "<input type='hidden' name='active' value='1'>";
                            echo "<button class='btn small'>Activate</button>";
                        }
                        ?>
                    </form>

                    <form method="post" class="inline-form" onsubmit="return confirm('Delete this skill?');">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
                        <button class="btn small danger">Delete</button>
                    </form>

                <?php

                    echo "</td>";

                    echo "</tr>";
                }
                ?>

            </tbody>
        </table>

        <?php
        if ($pages > 1) {

            $baseUrl = "index.php?page=skills";
            $baseUrl = $baseUrl . "&search=" . urlencode($search);
            $baseUrl = $baseUrl . "&category=" . $category;
            $baseUrl = $baseUrl . "&level=" . urlencode($level);
            $baseUrl = $baseUrl . "&active=" . urlencode($active);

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

<div id="skillModal" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal('skillModal')">&times;</span>
        <div id="skillModalBody">Loading...</div>
    </div>
</div>

<script>
    function showSkill(id) {

        var modal = document.getElementById("skillModal");
        var body = document.getElementById("skillModalBody");

        modal.style.display = "block";
        body.innerHTML = "Loading...";

        fetch("index.php?page=skill_json&id=" + id)
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {

                if (data.error) {
                    body.innerHTML = "Not found.";
                    return;
                }

                var s = data.skill;
                var html = "";

                html = html + "<h2>" + s.name + "</h2>";
                html = html + "<p><strong>Owner:</strong> " + s.owner + "</p>";
                html = html + "<p><strong>Email:</strong> " + s.owner_email + "</p>";

                var cat = s.category_name || "-";
                html = html + "<p><strong>Category:</strong> " + cat + "</p>";

                html = html + "<p><strong>Level:</strong> " + s.level + "</p>";

                if (s.is_active == 1) {
                    html = html + "<p><strong>Status:</strong> <span class='status active'>Active</span></p>";
                } else {
                    html = html + "<p><strong>Status:</strong> <span class='status blocked'>Inactive</span></p>";
                }

                html = html + "<p><strong>Created:</strong> " + s.created_at + "</p>";
                html = html + "<hr style='border:0;border-top:1px solid #eeeeee;margin:16px 0'>";

                if (s.description) {
                    html = html + "<p><strong>Description:</strong><br>" + s.description + "</p>";
                } else {
                    html = html + "<p><strong>Description:</strong><br><em>No description.</em></p>";
                }

                body.innerHTML = html;
            })
            .catch(function() {
                body.innerHTML = "Loading error.";
            });
    }

    function closeModal(id) {
        document.getElementById(id).style.display = "none";
    }
</script>

<?php require "view/layout/footer.php"; ?>