<?php
    session_start();
    include 'database/db.php';
    // POST = create new post
    if ($_POST && isset($_SESSION["user"]))
    {
        $topic_id = $_POST["topic"];
        $text = $_POST["text"];
        // only create post, if topic exists and text is not longer than 5000 characters
        if (!get_topic($topic_id) || strlen($text) > 5000) {
            header("Location: /");
        } else {
            $new_post_id = create_post($text, $topic_id, $_SESSION["user"]);
            // redirect the the last page of the topic
            $new_post_page = (int) ceil($new_post_id / MAX_POST_PER_PAGE);
            header("Location: /view.php?t=$topic_id&p=$new_post_page");
        }
        exit();
    } elseif (isset($_GET["t"])) {
        // GET = display post for the given topic
        $topic_id = (int) $_GET['t'];
        $topic = get_topic($topic_id);
        // "t" has to be a valid topic id
        if ($topic) {
            // "p" hast to be a valid page number
            $page = filter_input(INPUT_GET, "p", FILTER_VALIDATE_INT, array("options" => array("min_range" => 1, "max_range" => $topic->max_page())));
            // otherwise show the first page
            $page = $page ? $page : 1;
            $forum = get_forum($topic->forum);
            $breadcrumbs = [[$forum->safe_title(), "/forum.php?f=$forum->id"], [$topic->safe_title(), "/view.php?t=$topic_id"]];
            $username = isset($_SESSION["user"]) ? $_SESSION["user"] : false;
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
    <?php include 'components/nav.php' ?>
    <main class="container-fluid">
        <?php if (isset($_SESSION["user"])) include 'components/new.php'; ?>
        <h1 class="mb-5"><?= $topic->safe_title() ?></h1>
        <?php foreach (get_posts($topic_id, $page) as $post): ?>
        <div class="card mb-5 card-subtle <?= $post->id == 1 ? "theme-primary" : ($post->author->username == $username ? "theme-inverse" : "")?>">
            <div class="card-header">
                <div>
                    <span><?= "#$post->id"?></span>
                    <b class="<?= $post->author->role_color() ?>"><?= $post->author->username ?></b>
                    <time datetime="<?= $post->createat->format('c') ?>">
                        <?=$post->createat->format("\a\m d.m.Y \u\m H:i") ?>
                    </time>
                    <?if (!is_null($post->deleteat)): ?>
                    (Gelöscht <time datetime="<?= $post->deleteat->format('c') ?>">
                        <?=$post->deleteat->format("\a\m d.m.Y \u\m H:i") ?>
                    </time>)
                    <? elseif (!is_null($post->updateat)): ?>
                    (Zuletzt bearbeitet <time datetime="<?= $post->updateat->format('c') ?>">
                        <?=$post->updateat->format("\a\m d.m.Y \u\m H:i") ?>
                    </time>)
                    <? endif ?>
                </div>
                <div>
                <?if (is_null($post->deleteat)): ?>
                <? if ($post->author->username == $username): ?>
                    <button class="btn" command="show-modal" commandfor="edit-post-<?= $post->id?>-dialog">Bearbeiten</button>
                    <!-- Dialog for editing the post -->
                    <dialog class="dialog" id="edit-post-<?= $post->id?>-dialog" aria-labelledby="edit-post-<?= $post->id?>-dialog-label">
                        <div class="dialog-header">
                            <h1 class="dialog-title" id="edit-post-<?= $post->id?>-dialog-label">Beitrag bearbeiten</h1>
                            <button type="button" class="btn-close" commandfor="edit-post-<?= $post->id?>-dialog" command="close" aria-label="Close"></button>
                        </div>
                        <div class="dialog-body">
                            <form method="post" action="/edit.php">
                                <input type="hidden" name="post" value="<?= $post->id ?>"/>
                                <input type="hidden" name="topic" value="<?= $post->topic ?>"/>
                                <div class="mb-3">
                                    <label for="text" class="form-label">Text</label>
                                    <textarea maxlength="5000" class="form-control" id="text" name="text" required><?= $post->safe_text() ?></textarea>
                                    <small class="form-text">Maximal 5000 Buchstaben</small>
                                </div>
                                <button type="submit" class="btn-solid theme-primary">Bearbeiten</button>
                            </form>
                        </div>
                    </dialog>
                    |
                <? endif ?>
                <? if ($post->author->username == $username || (isset($_SESSION["user"]) && $_SESSION["role"] > ROLE_NORMAL && $post->author->role <= ROLE_NORMAL)): ?>
                    <button class="btn fg-danger" command="show-modal" commandfor="delete-post-<?= $post->id?>-dialog">Löschen</button>
                    <!-- Dialog for deleting the post -->
                    <dialog class="dialog" id="delete-post-<?= $post->id?>-dialog" aria-labelledby="delete-post-<?= $post->id?>-dialog-label">
                        <div class="dialog-header">
                            <h1 class="dialog-title" id="delete-post-<?= $post->id?>-dialog-label">Beitrag löschen</h1>
                            <button type="button" class="btn-close" commandfor="delete-post-<?= $post->id?>-dialog" command="close" aria-label="Close"></button>
                        </div>
                        <div class="dialog-body">
                            <form method="post" action="/delete.php">
                                <input type="hidden" name="type" value="post"/>
                                <input type="hidden" name="post" value="<?= $post->id ?>"/>
                                <input type="hidden" name="topic" value="<?= $post->topic ?>"/>
                                <span class="me-5">Wirklich löschen?</span>
                                <button type="submit" class="btn-solid theme-danger">Löschen</button>
                            </form>
                        </div>
                    </dialog>
                <? endif ?>
                <? endif ?>
                </div>
            </div>
            <div class="card-body prose mx-0 max-w-100 <?= $post->deleteat ? "fg-secondary" : "" ?>">
                <?
                if ($post->deleteat) echo "<em>";
                echo $post->safe_text();
                if ($post->deleteat) echo "</em>";
                ?> 
            </div>
        </div>
        <? endforeach ?>
        <? if($topic->max_page() > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination pagination-lg">
                <li class="page-item <?= $page == 1 ? "disabled" : ""?>">
                    <a class="page-link" href="/view.php?t=<?= $topic_id ?>&p=<?= $page - 1 ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <? foreach(range(1, $topic->max_page()) as $page_item): ?>
                    <li class="page-item <?= $page == $page_item ? "active" : "" ?>">
                        <a class="page-link" href="/view.php?t=<?= $topic_id ?>&p=<?= $page_item ?>" <?= $page == $page_item ? "aria-current=\"page\"" : "" ?>>
                            <?= $page_item ?>
                        </a>
                    </li>
                <? endforeach ?>
                <li class="page-item <?= $page == $topic->max_page() ? "disabled" : ""?>">
                    <a class="page-link" href="/view.php?t=<?= $topic_id ?>&p=<?= $page + 1 ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
        <? endif ?>
    </main>
</body>

</html>
