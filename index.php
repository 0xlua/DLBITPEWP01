<?php
    include 'database/db.php';
    // No users exist -> Redirect to Init page
    if (count_users() == 0) {
            header("Location: /init_forum.php");
            exit();
    }
    session_start();
    $breadcrumbs = [];
    // Post = Create new Forum
    if ($_POST) {
        // Only admin can create new Forums, "title" has to be set
        if (isset($_SESSION["user"]) && $_SESSION["role"] >= ROLE_ADMIN && isset($_POST["title"])) {
            $new_title = $_POST["title"];
            create_forum($new_title);
        }
        header("Location: /settings.php");
        exit();
    }
?>
<!DOCTYPE html>
<html>

<?php include 'components/head.php' ?>

<body class="container">
    <?php include 'components/nav.php'; ?>
    <main class="container-fluid">
        <?php if (isset($_SESSION["user"])) include 'components/new.php'; ?>
        <div class="card">
            <div class="card-header">
                Foren
            </div>
            <div class="card-body">
                <table class="table">
                    <?php foreach(get_forums() as $forum): ?>
                    <tr>
                        <td><a href="/forum.php?f=<?= $forum->id ?>"><?= $forum->safe_title() ?></a></td>
                        <td>Themen: <?=$forum->topic_count?></td>
                    </tr>
                    <? endforeach ?>
                </table>
            </div>
        </div>
    </main>
</body>

</html>
