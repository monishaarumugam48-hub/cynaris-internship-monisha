<?php
$pageTitle = 'Results';
require __DIR__ . '/includes/header.php';

$submissions = $_SESSION['submissions'] ?? [];

// $_GET value checked against a whitelist
$messages = [
    'saved'   => 'Success! Your entry was validated and saved.',
    'cleared' => 'All entries were cleared.',
];
$status = $_GET['status'] ?? '';
$statusMessage = $messages[$status] ?? '';
?>

<div class="section-header">
    <p class="subtitle">WEEK 3 · DAY 1</p>
    <h1>Submitted Entries</h1>
</div>

<?php if ($statusMessage !== ''): ?>
    <div class="alert alert-success" role="status"><?= e($statusMessage) ?></div>
<?php endif; ?>

<div class="php-card">
    <?php if (!$submissions): ?>
        <p>No entries yet. <a href="form.php">Fill in the form</a> to add one.</p>
    <?php else: ?>
        <p><strong><?= count($submissions) ?></strong> entr<?= count($submissions) === 1 ? 'y' : 'ies' ?> stored in <code>$_SESSION</code>:</p>

        <table class="php-table">
            <thead>
                <tr>
                    <th>#</th><th>Name</th><th>Email</th><th>Age</th>
                    <th>Course</th><th>Message</th><th>Time</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($submissions as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= e($row['name']) ?></td>
                        <td><?= e($row['email']) ?></td>
                        <td><?= (int) $row['age'] ?></td>
                        <td><?= e($row['course']) ?></td>
                        <td><?= e($row['message'] !== '' ? $row['message'] : '-') ?></td>
                        <td><?= e($row['time']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <form method="post" action="clear.php">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <button type="submit" class="btn danger-btn">Clear all entries</button>
        </form>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>