<?php
$pageTitle = "My account";
require "view/layout/header.php";
require "view/layout/sidebar.php";
?>

<div class="content">

    <div class="page-heading">
        <div>
            <p class="eyebrow">ACCOUNT</p>
            <h1>My account</h1>
            <p class="muted">Change your password.</p>
        </div>
    </div>

    <div class="panel">

        <?php
        if ($error != "") {
            echo "<div class='alert error'>";
            echo htmlspecialchars($error);
            echo "</div>";
        }
        ?>

        <?php
        if ($success != "") {
            echo "<div class='alert success'>";
            echo htmlspecialchars($success);
            echo "</div>";
        }
        ?>

        <form method="post">

            <?php echo csrf_field(); ?>

            <label>Current password</label>
            <input type="password" name="old_password" required>

            <label>New password</label>
            <input type="password" name="new_password" minlength="6" required>

            <label>Confirmation</label>
            <input type="password" name="confirm_password" minlength="6" required>

            <button class="btn full">Save</button>

        </form>

    </div>

</div>

<?php require "view/layout/footer.php"; ?>