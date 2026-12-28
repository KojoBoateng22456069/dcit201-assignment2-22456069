# dcit201-assignment2-22456069
# DCIT 201 Assignment 2 (PHP)

Name:Kojo Adofo Boateng
Student ID: 22456069
Repository: https://github.com/YOUR-USERNAME/dcit201-assignment2-php-YOURID

## Question 1: Encapsulation
Run: `php q1-encapsulation/index.php`

```
Name (trimmed): 'Ama Mensah'
Average with no scores: 0.0
Add DCIT 201 = 85: true
Add DCIT 203 = 72.5: true
Add MATH 223 = 44: true
Add score above 100: false
Add score below 0: false
Add duplicate course: false
Add bad code dcit201: false
Score DCIT 201: 85.0
Course count: 3
Average: 67.17
Grade DCIT 201: 'A'
Grade DCIT 203: 'B'
Grade MATH 223: 'F'
Grade STAT 111: 'N/A'
Rejected: Name cannot be empty.
Rejected: Student ID must be exactly 8 digits.
Blocked: Cannot access private property StudentRecord::$scores
Blocked: Cannot modify readonly property StudentRecord::$studentId
```

**private vs readonly:** private controls *who* can access a property: only code inside the class. readonly controls *how often* it can be set: once, then never changed. $studentId is public so anyone can read it, and readonly so nobody can change it. $scores is private because it must change, but only through addScore(), which validates each score.

## Question 2: Inheritance
Run: `php q2-inheritance/index.php`

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-08-30
Fresh Milk 1L (FD-002) - GHS 18.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 250.00, warranty 12 months
Galaxy A15 (EL-002) - GHS 2000.00, warranty 24 months, storage 128GB
FD-001 expired: no
FD-002 expired: yes
After 10% off: Galaxy A15 (EL-002) - GHS 1800.00, warranty 24 months, storage 128GB
Rejected: Discount must be from 0 to 100.
Phone is a Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

**Why $this->name works but $this->sku does not:** $name is protected, so subclasses can use it. $sku is private to Product, so SmartPhone must call getSku().

**Overriding getSku() in FoodItem:**

```
PHP Fatal error:  Cannot override final method Product::getSku() in q2-inheritance/Product.php on line 45
```

getSku() is declared final, so no subclass may override it. PHP stops with a fatal error before the program runs.

## Question 3: Polymorphism
Run: `php q3-polymorphism/index.php`

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0.
```

checkout() only calls getName() and getFee(), which every PaymentMethod must have. PHP runs the version belonging to the object passed in, so the result differs although checkout() never changes.

To support a gift voucher, I would add a GiftVoucher class that implements PaymentMethod and create an object of it. I would not change checkout(), the interface or the other payment classes.

## Question 4: Abstraction
Run: `php q4-abstraction/index.php`

```
Student ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Esi Owusu,64
Records: 3
Generated on 2026-12-28

Saved: output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Esi Owusu | 64 |

Records: 3

Generated on 2026-12-28

Saved: output/lab-scores.md

Blocked: Cannot instantiate abstract class ReportExporter
```

export() is final so that no subclass can change the order: header, rows, footer. formatHeader() and formatRow() are abstract because each format does them differently, so every concrete subclass must write them.

The interface says what an exporter can do (export and give a file extension). The abstract class holds the shared state and steps. The trait is reusable code (stamp()) that any class can use, whatever its parent.

## AI statement
I used Claude (an AI assistant) to write a first version of the code and README answers for all four questions.
