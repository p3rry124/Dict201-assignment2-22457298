<?php
declare(strict_types=1);
// Name:Perry | Student ID:22457298|

require_once 'StudentRecord.php';

$student = new StudentRecord("12345678", "  Kwame Mensah  ");
echo "Student: " . $student->getName() . " (" . $student->studentId . ")\n\n";

echo "--- Adding valid scores ---\n";
var_dump($student->addScore("DCIT 201", 78.5));
var_dump($student->addScore("DCIT 205", 91));
var_dump($student->addScore("MATH 223", 52));
var_dump($student->addScore("UGRC 210", 44));

echo "\n--- Cases that should be rejected ---\n";
echo "Score above 100: ";
var_dump($student->addScore("DCIT 207", 105));
echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 60));
echo "Bad course code (dcit201): ";
var_dump($student->addScore("dcit201", 60));

echo "\n--- Average and grades ---\n";
echo "Courses: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n";
foreach (["DCIT 201", "DCIT 205", "MATH 223", "UGRC 210", "PHYS 101"] as $code) {
    echo "$code => score: " . ($student->getScore($code) ?? "none")
        . ", grade: " . $student->getGrade($code) . "\n";
}

echo "\n--- Empty name is rejected ---\n";
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

echo "\n--- Invalid ID is rejected ---\n";
try {
    new StudentRecord("123", "Ama");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

echo "\n--- \$scores is private ---\n";
try {
    echo $student->scores;
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

echo "\n--- \$studentId is readonly ---\n";
try {
    $student->studentId = "99999999";
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}
