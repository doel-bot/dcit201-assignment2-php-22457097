<?php
/**
 * Name: Elizabeth Dogbey
 * Student ID: 22457097
 * Question 1
 */
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(bool $added): string
{
    return $added ? 'added' : 'rejected';
}

$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Record: {$record->studentId} - {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n";

echo "DCIT 201 = 85: " . show($record->addScore('DCIT 201', 85)) . "\n";
echo "MATH 223 = 72.5: " . show($record->addScore('MATH 223', 72.5)) . "\n";
echo "STAT 221 = 64: " . show($record->addScore('STAT 221', 64)) . "\n";
echo "DCIT 203 = 105: " . show($record->addScore('DCIT 203', 105)) . "\n";
echo "DCIT 205 = -1: " . show($record->addScore('DCIT 205', -1)) . "\n";
echo "DCIT 201 again: " . show($record->addScore('DCIT 201', 90)) . "\n";
echo "dcit201 = 50: " . show($record->addScore('dcit201', 50)) . "\n";

echo "Score for DCIT 201: {$record->getScore('DCIT 201')}\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";

foreach (['DCIT 201', 'MATH 223', 'STAT 221', 'UGRC 210'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

try {
    new StudentRecord('1234', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    echo $record->scores['DCIT 201'];
} catch (Error $e) {
    echo "Access \$scores: {$e->getMessage()}\n";
}

try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo "Change \$studentId: {$e->getMessage()}\n";
}