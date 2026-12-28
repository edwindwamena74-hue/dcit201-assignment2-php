# dcit201-assignment2-php
# DCIT 201 – Assignment 2: PHP Object-Oriented Programming

## Student Information

- **Name:** [Edwin Kwabena Dwamena]
- **Student ID:** [22454783]
- **Course:** DCIT 201 – Programming I
- **Repository:** [https://github.com/edwindwamena74-hue/dcit201-assignment-java--22454783-.git]

## Project Overview

This project demonstrates the four major principles and features of Object-Oriented Programming using PHP:

1. **Encapsulation** – Protecting data using access modifiers and controlled methods.
2. **Inheritance** – Creating classes that reuse properties and methods from parent classes.
3. **Polymorphism** – Allowing different objects to respond to the same method calls in different ways.
4. **Abstraction** – Using interfaces, abstract classes, and traits to define common structures and behaviours.

## Project Structure

```text
dcit201-assignment2-php/
│
├── q1-encapsulation/
├── q2-inheritance/
├── q3-polymorphism/
├── q4-abstraction/
│
└── README.md
```

## AI Usage Declaration

AI assistance was used during the development of this assignment, including generating code examples, explaining programming concepts, and helping identify and correct errors. The use of AI-generated code should be reviewed against the assignment's academic requirements.



## Requirements

- PHP 8.0 or later.
- Visual Studio Code or another code editor.
- A terminal or command prompt.

## How to Run the Project

First, clone the repository:

```bash
git clone [https://github.com/edwindwamena74-hue/dcit201-assignment-java--22454783-.git]
```

Navigate into the project folder:

```bash
cd dcit201-assignment2-php
```

### Question 1 – Encapsulation

```bash
cd q1-encapsulation
php index.php
cd ..
```

### Question 2 – Inheritance

```bash
cd q2-inheritance
php index.php
cd ..
```

### Question 3 – Polymorphism

```bash
cd q3-polymorphism
php index.php
cd ..
```

### Question 4 – Abstraction

```bash
cd q4-abstraction
php index.php
cd ..
```

Each question has its own `index.php` file, which runs the test program for that question.




## Sample Outputs

### Question 1 – Encapsulation

The program demonstrates:
- Student ID validation.
- Adding valid and invalid course scores.
- Preventing duplicate course entries.
- Calculating averages and grades.
- Testing private and readonly properties.

**Output:** Paste your actual terminal output here.

### Question 2 – Inheritance

The program demonstrates:
- Product summaries.
- Food expiry checks.
- Smartphone inheritance.
- Applying discounts.
- Checking parent-child relationships.

**Sample output:**

```text
PRODUCT SUMMARIES
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2026-12-20
Fresh Milk (FD-002) - GHS 25.00 | Expires: 2027-06-30
Samsung TV (EL-001) - GHS 2,500.00 | Warranty: 24 months
Samsung Galaxy A55 (PH-001) - GHS 3,500.00 | Warranty: 12 months | Storage: 256 GB

EXPIRY CHECKS
Rice expired: Yes
Milk expired: No

SMARTPHONE DISCOUNT
Samsung Galaxy A55 (PH-001) - GHS 3,150.00 | Warranty: 12 months | Storage: 256 GB
```

### Question 3 – Polymorphism

The program demonstrates different payment methods using the same checkout function.

**Sample output:**

```text
CHECKOUT RESULTS
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card Payment ending in 3456 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

TOTAL FEES: GHS 10.50

INVALID PHONE NUMBER TEST
Error: Phone number must be 10 digits and start with 0.
```

### Question 4 – Abstraction

The program demonstrates:
- Interfaces.
- Abstract classes.
- Traits.
- CSV and Markdown report generation.
- Saving reports into files.
- Preventing direct instantiation of an abstract class.

**Output:** Paste your actual terminal output here.

**Generated files:**

```text
output/
├── student_scores.csv
└── student_scores.md
```


## Explanation of Object-Oriented Programming Concepts

### Question 1 – Encapsulation

Encapsulation is the process of keeping an object's data protected and controlling how that data is accessed or modified.

In the `StudentRecord` class, the `$scores` property is private. This prevents other classes from modifying scores directly. Instead, methods such as `addScore()` control how scores are added and validated.

The student ID is public and readonly, meaning it can be accessed but cannot be changed after initialization.

### Question 2 – Inheritance

Inheritance allows a child class to reuse properties and methods from a parent class.

The `Product` class is the parent class. `FoodItem` and `ElectronicItem` inherit from it, while `SmartPhone` inherits from `ElectronicItem`.

The `$name` property is protected, so child classes can access it. The `$sku` property is private, so only the `Product` class can access it directly. Child classes can still retrieve the SKU through the public `getSku()` method.

### Question 3 – Polymorphism

Polymorphism allows different classes to provide their own implementations of the same interface methods.

The `MobileMoney`, `CardPayment`, `CashPayment`, and `BankTransfer` classes all implement the `PaymentMethod` interface.

The `checkout()` function accepts any object implementing `PaymentMethod`. It calls the same methods, but each payment object calculates its fee differently.

To introduce a new payment method, such as a gift voucher, a new class can implement `PaymentMethod` without changing the existing checkout function.

### Question 4 – Abstraction

Abstraction hides implementation details and exposes only the necessary functionality.

The `Exportable` interface defines methods that exporting classes must implement. The abstract `ReportExporter` class provides shared functionality, including the export process and footer generation.

The `CsvExporter` and `MarkdownExporter` classes implement their own formatting methods.

The `Timestampable` trait provides reusable timestamp functionality through the `stamp()` method.

The `export()` method is final because the general export process should remain consistent, while `formatHeader()` and `formatRow()` are abstract so child classes can provide their own formatting.



## Additional Technical Explanations

### Question 2 – Inheritance

**Why can SmartPhone access `$name` but not `$sku` directly?**

The `$name` property is protected, which allows the parent class and its child classes to access it. The `$sku` property is private, meaning it can only be accessed directly inside the class where it was declared, which is `Product`. SmartPhone can retrieve the SKU by calling the inherited public `getSku()` method.

**What happens when a child class attempts to override `getSku()`?**

The method produces a fatal error because `getSku()` is declared final in the Product class. A final method cannot be overridden by a child class.

**Note on the assignment specification:**

The assignment requires `getSummary()` to be both final and overridden by child classes. These requirements conflict in PHP. To allow the required child-class summaries to work, `getSummary()` was implemented without the final keyword.

### Question 3 – Polymorphism

**How does checkout() produce different results without checking the object type?**

The checkout() function accepts an object implementing the PaymentMethod interface. It calls getName() and getFee() on that object. Each payment class provides its own implementation of these methods, so the result depends on the object passed to the function.

**How can a new payment method be added?**

A new class, such as GiftVoucher, can implement the PaymentMethod interface and provide its own getName() and getFee() methods. The existing checkout() function does not need to be modified.

### Question 4 – Abstraction

**Why is export() final while formatHeader() and formatRow() are abstract?**

The export() method contains the general process for generating a report. Making it final prevents child classes from changing that process. The formatHeader() and formatRow() methods are abstract because different exporters need different formatting rules.

**Difference between an interface, abstract class and trait:**

- An interface defines methods that