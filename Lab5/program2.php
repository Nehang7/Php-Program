<?php
// Constant for College/University name
define("COLLEGE_NAME", "ABC Institute of Technology");

// Variables for student details
$studentName = "Vaidik Pandya";
$enrollmentNo = "2025CSE123";
$semester = "Previous Semester (Sem-2)";

// Variables for subjects and marks
$subject1 = "Mathematics";
$subject2 = "Programming in C";
$subject3 = "Data Structures";
$subject4 = "Database Management";
$subject5 = "Digital Logic";

// Marks obtained
$marks1 = 85;
$marks2 = 90;
$marks3 = 78;
$marks4 = 88;
$marks5 = 80;

// Total marks calculation
$total = $marks1 + $marks2 + $marks3 + $marks4 + $marks5;
$percentage = $total / 5;

// Grade calculation
if ($percentage >= 90) {
    $grade = "A+";
} elseif ($percentage >= 75) {
    $grade = "A";
} elseif ($percentage >= 60) {
    $grade = "B";
} elseif ($percentage >= 50) {
    $grade = "C";
} else {
    $grade = "Fail";
}

// Output Result
echo "<h2>" . COLLEGE_NAME . "</h2>";
echo "<h3>Previous Semester Result</h3>";
echo "Student Name: $studentName <br>";
echo "Enrollment No: $enrollmentNo <br>";
echo "Semester: $semester <br><br>";

echo "<b>Marks Obtained:</b><br>";
echo "$subject1: $marks1 <br>";
echo "$subject2: $marks2 <br>";
echo "$subject3: $marks3 <br>";
echo "$subject4: $marks4 <br>";
echo "$subject5: $marks5 <br><br>";

echo "Total Marks: $total / 500 <br>";
echo "Percentage: $percentage% <br>";
echo "Grade: $grade <br>";
?>
