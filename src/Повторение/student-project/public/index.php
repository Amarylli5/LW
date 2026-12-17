<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use StudentLib\Student;

$student = new Student('Анна', 'Иванова');

$student->addGrade(5);
$student->addGrade(4);
$student->addGrade(5);
$student->addGrade(3);

echo 'Студент: ' . $student->getFirstName() . ' ' . $student->getLastName() . PHP_EOL;
echo 'Оценки: ' . implode(', ', $student->getGrades()) . PHP_EOL;
echo 'Средний балл: ' . round($student->getAverage(), 2) . PHP_EOL;