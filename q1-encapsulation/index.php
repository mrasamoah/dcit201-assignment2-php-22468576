
<?php
declare(strict_types=1);
//Asamoah Kingsley Ofosu 22468576 question 1
require_once "StudentRecord.php";

try {

    //Method to Create a student record
    $student = new StudentRecord("22468576", "Kingsley Asamoah");

    echo "Student ID: " . $student->studentId . "<br>";
    echo "Student Name: " . $student->getName() . "<br><br>";

    //Method to Add valid scores
    echo "Adding Scores:<br>";

    var_dump($student->addScore("DCIT 201", 85));
    echo "<br>";

    var_dump($student->addScore("DCIT 202", 76));
    echo "<br>";

    var_dump($student->addScore("MATH 221", 68));
    echo "<br><br>";

    //Method to Test invalid scores
    echo "Testing Invalid Entries:<br>";

    var_dump($student->addScore("DCIT 203", 105));
    echo " - Score above 100<br>";

    var_dump($student->addScore("DCIT 201", 90));
    echo " - Duplicate course<br>";

    var_dump($student->addScore("DCIT201", 80));
    echo " - Bad course code<br><br>";

    //Method to Display average
    echo "Average Score: " . $student->getAverage() . "<br>";

    //Method to Display course count
    echo "Number of Courses: " . $student->getCourseCount() . "<br><br>";

    //Method to Display grades
    echo "Grades:<br>";
    echo "DCIT 201: " . $student->getGrade("DCIT 201") . "<br>";
    echo "DCIT 202: " . $student->getGrade("DCIT 202") . "<br>";
    echo "MATH 221: " . $student->getGrade("MATH 221") . "<br>";
    echo "DCIT 205: " . $student->getGrade("DCIT 205") . "<br><br>";

    //Method to Test empty name
    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Empty Name Error: " . $e->getMessage() . "<br>";
    }

    //Method to Test accessing private scores
    try {
        var_dump($student->scores);
    } catch (Error $e) {
        echo "Private Scores Error: " . $e->getMessage() . "<br>";
    }

    //Method to Test changing readonly student ID
    try {
        $student->studentId = "12345678";
    } catch (Error $e) {
        echo "Readonly ID Error: " . $e->getMessage() . "<br>";
    }

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage();
}
