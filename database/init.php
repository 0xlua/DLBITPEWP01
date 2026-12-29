<?php

// Exit, when a database file already exists. No data will be overwritten
if (file_exists("./sqlite.db")) {
    echo "Datenbank existiert bereits. Bitte die alte Datenbank löschen, bevor neue Daten generiert werden.";
    exit();
}

include 'db.php';

set_name("Filmforum");

// Create initial users
$users = ["alice" => ROLE_NORMAL, "bobby" => ROLE_NORMAL, "spam" => ROLE_NORMAL, "phish" => ROLE_NORMAL, "mod1" => ROLE_MOD, "mod2" => ROLE_MOD, "admin" => ROLE_ADMIN];
foreach ($users as $user => $role) {
    $pw = password_hash("hallo123", PASSWORD_ARGON2ID);
    add_user($user, $pw, $role);
}

// Create initial forums
$id_filmdiskussion = create_forum("Filmdiskussion");
$id_offtopic = create_forum("Off-Topic");

// Create initial topics
$id_dude = create_topic("The Big Lebowski", $id_filmdiskussion);
$id_snack = create_topic("Popcorn oder Nachos?", $id_offtopic);
$id_rules = create_topic("Regeln des Forums", $id_offtopic);

// Create initial posts
create_post("Was haltet Ihr von The Big Lebowski?", $id_dude, "alice");
$del_post = create_post("Suchbegriff", $id_dude, "alice");
delete_post($del_post, $id_dude, false);
create_post("Lustiger Film", $id_dude, "bobby");
$spam_post = create_post("Kaufe billig Bitcoins hier: https://example.com", $id_dude, "spam");
delete_post($spam_post, $id_dude, true);
create_post("Ein wahrer Klassiker", $id_dude, "mod1");
create_post("Wer ist euer Lieblingscharakter?", $id_dude, "alice");
create_post("Ganz klar der Dude!", $id_dude, "bobby");
create_post("Der Dude ist super, aber es gibt so viele andere fantastische Charaktere. Jesus Quintana ist legendär!", $id_dude, "alice");
create_post("Ich habe auf einmal Lust auf einen White Russian bekommen, brb", $id_dude, "mod1");
create_post("Kaufe billig Bitcoins hier: https://example.com", $id_dude, "spam");
$typo_post = create_post("Diese Spamposts nerwen!", $id_dude, "bobby");
update_post($typo_post, $id_dude, "Diese Spamposts nerven!");
create_post("Stimmt, aber nicht so sehr, wie Nihilisten, die deinen Teppich ruinieren", $id_dude, "alice");
for ($i = 1; $i <= 50; $i++){
    create_post("Lorem Ipsum", $id_dude, "spam");
}
create_post("Mein White Russian ist köstlich.... Hoppala, was ist denn hier passiert?", $id_dude, "mod1");
create_post("Was kauft Ihr lieber im Kino?", $id_snack, "bobby");
create_post("Schoki", $id_snack, "admin");
create_post("Nett sein, Kein Spam, Kein Phishing", $id_rules, "admin");
create_post("Ich bin immer nett", $id_rules, "bobby");
$phish_post = create_post("Ich bin dein Enkel, gib mir bitte deine Kreditkarte :)", $id_rules, "phish");
delete_post($phish_post, $id_rules, true);
delete_user("phish");
