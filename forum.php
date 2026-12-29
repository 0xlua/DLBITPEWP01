<?php
session_start();
include 'database/db.php';
// POST = creat new topic
if ($_POST && isset($_SESSION["user"])) {
    $forum_id = $_POST["forum"];
    $topic_title = $_POST["title"];
    $text = $_POST["text"];
    // check if forum exists
    if (!get_forum($forum_id)) {
        header("Location: /");
    // title max length: 64, text max length 5000
    } elseif (strlen($topic_title) > 64 || strlen($text) > 5000) {
        header("Location: /forum.php?t=$forum_id");
    } else {
        // create the topic and use the given text as it's first post
        $topic_id = create_topic($topic_title, $forum_id);
        create_post($text, $topic_id, $_SESSION["user"]);
        header("Location: /view.php?t=$topic_id");
    }
    exit();
} elseif (isset($_GET["f"])) {
    // GET = display topics of the given forum
    // "f" has to be a valid forum id
    $forum_id = (int) $_GET["f"];
    $forum = get_forum($forum_id);
    if ($forum) {
        $forum_name = $forum->safe_title();
        $breadcrumbs = [[$forum_name, "/forum.php?f=$forum_id"]];
    } else {
        header("Location: /");
        exit();
    }
} else {
    header("Location: /");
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
                <?= $forum_name ?>
            </div>
            <div class="card-body">
                <table class="table">
                    <?php foreach (get_topics($forum_id) as $topic): ?>
                        <?php $first_post = get_first_post($topic->id); ?>
                        <tr>
                            <td><a href="/view.php?t=<?= $topic->id ?>"><?= $topic->safe_title() ?></a></td>
                            <td class="<?= $first_post->author->role_color() ?>"><?= $first_post->author->username ?></td>
                            <td><?= $first_post->createat->format("d.m.Y H:i") ?></td>
                        </tr>
                    <?php endforeach ?>
                </table>
            </div>
        </div>
    </main>
</body>

</html>
