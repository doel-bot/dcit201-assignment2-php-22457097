# DCIT 201 Assignment 2: OOP Principles in PHP

Name: Elizabeth Dogbey
Student ID: 22457097
Repository: https://github.com/doel-bot/dcit201-assignment2-php-22457097

## How to run
Requires PHP 8.4. From the repository folder:

- Q1: `cd q1-encapsulation` then `php index.php`
- Q2: `cd q2-inheritance` then `php index.php`
- Q3: `cd q3-polymorphism` then `php index.php`
- Q4: `cd q4-abstraction` then `php index.php`

Use `cd ..` to go back before the next question.

## Question 1: Encapsulation

### Output
```
Record: 12345678 - Ama Mensah
Average with no scores: 0
DCIT 201 = 85: added
MATH 223 = 72.5: added
STAT 221 = 64: added
DCIT 203 = 105: rejected
DCIT 205 = -1: rejected
DCIT 201 again: rejected
dcit201 = 50: rejected
Score for DCIT 201: 85
Courses: 3
Average: 73.83
Grade for DCIT 201: A
Grade for MATH 223: B
Grade for STAT 221: C
Grade for UGRC 210: N/A
Bad ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Access $scores: Cannot access private property StudentRecord::$scores
Change $studentId: Cannot modify readonly property StudentRecord::$studentId

```

### Explanation
`private` controls who can access a property: only code inside the class. `readonly` controls changing it: once set, it cannot be changed, even inside the class. `$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` must change when scores are added, so it cannot be readonly. It is private so that every change goes through `addScore()` and its checks.

## Question 2: Inheritance

### Output
```
Jasmine Rice 5kg (FD-001) - GHS 120.00, Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00, Warranty: 24 months, Storage: 128 GB
FD-001 on 2026-12-28: not expired
FD-002 on 2026-12-28: expired
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00, Warranty: 24 months, Storage: 128 GB
New price: 1800
Rejected: Discount must be between 0 and 100.
Rejected: Invalid date: 30-12-2026 (use Y-m-d).
Phone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

```

### Explanation
`SmartPhone` can use `$this->name` because it is protected, so subclasses can access it. `$this->sku` is private to `Product`, so `SmartPhone` cannot see it and must call `getSku()`.

Error from overriding `getSku()` in `FoodItem`:
```
Fatal error: Cannot override final method Product::getSku() in C:\Users\dogbe\PhpstormProjects\dcit201-assignment2-php-22457097\q2-inheritance\FoodItem.php on line 41
```
`getSku()` is declared final in `Product`, so no subclass may replace it. PHP stops while loading the class, before the tests run.

## Question 3: Polymorphism

### Output
```
Amount: GHS 200.00 | Method: Mobile Money (MTN 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected 12345: Phone number must be 10 digits starting with 0.
Rejected 1241234567: Phone number must be 10 digits starting with 0.
Rejected 02412345678: Phone number must be 10 digits starting with 0.

```

### Explanation
`checkout()` calls `getName()` and `getFee()` on whatever `PaymentMethod` it receives, and each class implements them differently. To add a gift voucher, I would write a `GiftVoucher` class that implements `PaymentMethod`, then create and pass an object of it. `checkout()`, the interface and the other payment classes would not change.

## Question 4: Abstraction

### Output
```
ID,Name,Score
12345678,Ama Mensah,85
23456789,Kofi Boateng,72
34567890,Esi Owusu,64
Number of records: 3. Generated on 2026-12-28

Saved to output/lab-scores.csv

# DCIT 201 Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 12345678 | Ama Mensah | 85 |
| 23456789 | Kofi Boateng | 72 |
| 34567890 | Esi Owusu | 64 |

Number of records: 3. Generated on 2026-12-28

Saved to output/lab-scores.md

Rejected: Cannot instantiate abstract class ReportExporter

```

### Explanation
`export()` is final so every report follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because each format does them differently, so each subclass must supply them. The interface `Exportable` says what an exporter can do. The abstract class `ReportExporter` holds the shared data and steps. The trait `Timestampable` is a reusable method that any class can include, related or not.

```

## AI use statement
I used two AI tools (Claude and Gemini) to help with this assignment. They broke each question down into simple to understand terms.They helped me understand the requirements of the project, understand error messages and help debug code.
