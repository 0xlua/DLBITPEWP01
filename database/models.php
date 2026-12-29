<?php

// Define global constants: Roles and how many posts will be displayed per page
define("ROLE_DELETED", -1);
define("ROLE_NORMAL", 0);
define("ROLE_MOD", 1);
define("ROLE_ADMIN", 2);
define("MAX_POST_PER_PAGE", 15);

readonly class User
{
    public string $username;
    // password hash incl. salt
    public string $password;
    // user role: 2 = admin, 1 = mod, 0 = normal user, -1 = deleted user
    public int $role;

    // convenience method: create User object from database row
    public static function from_row(string $username, ?int $role): User {
        $user = new self();
        $user->username = $username;
        $user->role = is_null($role) ? ROLE_DELETED : $role;
        return $user;
    }

    // Display username in different color, depending on users role
    public function role_color(): string {
        return match ($this->role) {
            ROLE_ADMIN => "fg-danger", // admin is red
            ROLE_MOD => "fg-success", // mod is green
            ROLE_DELETED => "fg-secondary", // deleted user is grey
            default => "", // normal user has no special color
        };
    }
}

readonly class Forum
{
    public int $id;
    public string $title;
    public int $topic_count;

    // escape title, so it's safe to display in html
    public function safe_title(): string {
        return htmlspecialchars($this->title);
    }
}

readonly class Topic
{
    public int $id;
    public int $forum;
    public string $title;
    public int $post_count;

    // escape title, so it's safe to display in html
    public function safe_title(): string {
        return htmlspecialchars($this->title);
    }

    // how many pages this topic has
    public function max_page(): int {
        return (int) ceil($this->post_count / MAX_POST_PER_PAGE);
    }
}

readonly class Post
{
    public int $id;
    public int $topic;
    public string $text;
    public User $author;
    public DateTimeImmutable $createat;
    public ?DateTimeImmutable $updateat;
    public ?DateTimeImmutable $deleteat;

    function __construct(int $id, int $topic, string $text, User $author, DateTimeImmutable $createat, ?DateTimeImmutable $updateat, ?DateTimeImmutable $deleteat) {
        $this->id = $id;
        $this->topic = $topic;
        $this->text = $text;
        $this->author = $author;
        $this->createat = $createat;
        $this->updateat = $updateat;
        $this->deleteat = $deleteat;
    }

    // escape text, so it's safe to display in html
    public function safe_text(): string {
        return htmlspecialchars($this->text);
    }

    // on what page of the topic this post can be found
    public function page_number(): int {
        return (int) ceil($this->id / MAX_POST_PER_PAGE);
    }
}
