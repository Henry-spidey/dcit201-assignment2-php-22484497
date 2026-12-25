<?php
// Name: Henry Obeng Junior
// Student ID: 22484497
// Question: Q1 - Encapsulation (Student Academic Record)

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, mixed $value): void
{
    if (is_bool($value)) {
        $value = $value ? 'true' : 'false';
    }
    echo $label . ' -> ' . ($value ?? 'null') . PHP_EOL;
}

$record = new StudentRecord('20250001', '  Ama Mensah  ');
echo "--- Record created ---\n";
show('Student ID', $record->studentId);
show('Name (trimmed)', $record->getName());

echo "\n--- Valid scores ---\n";
show("addScore('DCIT 201', 85)", $record->addScore('DCIT 201', 85));
show("addScore('DCIT 203', 72.5)", $record->addScore('DCIT 203', 72.5));
show("addScore('DCIT 207', 58)", $record->addScore('DCIT 207', 58));
show("addScore('STAT 112', 44)", $record->addScore('STAT 112', 44));

echo "\n--- Rejected scores ---\n";
show("addScore('DCIT 211', 105) above 100", $record->addScore('DCIT 211', 105));
show("addScore('DCIT 211', -5) below 0", $record->addScore('DCIT 211', -5));
show("addScore('DCIT 201', 90) duplicate", $record->addScore('DCIT 201', 90));
show("addScore('dcit201', 70) bad code", $record->addScore('dcit201', 70));

echo "\n--- Average and grades ---\n";
show('Courses', $record->getCourseCount());
show('Average', number_format($record->getAverage(), 2));
foreach (['DCIT 201', 'DCIT 203', 'DCIT 207', 'STAT 112', 'DCIT 211'] as $code) {
    show("Grade for $code", $record->getGrade($code));
}

echo "\n--- Encapsulation checks ---\n";
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    echo $record->scores;
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    new StudentRecord('123', 'Bad Id');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
