# DCIT 201 Assignment 2 - PHP

## Student Information

Name: Basky Somaila
Student ID: 22484674
Course: DCIT 201 - Programming I
University: University of Ghana
Academic Year: 2026/2027

## Assignment Description

This assignment demonstrates four principles of Object-Oriented Programming using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

## Question 1: Encapsulation

### Description

The StudentRecord class manages student academic records.

It validates student IDs, protects student information,
stores course scores, calculates averages, and assigns grades.

### How to Run

Open the terminal and enter:

cd q1-encapsulation

php index.php

### Difference Between Private and Readonly

Private restricts access to a property from outside its class.

Readonly prevents a property from being modified after initialization.

The studentId property is public and readonly because
the student ID should be accessible but cannot be changed.

The scores property is private because scores must only
be added through validated methods.
### Program Output

```text
=== STUDENT ACADEMIC RECORD ===
Student ID: 22484674
Student Name: Basky Somaila

=== COURSE SCORES ===
DCIT 201 (85): true
DCIT 203 (78): true
DCIT 205 (110): false
Duplicate DCIT 201: false
Invalid course DCIT201: false

=== STUDENT RESULTS ===
Total Courses: 2
Average Score: 81.50
DCIT 201 Grade: A
DCIT 203 Grade: B+
DCIT 205 Grade: N/A

=== EXCEPTION TESTS ===
Empty Name Rejected: Name cannot be empty.
Private Scores Protected: Cannot access private property StudentRecord::$scores
Readonly Student ID Protected: Cannot modify readonly property StudentRecord::$studentId
```
## Question 2: Inheritance

### Description
This question demonstrates inheritance using four classes:
Product, FoodItem, ElectronicItem, and SmartPhone.

### How to Run
cd q2-inheritance
php index.php

### Explanation
SmartPhone can access $this->name because name is protected
in the Product class.

SmartPhone cannot directly access $this->sku because sku
is private to the Product class.

The getSku() method is final, meaning subclasses cannot
override it.

### Testing Results
- Four product summaries displayed successfully.
- Expired food correctly identified.
- Unexpired food correctly identified.
- Smartphone discount reduced GHS 2,500 to GHS 2,250.
- SmartPhone instanceof Product returned true.
- Direct parent class returned ElectronicItem.
### Program Output

```text
=== CAMPUS SHOP PRODUCTS ===

=== PRODUCT SUMMARIES ===
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-01-01
Fresh Milk (FD-002) - GHS 35.00 | Expiry Date: 2027-06-30
Bluetooth Speaker (EL-001) - GHS 500.00 | Warranty: 12 months
Samsung Galaxy A15 (PH-001) - GHS 2,500.00 | Warranty: 12 months | Storage: 128GB

=== EXPIRY CHECKS ===
Rice expired: true
Milk expired: false

=== SMARTPHONE DISCOUNT ===
Before Discount: Samsung Galaxy A15 (PH-001) - GHS 2,500.00 | Warranty: 12 months | Storage: 128GB
After Discount: Samsung Galaxy A15 (PH-001) - GHS 2,250.00 | Warranty: 12 months | Storage: 128GB

=== INHERITANCE TESTS ===
SmartPhone is a Product: true
Direct Parent Class: ElectronicItem
```
### Final Method Override Test

To test the final keyword, I temporarily added a
getSku() method inside the SmartPhone class.

When I ran the program, PHP displayed this error:

```text
Fatal error: Cannot override final method Product::getSku()
in SmartPhone.php on line 34
```

### Explanation

The getSku() method is declared final in the Product class.

This means subclasses such as ElectronicItem and SmartPhone
can inherit and use the method but cannot override it.

PHP therefore produced a fatal error when SmartPhone
attempted to redefine getSku().

After completing the test, I removed the temporary
method and confirmed that the program worked correctly.
## Question 3: Polymorphism

### Description

This question demonstrates polymorphism using a PaymentMethod
interface and four payment classes:

1. MobileMoney
2. CardPayment
3. CashPayment
4. BankTransfer

### How to Run

cd q3-polymorphism
php index.php

### Explanation

The checkout() function accepts any object implementing
the PaymentMethod interface.

Each payment class implements getName() and getFee()
differently.

Therefore, checkout() produces different results
without changing its code or checking the object's class.

To support a new payment type such as GiftVoucher,
I would create a new class implementing PaymentMethod
and provide its getName() and getFee() methods.

I would not need to modify the checkout() function.

### Testing Results

Mobile Money Fee: GHS 2.00
Card Payment Fee: GHS 5.00
Cash Payment Fee: GHS 0.00
Bank Transfer Fee: GHS 3.50

Total Transaction Fees: GHS 10.50

Invalid mobile money phone number was successfully rejected.
### Program Output

```text
=== CHECKOUT PAYMENT TEST ===
Payment Method: MTN Mobile Money
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00
------------------------
Payment Method: Card ending in 5678
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00
------------------------
Payment Method: Cash Payment
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00
------------------------
Payment Method: Bank Transfer - GCB Bank
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50
------------------------
Total Fees: GHS 10.50

=== INVALID PHONE TEST ===
Invalid Phone Rejected: Phone number must be 10 digits and start with 0.
```

## Question 4: Abstraction

### Description

This question demonstrates abstraction by exporting student
lab scores into CSV and Markdown formats.

The program uses:
- Exportable interface
- Timestampable trait
- ReportExporter abstract class
- CsvExporter class
- MarkdownExporter class

### How to Run

cd q4-abstraction
php index.php

### Explanation

The export() method is final because it controls the
report-generation process and should not be overridden
by subclasses.

The formatHeader() and formatRow() methods are abstract
because CSV and Markdown require different formatting.

The Exportable interface defines the methods that
exporters must implement.

The ReportExporter abstract class provides the common
report-generation process.

The Timestampable trait provides reusable functionality
for adding generation dates to reports.

### Testing Results

- Three student records exported successfully.
- CSV report generated.
- Markdown report generated.
- Total Records: 3
- Generation Date: 2026-12-26
- Both report files saved successfully.
- Abstract class instantiation correctly rejected.

### Generated Files

q4-abstraction/output/student_scores.csv

q4-abstraction/output/student_scores.md
### Program Output

```text
=== REPORT EXPORT TEST ===

=== CSV REPORT ===
StudentID,Course,Score
22484674,DCIT 201,85
22484675,DCIT 203,78
22484676,DCIT 205,90
Total Records: 3
Generated on 2026-12-26

=== MARKDOWN REPORT ===
# Student Lab Scores

| StudentID | Course | Score |
| --- | --- | --- |
| 22484674 | DCIT 201 | 85 |
| 22484675 | DCIT 203 | 78 |
| 22484676 | DCIT 205 | 90 |
Total Records: 3
Generated on 2026-12-26

=== SAVED FILES ===
q4-abstraction/output/student_scores.csv
q4-abstraction/output/student_scores.md

=== ABSTRACT CLASS TEST ===
Abstract Class Rejected: Cannot instantiate abstract class ReportExporter
```
## AI Usage Declaration

I used Microsoft Copilot to explain PHP concepts
the testing process.

## GitHub Repository

[Repository link: To be added.](https://github.com/Basky0541/dcit201-assignment2-php-22484674.git)
