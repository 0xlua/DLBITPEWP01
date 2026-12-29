<?
session_start();
// "post" and "topic" have to set and valid integers
if (isset($_SESSION["user"]) && $_POST && filter_input(INPUT_POST, "post", FILTER_VALIDATE_INT) && filter_input(INPUT_POST, "topic", FILTER_VALIDATE_INT) && strlen($_POST["text"]) <= 5000) {
    include 'database/db.php';
    $topic_id = $_POST["topic"];
    $post_id = $_POST["post"];
    $post = get_post($post_id, $topic_id);
    // only the post author can edit a post
    // deleted posts can't be edited
    if ($post && is_null($post->deleteat) && $post->author->username === $_SESSION["user"]) {
        update_post($post_id, $topic_id, $_POST["text"]);
        header("Location: /view.php?t=$topic_id&p={$post->page_number()}");
        exit();
    }
}
header("Location: /");
exit();
