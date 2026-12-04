<?php
$pageTitle = 'PHP Home';
require __DIR__ . '/includes/header.php';

// $_SESSION demo: count visits to this page in the current session
$_SESSION['visits'] = ($_SESSION['visits'] ?? 0) + 1;
$entryCount = count($_SESSION['submissions'] ?? []);
?>

<div class="section-header">
   
    <h1>PHP Fundamentals</h1>
</div>

<p class="php-intro">
    Server-side scripts for variables, control flow, form handling,
    sessions and XSS protection.
</p>

<p class="session-note">
    Session demo: you have opened this page <strong><?= (int) $_SESSION['visits'] ?></strong>
    time(s) in this session. Saved entries: <strong><?= $entryCount ?></strong>.
</p>

<div class="php-grid">
    <article class="php-card">
        <h2>1. Basics</h2>
        <p>Variables, arrays, loops and conditionals, plus a <code>$_GET</code> demo.</p>
        <a class="btn btn-primary" href="basics.php">Open Basics</a>
    </article>

    <article class="php-card">
        <h2>2. Registration Form</h2>
        <p>Collects input with <code>$_POST</code> and validates it on the server.</p>
        <a class="btn btn-primary" href="form.php">Open Form</a>
    </article>

    <article class="php-card">
        <h2>3. Results</h2>
        <p>Shows saved entries from <code>$_SESSION</code>, safely escaped.</p>
        <a class="btn btn-primary" href="results.php">Open Results</a>
    </article>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>