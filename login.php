<?php
    session_start();
    if (isset($_SESSION["user"])) {
        header("Location: /");
        exit();
    }
    $breadcrumbs = [["Anmelden", "/login.php"]];
    // POST = login
    if ($_POST && isset($_POST["username"]) && isset($_POST["password"])) {
        include 'database/db.php';
        $username = $_POST["username"];
        $password = $_POST["password"];
        $user = get_user($username);
        // user has to exist and password hash has to match
        if ($user && password_verify($password, $user->password)) {
            $_SESSION["user"] = $user->username;
            $_SESSION["role"] = $user->role;
            header("Location: /");
            exit();
        } else {
            $error = true;
        }
    } else {
        // GET = display login page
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
          <p>Falscher Nutzername / Passwort</p>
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
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Passwort</label>
                        <input type="password" minlength="8" class="form-control" id="password" name="password" value="<?= $password ?>" required>
                    </div>
                    <button type="submit" class="btn-solid theme-primary" formaction="/login.php">Anmelden</button>
                </form>
            </div>
        </div>
    </main>
</body>

</html>
