# DCIT 201 – Assignment 2

**Name:** Jayden Baidoo  
**Student ID:** 22433427  
**Repository:** https://github.com/jayde2557/dcit201-assignment2-php-22433427

## How to run

Run each question from the project folder:

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

Use PHP 8.1 or later. Each PHP file starts with `declare(strict_types=1);`.

## Question 1 – Encapsulation

A `private` property can only be accessed inside its class. A `readonly` property can be read from outside if it is public, but it can only be assigned once. I made `$studentId` public and readonly because it should be easy to read but should not change. `$scores` is private because scores should only be added through `addScore()`, where they are checked first.

**Output**

```text
Invalid student ID rejected: Student ID must be exactly 8 digits.
Average with no scores: 0.00
Student: Jayden Baidoo (22433427)
Added DCIT 201: 82.5
Added MATH 121: 76
Added STAT 111: 68.5
Above 100 rejected: Yes
Duplicate course rejected: Yes
Bad course code rejected: Yes
Average: 75.67
Course count: 3
DCIT 201 score: 82.5
DCIT 201 grade: A
MATH 121 grade: B+
STAT 111 grade: C+
Missing course grade: N/A
Empty name rejected: Name cannot be empty.
Private scores rejected: Cannot access private property StudentRecord::$scores
Readonly student ID rejected: Cannot modify readonly property StudentRecord::$studentId
```

## Question 2 – Inheritance

`$name` is protected in `Product`, so `SmartPhone` can use it through inheritance. `$sku` is private, so only `Product` can access it directly. `SmartPhone` can still get the SKU by calling the public `getSku()` method.

I also tested overriding `getSku()` in a child class. PHP returned:

```text
PHP Fatal error: Cannot override final method Product::getSku()
```

This happens because `getSku()` is final. A child class is not allowed to replace that method.

`SmartPhone` extends `ElectronicItem`, and `ElectronicItem` extends `Product`. That is why `instanceof Product` is true, while `get_parent_class()` returns `ElectronicItem`.

**Output**

```text
Milk (FOOD-001) - GHS 12.50 | Expiry: 2025-12-31
Rice (FOOD-002) - GHS 25.00 | Expiry: 2027-12-31
Laptop (ELEC-001) - GHS 2500.00 | Warranty: 24 months
SmartPhone (PHONE-001) - GHS 1000.00 | Warranty: 24 months | Storage: 128 GB
Expired food expired: Yes
Fresh food expired: No
Phone after discount: SmartPhone (PHONE-001) - GHS 900.00 | Warranty: 24 months | Storage: 128 GB
SmartPhone is a Product: Yes
SmartPhone parent class: ElectronicItem
```

**Note:** The assignment says `getSummary()` should be final, but it also asks `FoodItem`, `ElectronicItem` and `SmartPhone` to override it. PHP does not allow a final method to be overridden. I left `getSummary()` non-final so the required subclass summaries work. `getSku()` and `getPrice()` are final.

## Question 3 – Polymorphism

`checkout()` uses the `PaymentMethod` interface to call `getName()` and `getFee()`. Each payment class provides its own versions, so the result changes depending on the object passed in.

To add a gift voucher, I would create another class that implements `PaymentMethod` and add its name and fee logic. I would not need to change `checkout()` because it already works with any class that follows the interface.

**Output**

```text
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid MobileMoney rejected: Phone number must contain exactly 10 digits starting with 0.
```

## Question 4 – Abstraction

`export()` is final so every exporter follows the same steps: create the header, format each row and add the footer. `formatHeader()` and `formatRow()` are abstract because CSV and Markdown need different formatting.

The interface sets the methods every exporter must provide. The abstract class contains the shared properties and export process. The trait provides the reusable timestamp method.

**Output**

```text
Name,Score
Ama,82
Kojo,75
Abena,91
Records: 3
Generated on 2026-12-28

# Student Scores

| Name | Score |
| --- | --- |
| Ama | 82 |
| Kojo | 75 |
| Abena | 91 |
Records: 3
Generated on 2026-12-28

Saved CSV: /mnt/data/dcit201-assignment2-php-22433427-fixed/q4-abstraction/output/student-scores.csv
Saved Markdown: /mnt/data/dcit201-assignment2-php-22433427-fixed/q4-abstraction/output/student-scores.md
ReportExporter cannot be instantiated: Cannot instantiate abstract class ReportExporter
```

The CSV and Markdown files are also saved in `q4-abstraction/output/`.

## GitHub submission

The `git-commands` folder contains a script that makes five separate commits and pushes the project to the new public repository. Create the empty public GitHub repository first, using the name `dcit201-assignment2-php-22433427`, then run the script from this project folder.

After pushing, open the repository in a private browser window to confirm that it is public. Download the ZIP from GitHub and check that it contains this README, all four question folders and the Q4 output files before uploading it to Sakai.
