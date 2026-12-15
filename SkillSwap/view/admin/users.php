<?php
$pageTitle = "Users";
require "views/layout/header.php";
require "views/layout/sidebar.php";
?>

<div class="content">
    <?php require "views/layout/flash.php"; ?>

    <div class="page-heading">
        <h2>Users</h2>

        <div class="heading-actions">
            <a class="btn secondary" href="index.php?page=export_users&format=csv">Export CSV</a>
            <a class="btn secondary" href="index.php?page=export_users&format=pdf">Export PDF</a>
        </div>
    </div>

    <div class="panel" id="addUserPanel" style="display:none; margin-bottom:20px;">
        <div class="page-heading">
            <h3>Add New User</h3>
            <button type="button" class="btn secondary" onclick="toggleAddUser()">Cancel</button>
        </div>


    </div>

    <div class="panel">
        <form method="GET" action="index.php" class="search-form">
            <input type="hidden" name="page" value="users">

            <input
                type="text"
                name="search"
                placeholder="Search users..."
                value="<?= e($_GET['search'] ?? '') ?>">

            <select name="status">
                <option value="">All statuses</option>
                <option value="active" <?= ($_GET['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="blocked" <?= ($_GET['status'] ?? '') === 'blocked' ? 'selected' : '' ?>>Blocked</option>
            </select>

            <button type="submit" class="btn">Search</button>
        </form>

        <div class="table-container">
            <table class="table">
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
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="avatar-mini">
                                            <?= strtoupper(substr($user['first_name'] ?? 'U', 0, 1)) ?>
                                        </div>
                                        <span><?= e(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?></span>
                                    </div>
                                </td>

                                <td><?= e($user['email']) ?></td>

                                <td>
                                    <?= !empty($user['created_at']) ? e(date('d/m/Y', strtotime($user['created_at']))) : '-' ?>
                                </td>

                                <td>
                                    <?php if ((int) $user['is_blocked'] === 1): ?>
                                        <span class="status blocked">Blocked</span>
                                    <?php else: ?>
                                        <span class="status active">Active</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="heading-actions">
                                        <button type="button" class="btn secondary" onclick="showUser(<?= (int) $user['id'] ?>)">Details</button>

                                        <form method="POST" action="index.php?page=user_toggle_block">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                                            <button type="submit" class="btn secondary">
                                                <?= (int) $user['is_blocked'] === 1 ? 'Unblock' : 'Block' ?>
                                            </button>
                                        </form>

                                        <form method="POST" action="index.php?page=user_delete" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                                            <button type="submit" class="btn danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center;">No users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($totalPages) && $totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a
                        class="<?= ($currentPage ?? 1) == $i ? 'active' : '' ?>"
                        href="index.php?page=users&p=<?= $i ?>&search=<?= urlencode($_GET['search'] ?? '') ?>&status=<?= urlencode($_GET['status'] ?? '') ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div id="userModal" class="modal">
    <div class="modal-content">
        <button type="button" class="modal-close" onclick="closeModal()">×</button>
        <div id="userDetails"></div>
    </div>
</div>

<script>
    function toggleAddUser() {
        const panel = document.getElementById('addUserPanel');
        panel.style.display = panel.style.display === 'none' ? 'block' : 'none';

        if (panel.style.display === 'block') {
            panel.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }

    function showUser(id) {
        fetch('index.php?page=user_json&id=' + encodeURIComponent(id))
            .then(response => {
                if (!response.ok) {
                    throw new Error('Unable to load user');
                }
                return response.json();
            })
            .then(user => {
                const details = document.getElementById('userDetails');

                details.innerHTML = `
                <h3>User Details</h3>
                <p><strong>Name:</strong> ${escapeHtml(user.first_name || '')} ${escapeHtml(user.last_name || '')}</p>
                <p><strong>Email:</strong> ${escapeHtml(user.email || '')}</p>
                <p><strong>Role:</strong> ${escapeHtml(user.role || '')}</p>
                <p><strong>Status:</strong> ${Number(user.is_blocked) === 1 ? 'Blocked' : 'Active'}</p>
                <p><strong>Registered:</strong> ${escapeHtml(user.created_at || '')}</p>
            `;

                document.getElementById('userModal').style.display = 'flex';
            })
            .catch(() => {
                alert('Unable to load user details.');
            });
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    function closeModal() {
        document.getElementById('userModal').style.display = 'none';
    }

    window.addEventListener('click', function(event) {
        const modal = document.getElementById('userModal');

        if (event.target === modal) {
            closeModal();
        }
    });
</script>

<?php require "views/layout/footer.php"; ?>