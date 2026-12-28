<?php
// Name: Kojo Adofo Boateng | Student ID:22456069 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, mixed $value): void
{
    echo $label . ': ' . var_export($value, true) . PHP_EOL;
}

$record = new StudentRecord('12345678', '  Ama Mensah  ');
show('Name (trimmed)', $record->getName());
show('Average with no scores', $record->getAverage());

show('Add DCIT 201 = 85', $record->addScore('DCIT 201', 85));
show('Add DCIT 203 = 72.5', $record->addScore('DCIT 203', 72.5));
show('Add MATH 223 = 44', $record->addScore('MATH 223', 44));

show('Add score above 100', $record->addScore('DCIT 205', 101));
show('Add score below 0', $record->addScore('DCIT 205', -1));
show('Add duplicate course', $record->addScore('DCIT 201', 90));
show('Add bad code dcit201', $record->addScore('dcit201', 60));

show('Score DCIT 201', $record->getScore('DCIT 201'));
show('Course count', $record->getCourseCount());
show('Average', $record->getAverage());
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    show("Grade $code", $record->getGrade($code));
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Rejected: ' . $e->getMessage() . PHP_EOL;
}
try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo 'Rejected: ' . $e->getMessage() . PHP_EOL;
}
try {
    echo count($record->scores);
} catch (Error $e) {
    echo 'Blocked: ' . $e->getMessage() . PHP_EOL;
}
try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo 'Blocked: ' . $e->getMessage() . PHP_EOL;
}
