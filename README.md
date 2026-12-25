# dcit201-assignment2-php--22492531-

--------------------
Output of Question 1
--------------------
Student ID: 00000001 | Name: James
bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Average: 94.33
Grades: 
MATH 233: A
DCIT 201: A
DCIT 207: A
DCIT 203: N/A
Error: Name cannot be empty.
Error: Cannot access private property StudentRecord::$scores
Error: Cannot modify readonly property StudentRecord::$studentId
---------------------
Answer to Question 1
---------------------
Readonly prevents a variable or property from being changed once it has been assigned an initial value while private prevents a variable or property froom being accessed from outside its class.
$studentId is readonly because a user has only one unique ID and its public becuase it should be visible to other classes. Scores is private because it should not be accessed or modified from outside the class.
--------------------
Output of Question 2
--------------------

