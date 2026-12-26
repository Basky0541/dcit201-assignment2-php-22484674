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
## AI Usage Declaration

I used Microsoft Copilot to explain PHP concepts,
assist with debugging, correct code errors, and guide
the testing process.

## GitHub Repository

Repository link: To be added.
