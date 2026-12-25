<?php

    require_once "StudentRecord.php";

    $student = new StudentRecord("00000001", "James");

    echo "Student ID: " . $student->studentId;
    echo " | Name: " . $student->getName() . "\n";

    var_dump($student->addScore("MATH 223", 93));
    var_dump($student->addScore("DCIT 201", 95));
    var_dump($student->addScore("DCIT 207", 95));

    var_dump($student->addScore("MATH 122", 101)); 
    var_dump($student->addScore("MATH 223", 97));
    var_dump($student->addScore("dcit 216", 93));

    echo "Average: ".$student->getAverage() . "\n";

    echo "Grades: " . "\n";
    echo "MATH 233: " . $student->getGrade("MATH 223") . "\n";
    echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
    echo "DCIT 207: " . $student->getGrade("DCIT 207") . "\n";
    echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }

    try{
        $student->scores;
    }catch(Error $e){
        echo "Error: " . $e->getMessage() . "\n";
    }
    

    try {
        $student->studentId = "87654321";
    } catch (Error $e) {
        echo "Error: " . $e->getMessage();
    }


?>