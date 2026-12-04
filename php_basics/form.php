<?php
$pageTitle = 'Registration Form';
require __DIR__ . '/includes/header.php';

// Flash data left by process.php: errors and the previously typed values
$errors = flash_get('errors') ?? [];
$old    = flash_get('old') ?? [];

function field_error(array $errors, string $field): string
{
    if (!isset($errors[$field])) {
        return '';
    }
    return '<p class="field-error" id="' . e($field) . '-error">' . e($errors[$field]) . '</p>';
}
?>

<div class="section-header">
    <p class="subtitle">WEEK 3 · DAY 1</p>
    <h1>Registration Form</h1>
</div>

<div class="php-card form-card">

    <?php if ($errors): ?>
        <div class="alert alert-error" role="alert">
            Please fix <?= count($errors) ?> problem(s) below and submit again.
        </div>
    <?php endif; ?>

    <!-- POST: data is sent in the request body, not in the URL -->
    <form method="post" action="process.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

        <label for="name">Full name *</label>
        <input type="text" id="name" name="name" maxlength="50"
               value="<?= e($old['name'] ?? '') ?>" required>
        <?= field_error($errors, 'name') ?>

        <label for="email">Email *</label>
        <input type="email" id="email" name="email" maxlength="100"
               value="<?= e($old['email'] ?? '') ?>" required>
        <?= field_error($errors, 'email') ?>

        <label for="age">Age *</label>
        <input type="number" id="age" name="age" min="16" max="100"
               value="<?= e($old['age'] ?? '') ?>" required>
        <?= field_error($errors, 'age') ?>

        <label for="course">Course *</label>
        <select id="course" name="course" required>
            <option value="">-- Choose a course --</option>
            <?php foreach (COURSES as $course): ?>
                <option value="<?= e($course) ?>" <?= (($old['course'] ?? '') === $course) ? 'selected' : '' ?>>
                    <?= e($course) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?= field_error($errors, 'course') ?>

        <label for="message">Message (optional, max 300 characters)</label>
        <textarea id="message" name="message" rows="4" maxlength="300"><?= e($old['message'] ?? '') ?></textarea>
        <?= field_error($errors, 'message') ?>

        <button type="submit" class="btn btn-primary">Submit (POST)</button>
    </form>

    <p class="hint">
        Try typing <code>&lt;script&gt;alert(1)&lt;/script&gt;</code> in the message box.
        It will be shown as plain text and never runs.
    </p>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>