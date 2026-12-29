<nav class="navbar navbar-expand">
    <div class="container-fluid">
        <a class="navbar-brand" href="/"><?= get_name() ?></a>
        <ul class="navbar-nav">
            <?php if (isset($_SESSION["user"])): ?>
            <?php if ($_SESSION["role"] >= ROLE_MOD): ?>
            <li class="nav-item">
                <a class="nav-link" href="/settings.php">Einstellungen</a>
            </li>
            <? endif ?>
            <li class="nav-item">
                <span class="navbar-text">
                  Angemeldet als <?= $_SESSION["user"] ?>
                </span>
            </li>
            <li class="nav-item">
                <a class="nav-link theme-danger" href="/logout.php">Abmelden</a>
            </li>
            <? else: ?>
            <li class="nav-item">
                <button type="button" command="show-modal" commandfor="login-dialog" class="nav-link">Anmelden</button>
            </li>
            <? endif ?>
        </ul>
        <form class="d-flex gap-2 ms-auto" role="search" action="/search.php">
            <input class="form-control me-2" type="search" placeholder="Suche" name="q" aria-label="Search" />
            <button class="btn-outline theme-primary" type="submit">Suche</button>
        </form>
    </div>
</nav>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a class="breadcrumb-link" href="/">Home</a>
        </li>
        <?php foreach ($breadcrumbs as [$title, $link]): ?>
        <li class="breadcrumb-divider"></li>
        <li class="breadcrumb-item" aria-current="page">
            <a class="breadcrumb-link active" href="<?= $link ?>"><?= $title ?></a>
        </li>
        <?php endforeach; ?>
    </ol>
</nav>
<dialog class="dialog" id="login-dialog" aria-labelledby="login-dialog-label">
    <div class="dialog-header">
        <h1 class="dialog-title" id="login-dialog-label">Anmelden</h1>
        <button type="button" class="btn-close" commandfor="login-dialog" command="close" aria-label="Close"></button>
    </div>
    <div class="dialog-body">
        <form method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Nutzername</label>
                <input type="text" pattern="[a-zA-Z0-9]{4,16}" class="form-control" id="username" name="username" required>
                <small class="form-text">Es sind nur Buchstaben und Zahlen erlaubt. Der Name muss zwischen 4 und 16 Zeichen lang sein.</small>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Passwort</label>
                <input type="password" minlength="8" class="form-control" id="password" name="password" required>
                <small class="form-text">Mindestlänge sind 8 Zeichen </small>
            </div>
            <button type="submit" class="btn-solid theme-primary" formaction="/login.php">Anmelden</button>
            <button type="submit" class="btn-solid theme-secondary" formaction="/register.php">Registrieren</button>
        </form>
    </div>
</dialog>
