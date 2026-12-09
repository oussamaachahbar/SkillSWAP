<?php
if ($isEdit) {
    $pageTitle = "Edit user";
} else {
    $pageTitle = "Add user";
}

if ($isEdit) {
    $eyebrow = "EDIT";
} else {
    $eyebrow = "ADD";
}

if ($isEdit) {
    $heading = "Edit user";
} else {
    $heading = "Add user";
}

require "view/layout/header.php";
require "view/layout/sidebar.php";
?>

<div class="content">

    <div class="page-heading">

        <div>
            <p class="eyebrow"><?php echo $eyebrow; ?></p>
            <h1><?php echo $heading; ?></h1>
        </div>

        <a class="btn secondary" href="index.php?page=users">Back</a>

    </div>

    <div class="panel" style="max-width:640px">

        <?php
        if ($error != "") {
            echo "<div class='alert error'>";
            echo htmlspecialchars($error);
            echo "</div>";
        }
        ?>

        <form method="post" enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <div class="field-section">

                <h3>Account information</h3>

                <div class="two-cols">

                    <div>
                        <label>First name</label>
                        <input name="first_name" value="<?php echo htmlspecialchars($user["first_name"]); ?>" required>
                    </div>

                    <div>
                        <label>Last name</label>
                        <input name="last_name" value="<?php echo htmlspecialchars($user["last_name"]); ?>" required>
                    </div>

                </div>

                <label>Email address</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user["email"]); ?>" required>

                <?php
                if ($isEdit) {
                    echo "<label>Password (leave blank to keep current)</label>";
                    echo "<input type='password' name='password'>";
                } else {
                    echo "<label>Password</label>";
                    echo "<input type='password' name='password' minlength='6' required>";
                }
                ?>

            </div>

            <div class="field-section">

                <h3>Profile</h3>

                <label>Avatar (image from your device)</label>
                <input type="file" name="avatar" accept="image/*" onchange="previewAvatar(this)">
                <small class="muted">JPG, PNG, GIF, WEBP - max 2 MB</small>

                <div id="avatarPreview" class="avatar-preview-wrap">

                    <?php
                    if (!empty($profile["avatar"])) {
                        echo "<img src='" . htmlspecialchars($profile["avatar"]) . "' class='avatar-preview'>";
                    } else {
                        echo "<div class='avatar-preview avatar-empty'>No avatar</div>";
                    }
                    ?>

                </div>

                <label style="margin-top:22px">Bio</label>
                <textarea name="bio"><?php echo htmlspecialchars($profile["bio"]); ?></textarea>

                <label>Location</label>
                <input name="location" value="<?php echo htmlspecialchars($profile["location"]); ?>">

                <label>Phone</label>
                <input name="phone" value="<?php echo htmlspecialchars($profile["phone"]); ?>">

            </div>

            <?php
            if ($isEdit) {
                echo "<button class='btn full'>Save</button>";
            } else {
                echo "<button class='btn full'>Create user</button>";
            }
            ?>

        </form>

    </div>

</div>

<script>
    function previewAvatar(input) {

        var wrap = document.getElementById("avatarPreview");

        if (input.files && input.files[0]) {

            var file = input.files[0];

            if (file.size > 2097152) {
                alert("Image too large (max 2 MB)");
                input.value = "";
                return;
            }

            var reader = new FileReader();

            reader.onload = function(e) {
                wrap.innerHTML = "<img src='" + e.target.result + "' class='avatar-preview'>";
            };

            reader.readAsDataURL(file);
        }
    }
</script>

<?php require "view/layout/footer.php"; ?>