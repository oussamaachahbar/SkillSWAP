<?php
$pageTitle = "Users";
require "view/layout/header.php";
require "view/layout/sidebar.php";
?>

<div class="content">

    <?php require "view/layout/flash.php"; ?>

    <div class="page-heading">

        <div>
            <p class="eyebrow">MANAGEMENT</p>
            <h1>Users</h1>
            <p class="muted">View and manage accounts.</p>
        </div>

        <a class="btn" href="index.php?page=user_add">+ Add user</a>

    </div>

    <div class="panel">

        <form class="search-form" method="get">

            <input type="hidden" name="page" value="users">

            <input name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by name or email">

            <select name="filter">
                <option value="all">All</option>
                <option value="active">Active</option>
                <option value="blocked">Blocked</option>
            </select>

            <button class="btn">Filter</button>

        </form>

        <table>

            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Registered</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php
                if (count($users) == 0) {
                    echo "<tr>";
                    echo "<td colspan='5'>No users found.</td>";
                    echo "</tr>";
                }
                ?>

                <?php
                foreach ($users as $u) {

                    $userId       = $u["id"];
                    $firstName    = $u["first_name"];
                    $lastName     = $u["last_name"];
                    $email        = $u["email"];
                    $createdAt    = $u["created_at"];
                    $avatarPath   = $u["avatar_path"];
                    $isBlocked    = $u["is_blocked"];

                    $fullName     = $firstName . " " . $lastName;
                    $firstLetter  = strtoupper(substr($firstName, 0, 1));

                    echo "<tr>";

                    echo "<td>";
                    echo "<div class='user-cell'>";

                    if (!empty($avatarPath)) {
                        echo "<img src='" . htmlspecialchars($avatarPath) . "' class='avatar-mini'>";
                    } else {
                        echo "<div class='avatar-mini avatar-empty'>";
                        echo htmlspecialchars($firstLetter);
                        echo "</div>";
                    }

                    echo "<span>" . htmlspecialchars($fullName) . "</span>";

                    echo "</div>";
                    echo "</td>";

                    echo "<td>" . htmlspecialchars($email) . "</td>";
                    echo "<td>" . htmlspecialchars($createdAt) . "</td>";

                    echo "<td>";
                    if ($isBlocked == 1) {
                        echo "<span class='status blocked'>Blocked</span>";
                    } else {
                        echo "<span class='status active'>Active</span>";
                    }
                    echo "</td>";

                    echo "<td>";

                ?>

                    <button type="button" class="btn small secondary" onclick="showUser(<?php echo $userId; ?>)">Details</button>

                    <a class="btn small" href="index.php?page=user_edit&id=<?php echo $userId; ?>">Edit</a>

                    <form method="post" class="inline-form" onsubmit="return confirm('Delete this user?');">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $userId; ?>">
                        <button class="btn small danger">Delete</button>
                    </form>

                    <form method="post" class="inline-form" onsubmit="return confirm('Confirm?');">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="block">
                        <input type="hidden" name="id" value="<?php echo $userId; ?>">

                        <?php
                        if ($isBlocked == 1) {
                            echo "<input type='hidden' name='blocked' value='0'>";
                            echo "<button class='btn small secondary'>Unblock</button>";
                        } else {
                            echo "<input type='hidden' name='blocked' value='1'>";
                            echo "<button class='btn small danger'>Block</button>";
                        }
                        ?>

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

            $baseUrl = "index.php?page=users";
            $baseUrl = $baseUrl . "&search=" . urlencode($search);
            $baseUrl = $baseUrl . "&filter=" . urlencode($filter);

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

<div id="userModal" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal('userModal')">&times;</span>
        <div id="userModalBody">Loading...</div>
    </div>
</div>

<script>
    function showUser(id) {

        var modal = document.getElementById("userModal");
        var body = document.getElementById("userModalBody");

        modal.style.display = "block";
        body.innerHTML = "Loading...";

        fetch("index.php?page=user_json&id=" + id)
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {

                if (data.error) {
                    body.innerHTML = "Not found.";
                    return;
                }

                var u = data.user;
                var p = data.profile;
                var html = "";

                if (p.avatar) {
                    html = html + "<div style='text-align:center;margin-bottom:14px'>";
                    html = html + "<img src='" + p.avatar + "' class='avatar-large'>";
                    html = html + "</div>";
                }

                var fullName = u.first_name + " " + u.last_name;
                html = html + "<h2 style='text-align:center'>" + fullName + "</h2>";

                html = html + "<p><strong>Email:</strong> " + u.email + "</p>";
                html = html + "<p><strong>Registered:</strong> " + u.created_at + "</p>";

                if (u.is_blocked == 1) {
                    html = html + "<p><strong>Status:</strong> <span class='status blocked'>Blocked</span></p>";
                } else {
                    html = html + "<p><strong>Status:</strong> <span class='status active'>Active</span></p>";
                }

                if (p.location) {
                    html = html + "<p><strong>Location:</strong> " + p.location + "</p>";
                }

                if (p.phone) {
                    html = html + "<p><strong>Phone:</strong> " + p.phone + "</p>";
                }

                if (p.bio) {
                    html = html + "<p><strong>Bio:</strong> " + p.bio + "</p>";
                }

                html = html + "<hr style='border:0;border-top:1px solid #eeeeee;margin:16px 0'>";

                html = html + "<p><strong>Skills:</strong> " + data.skills_count + "</p>";
                html = html + "<p><strong>Exchanges:</strong> " + data.exchanges_count + "</p>";

                if (data.avg > 0) {
                    html = html + "<p><strong>Average rating:</strong> " + data.avg + "/5 (" + data.ratings_count + " reviews)</p>";
                } else {
                    html = html + "<p><strong>Average rating:</strong> None</p>";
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