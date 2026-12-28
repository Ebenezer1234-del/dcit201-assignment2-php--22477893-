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
### Question 2: Inheritance – Campus Shop Products

**How to Run**

cd q2-inheritance
php index.php
```text
[
Program Output

=== Product summaries ===
Jasmine Rice 5kg (FD-001) -GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) -GHS 15.50 | Expires: 2026-12-20
Bluetooth Speaker (EL-001) -GHS 250.00 | Warranty: 12 months

Smartphone Pro (PH-001) -GHS 1200.00 | Warranty: 24 months | Storage Capacity: 128 GB

=== Expiry check (Today's date is 2027-01-04) ===

Jasmine Rice expired? false
Fresh Milk expired? true

=== Discount on the phone ===
Smartphone Pro (PH-001) -GHS 1080.00 | Warranty: 24 months | Storage Capacity: 128 GB

=== Inheritance checks ===
Is SmartPhone a Product? true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product]
```
### Explanation

Why can SmartPhone access $this->name but not $this->sku?

[SmartPhone can access  $this->name but not $this->sku because $this->name is a protected property meaning it can be used by the class that declared it and by classes that extend it.
On the other side, $this->sku is a private field which means that it can not be accessed outside the class that declared it and it's subclasses.]
### Why does overriding getSku() in FoodItem produce an error?

[ERROR:Fatal error: Cannot override final method Product::getsku()
**Explanation**
The error appears because getSku() is declared final in the Product class meaning subclasses cannot change the implementation.I tried  adding a getSku() method to FoodItem, and PHP refused to allow it.]


### Question 3: Polymorphism – Checkout Payment Methods
How to Run

cd q3-polymorphism
php index.php

Program Output

[
=== Checkout for GHS 200 ===
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00

Amount: GHS 200.00 | Method: Card ending in 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

=== Invalid mobile money number ===
Rejected: Mobile money number must be 10 digits starting with 0.
]

**Explanation**

How does checkout() produce different results for different payment objects without changing its code?

[The `checkout()` function gives different results because each payment class implements the methods in the `PaymentMethod` interface differently. When an object is passed to the function, PHP calls the `getName()` and `getFee()` methods belonging to that particular object. For example, MobileMoney charges 1%, CardPayment charges 2.5%, CashPayment charges no fee, while BankTransfer charges a fixed fee of GHS 3.50.]

What would you add to support a gift voucher, and what would you leave unchanged?

[To support a new payment method such as a gift voucher, I would create a new `GiftVoucher` class that implements the `PaymentMethod` interface. I would then define its own `getName()` and `getFee()` methods and add an instance of the class to the payment methods array. I would not need to modify the existing `checkout()` function because it already accepts any payment object that follows the `PaymentMethod` interface.]
