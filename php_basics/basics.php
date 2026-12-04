<?php
$pageTitle = 'Basics';
require __DIR__ . '/includes/header.php';

/* ---------- $_GET: values come from the URL (?name=Ravi&n=7) ---------- */
$visitor = clean_text($_GET['name'] ?? '');
if ($visitor === '') {
    $visitor = 'Guest';
}
$tableSize = filter_var($_GET['n'] ?? 5, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 12, 'default' => 5],
]);

/* ---------- 1. VARIABLES ---------- */
$company  = 'Cynaris Solutions';
$weeks    = 3;
$progress = 62.5;
$isIntern = true;

/* ---------- 2. ARRAYS ---------- */
$skills = ['HTML', 'CSS', 'JavaScript', 'PHP'];                 // indexed
$intern = [                                                     // associative
    'name'     => 'Monisha',
    'role'     => 'Full Stack Developer Intern',
    'location' => 'Bengaluru',
];
$scores = [                                                     // multidimensional
    ['subject' => 'HTML',       'score' => 92],
    ['subject' => 'CSS',        'score' => 81],
    ['subject' => 'JavaScript', 'score' => 68],
    ['subject' => 'PHP',        'score' => 45],
];

/* ---------- 4. CONDITIONALS ---------- */
$hour = (int) date('G');
if ($hour < 12) {
    $greeting = 'Good morning';
} elseif ($hour < 17) {
    $greeting = 'Good afternoon';
} else {
    $greeting = 'Good evening';
}

$today = date('l');
switch ($today) {
    case 'Saturday':
    case 'Sunday':
        $dayType = 'Weekend: time to revise!';
        break;
    default:
        $dayType = 'Weekday: internship tasks today.';
}

$status = $isIntern ? 'Active intern' : 'Not an intern';
$nickname = $_GET['nick'] ?? 'No nickname given';   // null coalescing
?>

<div class="section-header">
    <p class="subtitle">WEEK 3 · DAY 1</p>
    <h1>PHP Basics</h1>
</div>

<div class="php-grid">

    <!-- $_GET demo -->
    <div class="php-card">
        <h2>$_GET demo</h2>
        <p><?= e($greeting) ?>, <strong><?= e($visitor) ?></strong>!</p>

        <form method="get" action="basics.php" class="inline-form">
            <label for="name">Your name</label>
            <input type="text" id="name" name="name" maxlength="30"
                   value="<?= $visitor === 'Guest' ? '' : e($visitor) ?>" placeholder="Type a name">

            <label for="n">Table size (1 to 12)</label>
            <input type="number" id="n" name="n" min="1" max="12" value="<?= (int) $tableSize ?>">

            <button type="submit" class="btn btn-primary">Update (GET)</button>
        </form>
        <p class="hint">Look at the address bar: the values are visible in the URL.</p>
    </div>

    <!-- 1. Variables -->
    <div class="php-card">
        <h2>1. Variables</h2>
        <ul>
            <li>$company = <?= e($company) ?> (<?= gettype($company) ?>)</li>
            <li>$weeks = <?= $weeks ?> (<?= gettype($weeks) ?>)</li>
            <li>$progress = <?= $progress ?> (<?= gettype($progress) ?>)</li>
            <li>$isIntern = <?= $isIntern ? 'true' : 'false' ?> (<?= gettype($isIntern) ?>)</li>
            <li>Progress as text: <?= number_format($progress, 1) ?>% of the course</li>
        </ul>
    </div>

    <!-- 2. Arrays -->
    <div class="php-card">
        <h2>2. Arrays</h2>
        <p><strong>Indexed:</strong> <?= e(implode(', ', $skills)) ?> (<?= count($skills) ?> items)</p>
        <p><strong>Associative:</strong></p>
        <ul>
            <?php foreach ($intern as $key => $value): ?>
                <li><?= e(ucfirst($key)) ?>: <?= e($value) ?></li>
            <?php endforeach; ?>
        </ul>
        <p><strong>First skill:</strong> <?= e($skills[0]) ?> · <strong>Last:</strong> <?= e(end($skills)) ?></p>
    </div>

    <!-- 3. Loops -->
    <div class="php-card">
        <h2>3. Loops</h2>

        <p><strong>for</strong> (1 to 5):</p>
        <p>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <span class="chip"><?= $i ?></span>
            <?php endfor; ?>
        </p>

        <p><strong>foreach</strong> with index:</p>
        <ol>
            <?php foreach ($skills as $index => $skill): ?>
                <li>#<?= $index ?> → <?= e($skill) ?></li>
            <?php endforeach; ?>
        </ol>

        <p><strong>while</strong> (countdown):</p>
        <p>
            <?php
            $count = 3;
            while ($count > 0) {
                echo '<span class="chip">' . $count . '</span>';
                $count--;
            }
            echo '<span class="chip">Go!</span>';
            ?>
        </p>

        <p><strong>Multiplication table of <?= (int) $tableSize ?></strong> (from $_GET):</p>
        <pre class="output"><?php
        for ($i = 1; $i <= 10; $i++) {
            echo e("$tableSize x $i = " . ($tableSize * $i)) . "\n";
        }
        ?></pre>
    </div>

    <!-- 4. Conditionals -->
    <div class="php-card">
        <h2>4. Conditionals</h2>
        <ul>
            <li><strong>if / elseif / else:</strong> <?= e($greeting) ?> (hour: <?= $hour ?>)</li>
            <li><strong>switch:</strong> Today is <?= e($today) ?>. <?= e($dayType) ?></li>
            <li><strong>Ternary:</strong> <?= e($status) ?></li>
            <li><strong>Null coalescing (??):</strong> <?= e($nickname) ?></li>
        </ul>

        <table class="php-table">
            <thead>
                <tr><th>Subject</th><th>Score</th><th>Grade</th></tr>
            </thead>
            <tbody>
                <?php foreach ($scores as $row): ?>
                    <tr>
                        <td><?= e($row['subject']) ?></td>
                        <td><?= (int) $row['score'] ?></td>
                        <td><?= e(grade_for($row['score'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>