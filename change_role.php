<?
session_start();
include 'database/db.php';
// Only admins can change a users role, the new role has to be valid
if (isset($_SESSION["user"]) && $_POST && $_SESSION["role"] == ROLE_ADMIN && filter_input(INPUT_POST, "role", FILTER_VALIDATE_INT, array("options" => array("min_range" => ROLE_NORMAL, "max_range" => ROLE_ADMIN)))) {
    change_role($_POST["user"], $_POST["role"]);
    header("Location: /settings.php");
    exit();
}
header("Location: /");
exit();
