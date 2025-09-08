<?php

require_once("./vendor/autoload.php");

use \App\Student;
use App\Tutor;
use App\person;

$student1 = new Student("Oleg", 20,[2,2,2,3,4,5,6,1]);
print($student1->name);
print($student1->getAge());
$student1->live("women");
//$student1->addMark(5)->addMark(2)->addMark(0)->avgMark();
//print_r($student1->marks);
//print($student1->addMark(5)->addMark(2)->addMark(0)->avgMark());
//print($student1->study());

//$tutor= new Tutor("Aleg", 20,[4,5,1], "P-11");
//print($tutor->group);
//$tutor->study();
