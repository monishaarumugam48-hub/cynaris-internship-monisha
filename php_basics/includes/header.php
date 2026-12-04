<?php
require_once __DIR__ . '/init.php';

$pageTitle = $pageTitle ?? 'PHP Basics';
$currentPage = basename($_SERVER['SCRIPT_NAME']);

function nav_link(string $file, string $label, string $current): string
{
    $active = ($file === $current) ? ' aria-current="page"' : '';
    return '<li><a href="' . e($file) . '"' . $active . '>' . e($label) . '</a></li>';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PHP fundamentals: variables, control flow, forms, sessions and input sanitisation.">
    <title><?= e($pageTitle) ?> | PHP Fundamentals</title>

    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../advanced_styles.css">
    <link rel="stylesheet" href="php_basics.css">
</head>

<body>

    <header class="site-header">
        <nav class="navbar" aria-label="Main navigation">
            <a href="../index.html" class="logo">My Website</a>

            <ul class="nav-links">
                <li><a href="../index.html">Home</a></li>
                <?= nav_link('index.php', 'PHP Home', $currentPage) ?>
                <?= nav_link('basics.php', 'Basics', $currentPage) ?>
                <?= nav_link('form.php', 'Form', $currentPage) ?>
                <?= nav_link('results.php', 'Results', $currentPage) ?>
            </ul>

            <button id="themeBtn" type="button">Change Theme</button>
        </nav>
    </header>

    <main class="container php-page">