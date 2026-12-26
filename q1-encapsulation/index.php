<?php
declare(strict_types=1);

/*
Name: Basky Somaila
Student ID: 22484674
Question 1: Encapsulation
*/

require_once __DIR__ . '/StudentRecord.php';
$record = new StudentRecord("22484674", "Basky Somaila");

echo "=== STUDENT ACADEMIC RECORD ===\n";
echo "Student ID: " . $record->studentId . "\n";
echo "Student Name: " . $record->getName() . "\n";
echo "\n=== COURSE SCORES ===\n";

echo "DCIT 201 (85): ";
var_export($record->addScore("DCIT 201", 85.0));

echo "\nDCIT 203 (78): ";
var_export($record->addScore("DCIT 203", 78.0));

echo "\nDCIT 205 (110): ";
var_export($record->addScore("DCIT 205", 110.0));

echo "\nDuplicate DCIT 201: ";
var_export($record->addScore("DCIT 201", 90.0));

echo "\nInvalid course DCIT201: ";
var_export($record->addScore("DCIT201", 75.0));

echo "\n";
echo "\n=== STUDENT RESULTS ===\n";

echo "Total Courses: " . $record->getCourseCount() . "\n";

echo "Average Score: " . number_format($record->getAverage(), 2) . "\n";

echo "DCIT 201 Grade: " . $record->getGrade("DCIT 201") . "\n";

echo "DCIT 203 Grade: " . $record->getGrade("DCIT 203") . "\n";

echo "DCIT 205 Grade: " . $record->getGrade("DCIT 205") . "\n";
echo "\n=== EXCEPTION TESTS ===\n";

// Test 1: Empty name
try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty Name Rejected: " . $e->getMessage() . "\n";
}

// Test 2: Access private scores
try {
    $scores = $record->scores;
} catch (Error $e) {
    echo "Private Scores Protected: " . $e->getMessage() . "\n";
}

// Test 3: Modify readonly student ID
try {
    $record->studentId = "12345678";
} catch (Error $e) {
    echo "Readonly Student ID Protected: " . $e->getMessage() . "\n";
}