# DCIT 201 Assignment 2 — Object-Oriented Programming in PHP

**Full name**  Nana Antwi Gyasi  
**Student ID**  22492029  
**Department**  Computer Science, University of Ghana  
**Public repository**  [Savy-Antwi/dcit201-assignment2-php-22492029-fixed](https://github.com/Savy-Antwi/dcit201-assignment2-php-22492029-fixed)

## How to run the programs

Open a terminal in the repository folder. Use PHP 8.1 or later. Each command runs one question independently.

```sh
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

The console output below comes from PHP 8.6.1 using the files in [commit 314736a](https://github.com/Savy-Antwi/dcit201-assignment2-php-22492029-fixed/commit/314736a6462443bdb183ac1e7c7d4d87d2301873). Separate tests are labelled so they can be distinguished from the output of each `index.php`.

## Question 1 — Encapsulation

### Console output

```text
Nana Antwi Gyasi (22492029)
Initial average = 0
DCIT 201 (85) added
MATH 223 (77) added
CBAS 210 (68) added
DCIT 203 (101) rejected
DCIT 201 (90) rejected
dcit203 (65) rejected
DCIT 205 (-1) rejected
Courses = 3
Average = 76.67
DCIT 201 grade = A
MATH 223 grade = B+
CBAS 210 grade = C+
DCIT 203 grade = N/A
Student ID must be exactly 8 digits.
Name cannot be empty.
Cannot modify readonly property StudentRecord::$studentId
```

### How the record protects student data

`private` controls who can access a property. `readonly` prevents a property from being reassigned after it has been initialized. The student ID is public so other parts of the program can read it. Making it readonly prevents someone from changing the ID on an existing record.

The scores should be private so that every new score goes through `addScore()`. In this version, `$scores` is public. Reading it directly succeeds, so the program prints no private-access error. Direct writes could also bypass the checks for course format, score range and duplicates.

### Separate test with private scores

Changing only the visibility of `$scores` to `private` in a temporary copy produced this additional line.

```text
Cannot access private property StudentRecord::$scores
```

### Why the average is 76.67

The program accepted 85, 77 and 68. Their sum is 230, and dividing by three gives 76.67 to two decimal places. The duplicate score of 90 did not replace 85. The score of 101 was rejected, so `DCIT 203` has no grade and returns `N/A`. A score of zero would be a valid score with grade F.

## Question 2 — Inheritance

### Console output

```text
Milk (FD-001) - GHS 15.00 Expires 2026-12-20 | expired
Jasmine Rice 5kg (FD-002) - GHS 120.00 Expires 2027-05-01 | valid
Speaker (EL-001) - GHS 350.00 | Warranty 12 months
Campus Phone (PH-001) - GHS 2400.00 | Warranty 24 months | Storage 128 GB
After 10% off = Campus Phone (PH-001) - GHS 2160.00 | Warranty 24 months | Storage 128 GB
Phone is a Product? yes
Parent = ElectronicItem
Grandparent = Product
```

### How SmartPhone inherits from Product

`SmartPhone` extends `ElectronicItem`, which extends `Product`. Since `Product` declares `$name` as protected, `SmartPhone` can use `$this->name`. The private property `$sku` is accessible directly only inside `Product`. The phone can retrieve it through the inherited public method `getSku()`.

The expiry check uses 27 December 2026. The milk expired seven days earlier, while the rice is still valid. The phone inherits `applyDiscount()` from `Product`. A 10% discount saves GHS 240.00, leaving GHS 2,160.00. Its warranty and storage remain unchanged.

### Separate test of the final method

Declaring another `getSku()` method inside a temporary copy of `FoodItem` produced this error. The temporary folder path has been omitted.

```text
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 21
```

PHP stops while loading the class because `Product` declares `getSku()` as `final`. A subclass may call the method but cannot replace its implementation.

## Question 3 — Polymorphism

### Console output

```text
GHS 200.00 | MTN Mobile Money | Fee GHS 2.00 | Total GHS 202.00
GHS 200.00 | Card ending in 4242 | Fee GHS 5.00 | Total GHS 205.00
GHS 200.00 | Cash | Fee GHS 0.00 | Total GHS 200.00
GHS 200.00 | Bank transfer via Campus Bank | Fee GHS 3.50 | Total GHS 203.50
Total fees = GHS 10.50
A phone number must have 10 digits starting with 0.
```

### Why the same checkout function gives different totals

`checkout()` accepts any object that implements `PaymentMethod`. When it calls `getName()` and `getFee()`, PHP runs the methods defined by the object passed to it. The checkout function can therefore use the same calculation for every payment method.

For GHS 200.00, mobile money charges 1% (GHS 2.00), the card charges 2.5% (GHS 5.00), cash is free and the bank charges a fixed GHS 3.50. Together the fees total GHS 10.50. The invalid phone number has ten digits but starts with 1, so the constructor rejects it.

To support a gift voucher, I would create a `GiftVoucher` class that implements `PaymentMethod`, define its name and fee, and add a voucher object to the array. The existing `checkout()` function and other payment classes could stay unchanged.

## Question 4 — Abstraction

### Console output

```text
Student,Lab1,Lab2
Ama,82,91
Kojo,74,79
Esi,93,88
Records = 3 | Generated on 2026-12-27
Saved to output/lab_scores.csv

# DCIT 201 Lab Scores

| Student | Lab1 | Lab2 |
| --- | --- | --- |
| Ama | 82 | 91 |
| Kojo | 74 | 79 |
| Esi | 93 | 88 |

Records = 3 | Generated on 2026-12-27
Saved to output/lab_scores.md
```

Both reports contain the same three students and scores. The CSV uses commas to separate fields. The Markdown report adds a heading and formats the scores as a table. The date comes from the value supplied to the exporters.

**Saved reports**  [CSV](q4-abstraction/output/lab_scores.csv) · [Markdown](q4-abstraction/output/lab_scores.md)

### Why export is final and the formatting methods are abstract

The final `export()` method keeps the steps in the same order for every report. It builds the header, formats each row and appends the record count and date. The abstract methods `formatHeader()` and `formatRow()` require each concrete exporter to provide its own formatting.

| PHP feature | Role in the report |
| --- | --- |
| Interface — `Exportable` | Specifies the `export()` and `getFileExtension()` methods that `saveReport()` can call. |
| Abstract class — `ReportExporter` | Stores the title and date and shares the export steps and default footer. |
| Trait — `Timestampable` | Provides the reusable `stamp()` method that produces the date label. |

### Separate test of the abstract class

The current `index.php` ends after saving the two reports. A separate try/catch test attempted to create a `ReportExporter` object and printed the following message.

```text
Cannot instantiate abstract class ReportExporter
```

PHP cannot create an instance of an abstract class. The concrete classes `CsvExporter` and `MarkdownExporter` provide the missing methods and can be instantiated.

## AI use declaration

I used ChatGPT to generate PHP examples and test programs that formed the basis of my work on all four questions. I also used ChatGPT to run the programs, capture their output, check the saved reports and draft this README. ChatGPT helped me interpret the average and grades in Question 1, the discount and inheritance checks in Question 2, the payment fees in Question 3 and the two report formats in Question 4. It also ran separate tests to explain the errors involving private properties, final methods and abstract classes.
