<?php
// Name: Prince Adonu | Student ID: 22481545 | Question 1
declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('22481545', 'Prince Adonu');

// valid score, then a duplicate
var_dump($student->addScore('DCIT 201', 78));   // true
var_dump($student->addScore('DCIT 201', 90));   // false

echo 'Average: ' . $student->getAverage() . PHP_EOL;
echo 'Grade: ' . $student->getGrade('DCIT 201') . PHP_EOL;

// empty name should be rejected
try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}
// 1. another valid score
var_dump($student->addScore('MATH 121', 64));    // true

// 2. score above 100
var_dump($student->addScore('STAT 111', 105));   // false

// 3. badly formatted course code
var_dump($student->addScore('dcit201', 70));     // false

// show the new average and grade
echo 'Average: ' . $student->getAverage() . PHP_EOL;   // 71
echo 'Grade: ' . $student->getGrade('MATH 121') . PHP_EOL;   // C

// 4. $scores is private, so outside access fails
try {
    echo $student->scores;
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}

// 5. $studentId is readonly, so changing it fails
try {
    $student->studentId = '87654321';
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}