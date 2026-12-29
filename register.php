<?php
    session_start();
    // only register, if not already logged in
    if (isset($_SESSION["user"])) {
        header("Location: /");
        exit();
    }
    $breadcrumbs = [["Registrieren", "/register.php"]];
    // POST = register
    if ($_POST && isset($_POST["username"]) && isset($_POST["password"])) {
        // username must be between 4 and 16 characters long and only contain letters and numbers
        $username = filter_input(INPUT_POST, "username", FILTER_VALIDATE_REGEXP, array("options" => array("regexp" => "/^[a-zA-Z0-9]{4,16}$/")));
        $password = $_POST["password"];
        //password must be at least 8 characters long
        if ($username && strlen($password) >= 8) {
            $password_hash = password_hash($password, PASSWORD_ARGON2ID);
            include 'database/db.php';
            // new user will always be normal users
            $role = ROLE_NORMAL;
            try {
                add_user($username, $password_hash, $role);
                $_SESSION["user"] = $username;
                $_SESSION["role"] = $role;
                header("Location: /");
                exit();
            } catch(PDOException $e) {
                // this happens, when the user already exist
                $error = true;
            }
        } else {
            $error = true;
            $username = "";
        }
    } else {
        // GET = show register page
        $error = false;
        $username = "";
        $password = "";
    }

?>
<!DOCTYPE html>
<html>

<?php include 'components/head.php' ?>

<body class="container">
    <?php include 'components/nav.php'; ?>
    <main class="container-fluid">
        <?php if ($error): ?>
        <div class="alert theme-danger mt-5" role="alert">
          <p>Ungültiger Nutzername / Passwort</p>
        </div>
        <? endif ?>
        <div class="card mt-5">
            <div class="card-header">
                Anmelden
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label for="username" class="form-label">Nutzername</label>
                        <input type="text" pattern="[a-zA-Z0-9]{4,16}" class="form-control" id="username" name="username" value="<?= $username ?>" required>
                        <small class="form-text">Es sind nur Buchstaben und Zahlen erlaubt. Der Name muss zwischen 4 und 16 Zeichen lang sein.</small>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Passwort</label>
                        <input type="password" minlength="8" class="form-control" id="password" name="password" value="<?= $password ?>" required>
                        <small class="form-text">Mindestlänge sind 8 Zeichen </small>
                    </div>
                    <button type="submit" class="btn-solid theme-primary" formaction="/register.php">Registrieren</button>
                </form>
            </div>
        </div>
    </main>
</body>

</html>
