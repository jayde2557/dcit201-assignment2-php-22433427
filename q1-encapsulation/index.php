<?php
// Jayden Baidoo, 22433427, Q1 (Encapsulation)
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

try {
    new StudentRecord('12345', 'Test Student');
} catch (InvalidArgumentException $exception) {
    echo 'Invalid student ID rejected: ', $exception->getMessage(), PHP_EOL;
}

$emptyRecord = new StudentRecord('12345678', 'Empty Record');
echo 'Average with no scores: ', number_format($emptyRecord->getAverage(), 2), PHP_EOL;

$record = new StudentRecord('22433427', 'Jayden Baidoo');

echo 'Student: ', $record->getName(), ' (', $record->studentId, ')', PHP_EOL;

$courses = [
    'DCIT 201' => 82.5,
    'MATH 121' => 76.0,
    'STAT 111' => 68.5,
];

foreach ($courses as $courseCode => $score) {
    echo $record->addScore($courseCode, $score)
        ? "Added {$courseCode}: {$score}"
        : "Rejected {$courseCode}: {$score}",
        PHP_EOL;
}

echo 'Above 100 rejected: ',
    $record->addScore('PHYS 101', 101.0) ? 'No' : 'Yes',
    PHP_EOL;
echo 'Duplicate course rejected: ',
    $record->addScore('DCIT 201', 90.0) ? 'No' : 'Yes',
    PHP_EOL;
echo 'Bad course code rejected: ',
    $record->addScore('DCIT201', 85.0) ? 'No' : 'Yes',
    PHP_EOL;

echo 'Average: ', number_format($record->getAverage(), 2), PHP_EOL;
echo 'Course count: ', $record->getCourseCount(), PHP_EOL;
echo 'DCIT 201 score: ', $record->getScore('DCIT 201'), PHP_EOL;
echo 'DCIT 201 grade: ', $record->getGrade('DCIT 201'), PHP_EOL;
echo 'MATH 121 grade: ', $record->getGrade('MATH 121'), PHP_EOL;
echo 'STAT 111 grade: ', $record->getGrade('STAT 111'), PHP_EOL;
echo 'Missing course grade: ', $record->getGrade('BIOL 101'), PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $exception) {
    echo 'Empty name rejected: ', $exception->getMessage(), PHP_EOL;
}

try {
    echo $record->scores;
} catch (Error $error) {
    echo 'Private scores rejected: ', $error->getMessage(), PHP_EOL;
}

try {
    $record->studentId = '99999999';
} catch (Error $error) {
    echo 'Readonly student ID rejected: ', $error->getMessage(), PHP_EOL;
}
