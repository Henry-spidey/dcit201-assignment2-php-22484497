# DCIT 201 Assignment 2: Object-Oriented Programming Principles in PHP

**Name:** Henry Obeng Junior
**Student ID:** 22484497
**Repository:** https://github.com/Henry-spidey/dcit201-assignment2-php-22484497

## How to run each question

PHP 8.1 or later is needed (the code uses `readonly` properties, backed enums and `match`). Open a terminal in the question's folder and run `php index.php`.

| Question | Folder | Command |
|---|---|---|
| Q1 Encapsulation | `q1-encapsulation` | `cd q1-encapsulation` then `php index.php` |
| Q2 Inheritance | `q2-inheritance` | `cd q2-inheritance` then `php index.php` |
| Q3 Polymorphism | `q3-polymorphism` | `cd q3-polymorphism` then `php index.php` |
| Q4 Abstraction | `q4-abstraction` | `cd q4-abstraction` then `php index.php` (also writes `output/lab-scores.csv` and `output/lab-scores.md`) |

## Output of each question

### Q1

```
--- Record created ---
Student ID -> 20250001
Name (trimmed) -> Ama Mensah

--- Valid scores ---
addScore('DCIT 201', 85) -> true
addScore('DCIT 203', 72.5) -> true
addScore('DCIT 207', 58) -> true
addScore('STAT 112', 44) -> true

--- Rejected scores ---
addScore('DCIT 211', 105) above 100 -> false
addScore('DCIT 211', -5) below 0 -> false
addScore('DCIT 201', 90) duplicate -> false
addScore('dcit201', 70) bad code -> false

--- Average and grades ---
Courses -> 4
Average -> 64.88
Grade for DCIT 201 -> A
Grade for DCIT 203 -> B
Grade for DCIT 207 -> D+
Grade for STAT 112 -> F
Grade for DCIT 211 -> N/A

--- Encapsulation checks ---
Caught: Name cannot be empty.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
Caught: Student ID must be exactly 8 digits.
```

### Q2

```
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50 | Expires: 2026-11-30
USB-C Charger (EL-010) - GHS 85.00 | Warranty: 12 months
Galaxy A15 (SP-100) - GHS 2500.00 | Warranty: 24 months | Storage: 128GB

--- Expiry check (today is 2026-12-24) ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30 -> still good
Fresh Milk 1L (FD-002) - GHS 18.50 | Expires: 2026-11-30 -> EXPIRED

--- 10% discount on the phone (inherited applyDiscount) ---
Galaxy A15 (SP-100) - GHS 2250.00 | Warranty: 24 months | Storage: 128GB

--- Is a SmartPhone a Product? ---
SmartPhone instanceof Product: true
SmartPhone instanceof ElectronicItem: true
get_parent_class(SmartPhone): ElectronicItem
Inheritance chain: SmartPhone -> ElectronicItem -> Product

--- Invalid discount ---
Caught: Discount must be between 0 and 100.
```

### Q3

```
--- Checkout for GHS 200 ---
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- Invalid mobile money number ---
Caught: Phone number must be 10 digits starting with 0.
Caught: Phone number must be 10 digits starting with 0.
```

### Q4

```
--- CSV export ---
Student,Course,Score
Ama Mensah,DCIT 201,85
Kofi Boateng,DCIT 201,72.5
"Owusu, Esi",DCIT 201,64
Records: 3 | Generated on 2026-12-24

--- Markdown export ---
# DCIT 201 Lab Scores

| Student | Course | Score |
| --- | --- | --- |
| Ama Mensah | DCIT 201 | 85 |
| Kofi Boateng | DCIT 201 | 72.5 |
| Owusu, Esi | DCIT 201 | 64 |

*Records: 3 | Generated on 2026-12-24*

--- Saving files ---
Saved: output/lab-scores.csv
Saved: output/lab-scores.md

--- Abstract class cannot be instantiated ---
Caught: Cannot instantiate abstract class ReportExporter
```

## Answers to "In your README"

### Q1: Encapsulation

`private` controls who can use a property: only code inside the class itself can read or write it. `readonly` controls when a property can be written: it can be set once, inside the class (here in the constructor), and never changed afterwards, not even by the class's own methods. `$studentId` is `public readonly` because the rest of the program needs to read it, and because it is fixed once the record is created, outside code cannot damage it. Trying `$record->studentId = '99999999'` gives `Cannot modify readonly property StudentRecord::$studentId`. `$scores` is `private` because scores must only be added through `addScore()`, which checks the course code, the 0 to 100 range and duplicates. If it were public, any code could write `$record->scores['XXXX 000'] = 500` and break those rules. Reading `$record->scores` from outside gives `Cannot access private property StudentRecord::$scores`.

### Q2: Inheritance

`SmartPhone` can use `$this->name` because `name` is `protected` in `Product`, and protected properties are visible to subclasses. It cannot use `$this->sku` because `sku` is `private` to `Product`, so only code written inside `Product` can see it. When I tried to read `$this->sku` inside `SmartPhone`, PHP did not find the parent's private property and gave this warning (and the method then returned `null`):

```
Warning: Undefined property: SmartPhone::$sku in SmartPhone.php on line 29
```

A subclass reads the SKU through the public `getSku()` method instead.

I then tried to override `getSku()` in `FoodItem`, and PHP gave this error:

```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 36
```

`getSku()` is declared `final` in `Product`, and a `final` method cannot be overridden. This guarantees that every product, whatever its subclass, reports its SKU in the same way.

### Q3: Polymorphism

`checkout()` only asks for a `PaymentMethod`, and it only calls `getName()` and `getFee()`. It never checks which class it was given. PHP finds the method on the actual object at run time, so `MobileMoney` charges 1%, `CardPayment` 2.5%, `CashPayment` nothing and `BankTransfer` GHS 3.50, even though the code of `checkout()` stays the same. To support a gift voucher, I would only add a new class `GiftVoucher implements PaymentMethod` with its own `getName()` and `getFee()`. I would not need to change `checkout()`, the interface, or any of the four existing payment classes.

### Q4: Abstraction

`export()` is `final` because the steps of an export (header, then one line per row, then footer) must be the same for every format. Marking it `final` stops a subclass from changing that order, so only the formatting can differ. `formatHeader()` and `formatRow()` are abstract because the base class cannot know how a CSV or Markdown line looks, so every subclass is forced to supply its own version.

The three tools have different roles. The **interface** (`Exportable`) is a contract only: it says what any exporter can do (`export()` and `getFileExtension()`), has no code, and lets `saveReport()` accept any exporter. The **abstract class** (`ReportExporter`) is a partly finished parent: it holds the shared data (title and date), the fixed `export()` algorithm and the shared footer, and leaves the format-specific parts abstract. It cannot be instantiated. The **trait** (`Timestampable`) is reusable code with no type of its own: it gives `stamp()` to any class that uses it without needing inheritance, so unrelated classes could share it too.

## AI tool statement

I used claude AI to explain the reqirements of the assignment to me and walk me through how to write the code in a way that there will be no errors and so that the code runs.