<?php

include 'models.php';

$db = new PDO("sqlite:./sqlite.db");

// Create Tables & activate Foreign Key Constraints
$create_table_statements = [
    "PRAGMA foreign_keys = ON",
    "CREATE TABLE IF NOT EXISTS settings(
            key TEXT PRIMARY KEY,
            value TEXT NOT NULL
        )",
    "CREATE TABLE IF NOT EXISTS users(
            username TEXT PRIMARY KEY,
            password TEXT NOT NULL,
            role INTEGER NOT NULL
        )",
    "CREATE TABLE IF NOT EXISTS forums(
            id INTEGER PRIMARY KEY,
            title TEXT NOT NULL
        )",
    "CREATE TABLE IF NOT EXISTS topics(
            id INTEGER PRIMARY KEY,
            forum INTEGER NOT NULL,
            title TEXT NOT NULL,
            FOREIGN KEY (forum) REFERENCES forums (id) ON DELETE CASCADE
        )",
    "CREATE TABLE IF NOT EXISTS posts(
            id INTEGER,
            topic INTEGER,
            text TEXT NOT NULL,
            author TEXT,
            createat TEXT NOT NULL,
            updateat TEXT,
            deleteat TEXT,
            PRIMARY KEY (id, topic)
            FOREIGN KEY (topic) REFERENCES topics (id) ON DELETE CASCADE,
            FOREIGN KEY (author) REFERENCES users (username) ON DELETE SET NULL
        )"
];

foreach ($create_table_statements as $stmt) {
    $db->exec($stmt);
}

function create_forum(string $title): int
{
    $sql = "INSERT INTO forums(title) VALUES(:title)";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->bindValue(":title", $title);
    $stmt->execute();
    return $db->lastInsertId();
}

function get_forums(): array
{
    $sql = "SELECT f.id, f.title, count(t.id) as topic_count FROM forums f LEFT JOIN topics t ON f.id = t.forum GROUP BY f.id, f.title";
    global $db;
    $stmt = $db->query($sql);
    return $stmt->fetchAll(PDO::FETCH_CLASS, Forum::class);
}

function get_forum(int $id): Forum|false
{
    $sql = "SELECT id, title FROM forums WHERE id = :id";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute([":id" => $id]);
    return $stmt->fetchObject(Forum::class);
}

function delete_forum(int $id): void
{
    $sql = "DELETE FROM forums WHERE id = :id";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute([":id" => $id]);
}

function get_topics(int $forum): array
{
    $sql = "SELECT id, forum, title FROM topics WHERE forum = :forum";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute([":forum" => $forum]);
    return $stmt->fetchAll(PDO::FETCH_CLASS, Topic::class);
}

function get_topic(int $id): Topic
{
    $sql = "
        SELECT t.id, t.forum, t.title, COUNT(p.id) as post_count
        FROM topics t
        LEFT JOIN posts p ON t.id = p.topic
        WHERE t.id = :id
        GROUP BY t.id, t.forum, t.title";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute(["id" => $id]);
    return $stmt->fetchObject(Topic::class);
}

function create_topic(string $title, int $forum): int
{
    $sql = "INSERT INTO topics(title, forum) VALUES(:title, :forum)";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->bindValue(":title", $title);
    $stmt->bindValue(":forum", $forum);
    $stmt->execute();
    return $db->lastInsertId();
}

function delete_topic(int $id): void
{
    $sql = "DELETE FROM topics WHERE id = :id";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->bindValue(":id", $id);
    $stmt->execute();
}

// create a Post from database row
function row_to_post(array $result): Post
{
    if (is_null($result["author"])) {
        $author = User::from_row("Entfernter Nutzer", ROLE_DELETED);
    } else {
        $author = User::from_row($result["author"], $result["role"]);
    }
    $createat = new DateTimeImmutable($result["createat"]);
    $updateat = is_null($result["updateat"]) ? null : new DateTimeImmutable($result["updateat"]);
    $deleteat = is_null($result["deleteat"]) ? null : new DateTimeImmutable($result["deleteat"]);
    return new Post($result["id"], $result["topic"], $result["text"], $author, $createat, $updateat, $deleteat);
}

// get the first post of a topic. used to determine the author and creation date of a topic
function get_first_post(int $topic): Post
{
    $sql = "SELECT p.id, p.topic, p.text, p.author, u.role, p.createat, p.updateat, p.deleteat FROM posts p LEFT JOIN users u ON p.author = u.username WHERE p.topic = :topic ORDER BY id ASC LIMIT 1";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute(["topic" => $topic]);
    $result = $stmt->fetch();
    return row_to_post($result);
}

// get all posts from a topic
function get_posts(int $topic, ?int $page = 1): array
{
    $max_posts = MAX_POST_PER_PAGE;
    $offset = ($page - 1) * $max_posts;
    $sql = "
        SELECT p.id, p.topic, p.text, p.author, u.role, p.createat, p.updateat, p.deleteat
        FROM posts p
        LEFT JOIN users u ON p.author = u.username
        WHERE p.topic = :topic
        ORDER BY p.id
        LIMIT $max_posts
        OFFSET $offset";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute([":topic" => $topic]);
    return array_map(row_to_post(...), $stmt->fetchAll());
}

function get_post(int $id, int $topic): Post
{
    $sql = "SELECT p.id, p.topic, p.text, p.author, u.role, p.createat, p.updateat, p.deleteat FROM posts p LEFT JOIN users u ON p.author = u.username WHERE p.id = :id AND p.topic = :topic LIMIT 1";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute(["id" => $id, "topic" => $topic]);
    $result = $stmt->fetch();
    return row_to_post($result);
}

// return all posts that contain the given query
function search(string $query): array
{
    $sql = "
        SELECT p.id, p.topic, p.text, p.author, u.role, p.createat, p.updateat, p.deleteat, t.title
        FROM posts p
        JOIN topics t ON p.topic = t.id
        LEFT JOIN users u ON p.author = u.username
        WHERE p.text LIKE :query";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute([":query" => "%$query%"]);
    $search_result = array();
    foreach ($stmt->fetchAll() as $row) {
        $post = row_to_post($row);
        $search_result[$row["title"]][] = $post;
    }
    return $search_result;
}

// get the highest id of a post in a topic.
// this is needed, because the primary key of the posts table
// is a composite key. AUTOINCREMENT doesn't work here, so
// the id of a new post has to be determined manually
function last_post_id(int $topic): int
{
    $sql = "SELECT COALESCE(MAX(id), 0) FROM posts WHERE topic = :topic";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute([":topic" => $topic]);
    return $stmt->fetchColumn();
}

// insert a new post
// author may be null, in which case it's treated as a deleted user
function create_post(string $text, int $topic, ?string $author): int
{
    $sql = "INSERT INTO posts(id, topic, text, author, createat) VALUES(:id, :topic, :text, :author, datetime('now'))";
    $id = last_post_id($topic) + 1;
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->bindValue(":id", $id);
    $stmt->bindValue(":topic", $topic);
    $stmt->bindValue(":text", $text);
    $stmt->bindValue(":author", $author);
    $stmt->execute();
    return $id;
}

function update_post(int $post, int $topic, string $text): void
{
    $sql = "UPDATE posts SET text = :text, updateat = datetime('now') WHERE id = :post AND topic = :topic";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->bindValue(":post", $post);
    $stmt->bindValue(":topic", $topic);
    $stmt->bindValue(":text", $text);
    $stmt->execute();
}

function delete_post(int $post, int $topic, bool $by_mod): void
{
    $sql = "UPDATE posts SET text = :text, deleteat = datetime('now') WHERE id = :post AND topic = :topic";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->bindValue(":post", $post);
    $stmt->bindValue(":topic", $topic);
    $text = $by_mod ? "Moderator" : "Nutzer";
    $stmt->bindValue(":text", "Gelöscht durch $text");
    $stmt->execute();
}

function get_users(): array
{
    $sql = "SELECT username, password, role FROM users";
    global $db;
    $stmt = $db->query($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS, User::class);
}

// only return users that have the normal user role
function get_normal_users(): array
{
    $sql = "SELECT username, password, role FROM users WHERE role = 0";
    global $db;
    $stmt = $db->query($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS, User::class);
}

function get_user(string $username): User|false
{
    $sql = "SELECT username, password, role FROM users WHERE username = :username";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute(["username" => $username]);
    return $stmt->fetchObject(User::class);
}

// insert a new user
// the password should be hashed prior to calling this function
function add_user(string $username, string $password_hash, int $role): void
{
    $sql = "INSERT INTO users(username, password, role) VALUES(:username, :password, :role)";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->bindValue(":username", $username);
    $stmt->bindValue(":password", $password_hash);
    $stmt->bindValue(":role", $role);
    $stmt->execute();
}

function delete_user(string $username): void
{
    $sql = "DELETE FROM users WHERE username = :username";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute([":username" => $username]);
}

// change the role of a user
function change_role(string $username, int $role): void
{
    $sql = "UPDATE users SET role = :role WHERE username = :username";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute([":username" => $username, ":role" => $role]);
}

// number of users
function count_users(): int
{
    $sql = "SELECT COUNT(username) FROM users";
    global $db;
    $stmt = $db->query($sql);
    return $stmt->fetchColumn();
}

// set the name/title of the whole forum
function set_name(string $name): void
{
    $sql = "INSERT INTO settings(key, value) VALUES('name', :name) ON CONFLICT(key) DO UPDATE SET value = :name";
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute([":name" => $name]);
}

// return the name/title of the whole forum
function get_name(): string|false
{
    $sql = "SELECT value FROM settings WHERE key = 'name' LIMIT 1";
    global $db;
    $stmt = $db->query($sql);
    return $stmt->fetchColumn();
}
