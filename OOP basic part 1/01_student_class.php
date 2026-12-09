<?php
// Week 5 – Student Class: properties, constructor, methods, multiple objects
declare(strict_types=1);

function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

class Student
{
    // Constructor property promotion declares AND initialises the properties
    public function __construct(
        private int $id,
        private string $name,
        private string $email
    ) {}

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }

    public function introduce(): string
    {
        return "Hello, my name is {$this->name} (ID {$this->id}).";
    }

    public function display(): string
    {
        return "{$this->id} - {$this->name} - {$this->email}";
    }
}

// One class, many objects: each object holds its own values
$students = [
    new Student(1001, 'Ahmad Zia', 'ahmad.zia@example.com'),
    new Student(1002, 'Sara Rahimi', 'sara.rahimi@example.com'),
    new Student(1003, 'Nasrin Karimi', 'nasrin.karimi@example.com'),
    new Student(1004, 'Mustafa Noori', 'mustafa.noori@example.com'),
];

// Object identity: same values, but still two different objects
$a = new Student(2000, 'Same Person', 'same@example.com');
$b = new Student(2000, 'Same Person', 'same@example.com');
$c = $a;   // objects are handled by reference: $c points to the same object as $a
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Class</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="card">
    <p class="back"><a href="../index.php">← All labs</a></p>
    <h1>Student Class</h1>
    <p class="muted">Class = blueprint, object = instance. Each <code>new Student(...)</code> creates a separate object.</p>

    <h2>Objects created from the class</h2>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th><code>introduce()</code></th></tr>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?= $s->getId() ?></td>
                <td><?= e($s->getName()) ?></td>
                <td><?= e($s->getEmail()) ?></td>
                <td><?= e($s->introduce()) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>display() output</h2>
    <ul><?php foreach ($students as $s): ?><li><?= e($s->display()) ?></li><?php endforeach; ?></ul>

    <h2>Object identity</h2>
    <table>
        <tr><th>Comparison</th><th>Result</th><th>Meaning</th></tr>
        <tr><td><code>$a == $b</code></td><td><?= var_export($a == $b, true) ?></td><td>Same class and equal property values</td></tr>
        <tr><td><code>$a === $b</code></td><td><?= var_export($a === $b, true) ?></td><td>Two separate instances</td></tr>
        <tr><td><code>$a === $c</code></td><td><?= var_export($a === $c, true) ?></td><td>Both variables point to one instance</td></tr>
    </table>
</main>
</body>
</html>
