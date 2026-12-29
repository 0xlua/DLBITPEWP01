<?php
    session_start();
    include 'database/db.php';
    // Only Mods and Admins can open the settings page
    if (!isset($_SESSION["user"]) || $_SESSION["role"] < ROLE_MOD)
    {
        header("Location: /");
        exit();
    }
    $breadcrumbs = [["Einstellungen", "/settings.php"]];
?>
<!DOCTYPE html>
<html>

<?php include 'components/head.php' ?>

<body class="container">
    <?php include 'components/nav.php'; ?>
    <main class="container-fluid">
        <div class="card mt-5">
            <div class="card-header">
                Nutzer
            </div>
            <div class="card-body">
                <table class="table">
                    <?php foreach($_SESSION["role"] < ROLE_ADMIN ? get_normal_users() : get_users() as $user): ?>
                    <tr>
                        <td><?= $user->username ?></td>
                        <? if ($_SESSION["role"] >= ROLE_ADMIN): ?>
                        <td>
                            <form action="/change_role.php" method="post">
                                <input type="hidden" name="user" value="<?= $user->username ?>">
                                <div class="input-group">
                                <select name="role" class="form-control" aria-describedby="change-role">
                                    <option value="<?= ROLE_NORMAL ?>" <?= $user->role == ROLE_NORMAL ? "selected" : "" ?>>Nutzer</option>
                                    <option value="<?= ROLE_MOD ?>" <?= $user->role == ROLE_MOD ? "selected" : "" ?>>Moderator</option>
                                    <option value="<?= ROLE_ADMIN ?>" <?= $user->role == ROLE_ADMIN ? "selected" : "" ?>>Admin</option>
                                </select>
                                  <input type="submit" class="btn-outline theme-primary input-group-btn" id="change role" value="Rolle ändern">
                                </div>
                            </form>
                        </td>
                        <? endif ?>
                        <td>
                            <form action="/delete.php" method="post">
                                <input type="hidden" name="type" value="user">
                                <input type="hidden" name="user" value="<?= $user->username ?>">
                                <input type="submit" class="btn btn-solid theme-danger" value="Löschen">
                            </form>
                        </td>
                    </tr>
                    <? endforeach ?>
                </table>
            </div>
        </div>
        <? if ($_SESSION["role"] >= ROLE_ADMIN): ?>
        <div class="card mt-5">
            <div class="card-header">
                Foren
            </div>
            <div class="card-body">
                <table class="table">
                    <?php foreach(get_forums() as $forum): ?>
                    <tr>
                        <td><a href="/forum.php?f=<?= $forum->id ?>"><?= $forum->safe_title() ?></a></td>
                        <td>
                            <form action="/delete.php" method="post">
                                <input type="hidden" name="type" value="forum">
                                <input type="hidden" name="forum" value="<?= $forum->id ?>">
                                <input type="submit" class="btn btn-solid theme-danger" value="Löschen">
                            </form>
                        </td>
                    </tr>
                    <? endforeach ?>
                </table>
                <form action="/" method="post">
                    <div class="input-group mb-3">
                      <input type="text" name="title" class="form-control" placeholder="Name des neues Forums" aria-describedby="add-forum">
                      <input type="submit" class="btn-outline theme-primary input-group-btn" id="add-forum" value="Hinzufügen">
                    </div>
                </form>
            </div>
        </div>
        <? endif ?>
    </main>
</body>

</html>
