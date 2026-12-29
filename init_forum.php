<?php
    include 'database/db.php';
    // only respond with this page, when no users exist
    if (count_users() > 0) {
            header("Location: /");
            exit();
    }
    // POST = create new admin user and set name/title for the whole forum
    if ($_POST && isset($_POST["name"]) && isset($_POST["password"])) {
        $name = $_POST["name"];
        $password = $_POST["password"];
        if (strlen($password >= 8)) {
            set_name($name);
            $username = "admin";
            $role = ROLE_ADMIN;
            $password_hash = password_hash($password, PASSWORD_ARGON2ID);
            add_user($username, $password_hash, $role);
            session_start();
            $_SESSION["user"] = $username;
            $_SESSION["role"] = $role;
        }
        header("Location: /");
        exit();
    }

?>
<!DOCTYPE html>
<html>

<?php include 'components/head.php' ?>

<body class="container">
    <main class="container-fluid">
        <div class="card mt-5">
            <div class="card-header">
                Forum einrichten
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name des Forums</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= get_name() ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Passwort für den initialen Account "admin"</label>
                        <input type="password" minlength="8" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn-solid theme-primary">Start</button>
                </form>
            </div>
        </div>
    </main>
</body>

</html>
