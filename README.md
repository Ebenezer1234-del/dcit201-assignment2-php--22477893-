# dcit201-assignment2-php--22477893-
DCIT 201 Assignment 2-php OOP Principles
# DCIT 201 – Assignment 2: Object-Oriented Programming in PHP

## Student Information

- **Full Name:** [Ebenezer Laryea Quaye]
- **Student ID:** [22477893]
- **Course:** DCIT 201 – Programming I
- **Assignment:** Assignment 2 – OOP Principles in PHP
- **GitHub Repository:** [git@github.com:Ebenezer1234-del/dcit201-assignment2-php--22477893-.git]

---

## Question 1: Encapsulation – Student Academic Record

### How to Run
```bash
cd q1-encapsulation
php index.php
```

### Program Output
```text
[
Name: Ama Mensah
Student ID: 22477893

=== Adding scores ===

DCIT 201 (85): true
DCIT 202 (72.5): true
MATH 101 (58): true

DCIT 203 (101, above 100): false
DCIT 201 again (duplicate): false
dcit204 (bad code format): false

=== Summary ===
Courses added: 3

Average: 71.83
DCIT 201 grade: A
DCIT 202 grade: B
MATH 101 grade: D+
DCIT 999 grade: N/A

=== Protection ===
Empty name rejected: Name cannot be empty.
Reading scores rejected: Cannot access private property StudentRecord::$scores
Changing student ID rejected: Cannot modify readonly property StudentRecord::$studentId]
```

### Explanation
**Difference between private and readonly:**

Private is an access modofier that enables fields and methods to be only accessible within the class that created it but not outside the class, for example the variable '$name' in the StudentRecord class whereas the readonly allows a property to be set once; thus it doesn't allow reassignment, for example, the StudentId variable in the studentRecord class.Once it is set, It can never be reassigned.

**Why is studentId public and readonly while scores is private?**

studentId is public and readonly because it is required to be accessed in another class but not meant to be changed once set. Also, scores is private in order not to provide direct access to the score field outside the class, so that no student can manually alter their score outside the class. 

---

