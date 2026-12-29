<?
// POST to delete a user, forum or post
// in each case "type" has to be set
session_start();
if (isset($_SESSION["user"]) && $_POST && isset($_POST["type"])){
    include 'database/db.php';
    switch ($_POST["type"]) {
        case "user":
            // if logged in user is admin
            // or logged in user is mod and user (to delete) is normal user
            // and "user" has to be set
            $user = get_user($_POST["user"]);
            if ($user && (($user->role == ROLE_NORMAL && $_SESSION["role"] == ROLE_MOD) || $_SESSION["role"] == ROLE_ADMIN)) {
                delete_user($_POST["user"]);
                header("Location: /settings.php");
            } else {
                header("Location: /");
            }
            exit();
            break;
        case "forum":
            // "forum" has to be set and be a valid integer
            if (filter_input(INPUT_POST, "forum", FILTER_VALIDATE_INT)) {
                // only admins can delete forums
                if ($_SESSION["role"] >= ROLE_ADMIN) {
                    delete_forum($_POST["forum"]);
                    header("Location: /settings.php");
                } else {
                    header("Location: /");
                }
            }
            exit();
            break;
        case "post":
            // check if "post" and "topic" inputs are present and numbers
            if (filter_input(INPUT_POST, "post", FILTER_VALIDATE_INT) && filter_input(INPUT_POST, "topic", FILTER_VALIDATE_INT)) {
                $topic_id = $_POST["topic"];
                $post_id = $_POST["post"];
                $post = get_post($post_id, $topic_id);
                // check if:
                // 1. post exists and
                // 2. post isnt't deleted and
                // 3. logged in user is author or
                // 4. logged in user is mod/admin, while author is normal user
                if ($post && is_null($post->deleteat) && ($post->author->username == $_SESSION["user"] || ($_SESSION["role"] > ROLE_NORMAL && $post->author->role <= ROLE_NORMAL))) {
                    // delete the post, if it's not the first one, otherwise delete the whole topic
                    if ($post->id > 1) {
                        $by_mod = $post->author->username !== $_SESSION["user"];
                        delete_post($_POST["post"], $topic_id, $by_mod);
                        header("Location: /view.php?t=$topic_id");
                    } else {
                        delete_topic($topic_id);
                        header("Location: /");
                    }
                    exit();
                }
            }
            header("Location: /");
            exit();
            break;
        default:
            header("Location: /");
            exit();
            
    }
} else {
    header("Location: /");
    exit();
}
