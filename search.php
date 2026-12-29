<?php
    session_start();
    include 'database/db.php';
    $breadcrumbs = [["Suche", "/search.php"]];
    if (isset($_GET["q"])) {
        $search_result = search($_GET["q"]);
    }
?>
<!DOCTYPE html>
<html>

<?php include 'components/head.php' ?>

<body class="container">
    <?php include 'components/nav.php' ?>
    <main class="container-fluid">
        <?php if (isset($_SESSION["user"])) include 'components/new.php'; ?>
        <h2 class="mb-5">Ergebnisse für "<?= $_GET["q"] ?>"</h2>
        <?php foreach($search_result as $topic => $posts): ?>
        <div class="card mb-5">
            <div class="card-header">
                <a href="/view.php?t=<?= $posts[0]->topic ?>"><?= htmlspecialchars($topic) ?></a>
            </div>
            <div class="card-body">
                <table class="table">
                    <? foreach($posts as $post): ?>
                    <tr>
                        <td><a href="/view.php?t=1&p=<?= $post->page_number() ?>"><?= $post->author->username ?></a>: <?= $post->safe_text() ?></td>
                    </tr>
                    <? endforeach ?>
                </table>
            </div>
        </div>
        <? endforeach ?>
    </main>
</body>

</html>
