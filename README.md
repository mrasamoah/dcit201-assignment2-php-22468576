# DCIT 201 Assignment 2 – PHP OOP

## Student Information

- **Full Name:** Asamoah Kingsley Ofosu
- **Student ID:** 22468576
- **Repository:** https://github.com/mrasamoah/dcit201-assignment2-php-22468576
- **Language:** PHP
- **Assignment:** DCIT 201 – Object-Oriented Programming

---

# Project Structure

The assignment is divided into four questions:

1. `q1-encapsulation` – Encapsulation
2. `q2-inheritance` – Inheritance
3. `q3-polymorphism` – Polymorphism
4. `q4-abstraction` – Abstraction

Each question has its own PHP files and an `index.php` file for testing.

---

# Question 1: Encapsulation (Student Academic Record)

## How to Run

Open the terminal inside the `q1-encapsulation` folder and run:

```bash
php index.php
```

## Program Output

Student ID: 22468576<br>Student Name: Kingsley Asamoah<br><br>Adding Scores:<br>bool(true)
<br>bool(true)
<br>bool(true)
<br><br>Testing Invalid Entries:<br>bool(false)
 - Score above 100<br>bool(false)
 - Duplicate course<br>bool(false)
 - Bad course code<br><br>Average Score: 76.33<br>Number of Courses: 3<br><br>Grades:<br>DCIT 201: A<br>DCIT 202: B+<br>MATH 221: C+<br>DCIT 205: N/A<br><br>Empty Name Error: Name cannot be empty.<br>Private Scores Error: Cannot access private property StudentRecord::$scores<br>Readonly ID Error: Cannot modify readonly property StudentRecord::$studentId<br>

## Explanation: Private vs Readonly

`private` controls access to a property. A private property can only be accessed directly inside the class where it is declared.

`readonly` means that a property can only be initialized once and cannot be reassigned afterwards.

The `$studentId` property is public and readonly because the student ID should be accessible from outside the class but must not change after the record has been created.

The `$scores` property is private because scores should not be accessed or modified directly from outside the class. They should only be managed through methods that validate the scores before adding them.

This protects the data and maintains the integrity of the student academic record.

---

# Question 2: Inheritance (Campus Shop Products)

## How to Run

Open the terminal inside the `q2-inhertance` folder and run:

```bash
php index.php
```

## Program Output

```text
PRODUCT SUMMARIES

Gino Rice 5kg (FD-001) - GHS 120.00 - Expiry Date: 2026-01-15
Milk Can (FD-002) - GHS 85.00 - Expiry Date: 2027-06-30
Samsung airconditioner (EL-001) - GHS 2,500.00 - Warranty: 24 months
Iphone 12 (SP-001) - GHS 3,500.00 - Warranty: 12 months - Storage: 256GB

EXPIRY CHECK

bool(true)
- Gino Rice
bool(false)
- Milk Can

PHONE DISCOUNT

Iphone 12 (SP-001) - GHS 3,150.00 - Warranty: 12 months - Storage: 256GB

INHERITANCE TEST

bool(true)

Parent class: ElectronicItem

bool(true)
```

## Explanation: Why SmartPhone Can Use $this->name but Not $this->sku

SmartPhone can access `$this->name` because the property is declared with an access level that allows the child class to access it, such as protected or public.

However, SmartPhone cannot directly access `$this->sku` because the property is private in its parent class.

Private properties are only directly accessible within the class where they are declared.

This demonstrates how access modifiers control inheritance and data accessibility.

## Overriding getSku()

When I attempted to override `getSku()` inside the FoodItem class, PHP produced an error because the original `getSku()` method was declared as final in the parent class.

**Error produced:**

Fatal error: strict_types declaration must be the very first statement in the script in C:\Users\User\Desktop\dcit-201-assignment2-php-22468576\q2-inhertance\FoodItem.php on line 3

A final method cannot be overridden by a child class. This protects the original implementation and ensures that subclasses use the same method implementation.

---

# Question 3: Polymorphism (Checkout Payment Methods)

## How to Run

Open the terminal inside the `q3-polymorphism` folder and run:

```bash
php index.php
```

## Program Output

```text
CHECKOUT PAYMENTS

Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00

Amount: GHS 200.00 | Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00

Amount: GHS 200.00 | Method: Cash Payment | Fee: GHS 0.00 | Total: GHS 200.00

Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

TOTAL FEES: GHS 10.50

INVALID PHONE NUMBER TEST

Rejected: Invalid mobile money phone number.
```

## Explanation: Polymorphism

The checkout() function produces different results for different payment objects even though its code does not change.

This is possible because all payment classes implement the PaymentMethod interface.

Each class provides its own implementation of getName() and getFee().

For example:

- MobileMoney charges a 1% fee.
- CardPayment charges a 2.5% fee.
- CashPayment has no fee.
- BankTransfer charges a flat GHS 3.50.

The checkout() function accepts any object implementing PaymentMethod and calls its methods without checking the specific class.

To support a new payment type such as a gift voucher, I would create a new GiftVoucher class that implements PaymentMethod and provides its own getName() and getFee() methods.

I would not need to modify the existing checkout() function or the other payment classes.

This makes the program flexible, reusable and easier to maintain.

---

# Question 4: Abstraction (Report Exporters)

## How to Run

Open the terminal inside the `q4-abstraction` folder and run:

```bash
php index.php
```

## Program Output

### CSV Report

```text
CSV REPORT

Student,Course,Score
"Kingsley","DCIT 201","85"
"Edwin","DCIT 201","78"
"Michael","DCIT 201","92"

Records: 3
Generated on 2026-12-28
```

### Markdown Report

```text
MARKDOWN REPORT

# Student Lab Scores

| Student | Course | Score |
| Kingsley | DCIT 201 | 85 |
| Edwin | DCIT 201 | 78 |
| Michael | DCIT 201 | 92 |

Records: 3

Generated on 2026-12-28
```

### Saved Files

```text
output/student-scores.csv
output/student-scores.md
```

### Abstract Class Test

```text
ABSTRACT CLASS TEST

Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter
```

## Explanation: Final vs Abstract Methods

The export() method is final because the general exporting process should remain the same for every report exporter.

It builds the header, processes each row and adds the footer. Child classes should not change this process.

The formatHeader() and formatRow() methods are abstract because different exporters need different formatting rules.

For example, CsvExporter separates values with commas, while MarkdownExporter formats the data as a Markdown table.

This allows the child classes to provide their own formatting while following the same overall exporting process.

## Interface vs Abstract Class vs Trait

**Interface (Exportable)**

The interface defines the methods that every exporter must implement. It establishes a common contract for different exporting classes.

**Abstract Class (ReportExporter)**

The abstract class provides shared properties and methods for all report exporters. It also defines abstract methods that child classes must implement.

It cannot be instantiated directly.

**Trait (Timestampable)**

The trait provides reusable functionality through the stamp() method. It allows the ReportExporter class to generate a timestamp without duplicating the code.

In summary, the interface defines what a class must do, the abstract class provides shared functionality and structure, and the trait provides reusable methods.

---

# AI Tool Declaration

I used ChatGPT (an AI tool) as a learning and development assistant during this assignment.

It helped me understand PHP object-oriented programming concepts, including encapsulation, inheritance, polymorphism and abstraction.

I also used it to understand error messages, debug my code, review my implementation and improve my understanding of the assignment requirements.

I reviewed, tested and worked with the code in Visual Studio Code and used the PHP command line to run the programs.

---

# Submission

The repository contains all four question folders and this README.md file.

To run the programs, navigate into the appropriate question folder and execute:

```bash
php index.php
```

The assignment was pushed to a public GitHub repository.

The repository was checked using a private browser window to confirm public access.

The repository was downloaded as a ZIP file through GitHub's Code > Download ZIP option and checked to ensure that it contains the README.md file and all four question folders before submission to Sakai.