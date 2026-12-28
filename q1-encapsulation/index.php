<?php
declare(strict_types=1);

// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation

require_once 'StudentRecord.php';

$student = new StudentRecord("12345678", "John Mensah");

echo "Student Name: " . $student->getName() . PHP_EOL;
echo "Student ID: " . $student->studentId . PHP_EOL;


$result1 = $student->addScore("DCIT 201", 85.0);
$result2 = $student->addScore("MATH 223", 72.0);

echo "Adding DCIT 201: " . ($result1 ? "Accepted" : "Rejected") . PHP_EOL;
echo "Adding MATH 223: " . ($result2 ? "Accepted" : "Rejected") . PHP_EOL;


$result3 = $student->addScore("DCIT 202", 105.0);
$result4 = $student->addScore("DCIT 201", 90.0);
$result5 = $student->addScore("dcit 203", 65.0);

echo "Score above 100: " . ($result3 ? "Accepted" : "Rejected") . PHP_EOL;
echo "Duplicate course: " . ($result4 ? "Accepted" : "Rejected") . PHP_EOL;
echo "Bad course format: " . ($result5 ? "Accepted" : "Rejected") . PHP_EOL;


echo "Number of Courses: " . $student->getCourseCount() . PHP_EOL;
echo "Average Score: " . $student->getAverage() . PHP_EOL;



echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . PHP_EOL;
echo "MATH 223 Grade: " . $student->getGrade("MATH 223") . PHP_EOL;
echo "DCIT 205 Grade: " . $student->getGrade("DCIT 205") . PHP_EOL;


echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . PHP_EOL;
echo "MATH 223 Score: " . $student->getScore("MATH 223") . PHP_EOL;


$student->setName("  Ama Mensah  ");

echo "Updated Student Name: " . $student->getName() . PHP_EOL;


try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . PHP_EOL;
}


try {
    echo $student->scores;
} catch (Error $e) {
    echo "Private scores protected: " . $e->getMessage() . PHP_EOL;
}


try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Student ID cannot be changed: " . $e->getMessage() . PHP_EOL;
}

try {
    $invalidStudent = new StudentRecord("1234", "Peter Mensah");
} catch (InvalidArgumentException $e) {
    echo "Invalid student ID rejected: " . $e->getMessage() . PHP_EOL;
}


$emptyStudent = new StudentRecord("87654321", "Peter Mensah");

echo "Average with no scores: " . $emptyStudent->getAverage() . PHP_EOL;