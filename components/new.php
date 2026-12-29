<?php
$forum_id = isset($forum) ? $forum->id : 0;
?>
<div class="d-flex flex-row-reverse my-5 gap-5">
    <button class="btn-solid theme-primary" command="show-modal" commandfor="new-topic-dialog">Thema erstellen</a>
    <?php if (isset($topic_id)): ?><button class="btn-solid theme-secondary" command="show-modal" commandfor="new-post-dialog">Beitrag verfassen</a><? endif ?>
</div>

<dialog class="dialog" id="new-topic-dialog" aria-labelledby="new-topic-dialog-label">
    <div class="dialog-header">
        <h1 class="dialog-title" id="new-topic-dialog-label">Thema erstellen</h1>
        <button type="button" class="btn-close" commandfor="new-topic-dialog" command="close" aria-label="Close"></button>
    </div>
    <div class="dialog-body">
        <form method="post" action="/forum.php">
            <div class="mb-3">
                <label for="forum" class="form-label">Forum</label>
                <select class="form-control" id="forum" name="forum" required>
                <?php foreach(get_forums() as $forum): ?>
                    <option value="<?= $forum->id; ?>" <?= $forum->id == $forum_id ? "selected" : "" ?>><?= $forum->safe_title() ?></option>
                <? endforeach ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="titel" class="form-label">Titel</label>
                <input type="text" maxlength="64" class="form-control" id="title" name="title" required>
                <small class="form-text">Maximal 64 Buchstaben</small>
            </div>
            <div class="mb-3">
                <label for="text" class="form-label">Text</label>
                <textarea maxlength="5000" class="form-control" id="text" name="text" required></textarea>
                <small class="form-text">Maximal 5000 Buchstaben</small>
            </div>
            <button type="submit" class="btn-solid theme-primary">Erstellen</button>
        </form>
    </div>
</dialog>

<?php if (isset($topic_id)): ?>
<dialog class="dialog" id="new-post-dialog" aria-labelledby="new-post-dialog-label">
    <div class="dialog-header">
        <h1 class="dialog-title" id="new-post-dialog-label">Beitrag verfassen</h1>
        <button type="button" class="btn-close" commandfor="new-post-dialog" command="close" aria-label="Close"></button>
    </div>
    <div class="dialog-body">
        <form method="post" action="/view.php">
            <input type="hidden" name="topic" value="<?= $topic_id; ?>">
            <div class="mb-3">
                <label for="text" class="form-label">Text</label>
                <textarea class="form-control" maxlength="5000" id="text" name="text"></textarea>
                <small class="form-text">Maximal 5000 Buchstaben</small>
            </div>
            <button type="submit" class="btn-solid theme-primary">Verfassen</button>
        </form>
    </div>
</dialog>
<? endif ?>
