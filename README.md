# DCIT 201 Assignment 2: OOP in PHP

Name: Prince Adonu
Student ID: 22481545
Repository:https://github.com/cixmant123/dcit201-assignment2-php-22481545

## How to run

From the main folder (PHP 8.1 or higher):

```
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1: Encapsulation

```
bool(true)
bool(false)
Average: 78
Grade: B+
Name cannot be empty.
bool(true)
bool(false)
bool(false)
Average: 71
Grade: C
Cannot access private property StudentRecord::$scores
Cannot modify readonly property StudentRecord::$studentId
```

**private vs readonly, and why $studentId and $scores differ:**

private controls who can access a property: only code inside the class. readonly controls whether it can change after it is first set. $studentId is public and readonly because other code may need to read it, but it must never change. $scores is private because it does change, but only through addScore(), which checks each score.

## Question 2: Inheritance

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.00, expires 2026-10-01
LED TV (EL-001) - GHS 3,200.00, warranty 24 months
Galaxy A15 (PH-001) - GHS 2,500.00, warranty 12 months, 128GB storage
bool(false)
bool(true)
Galaxy A15 (PH-001) - GHS 2,250.00, warranty 12 months, 128GB storage
bool(true)
ElectronicItem
Product
```

**Why SmartPhone can use $this->name but not $this->sku:**

$name is protected, so Product and its subclasses, including SmartPhone, can use it. $sku is private, so only Product can use it directly. Subclasses get it through getSku().

**Error from overriding getSku() in FoodItem:**

```

Fatal error: Cannot override final method Product::getSku() in C:\Users\CONTROL C-TECH\OneDrive\Desktop\dcit201-assignment2-php-22481545\q2-inheritance\Product.php on line 36
```

getSku() is declared final in Product, so PHP does not allow any subclass to override it.


## Question 3: Polymorphism

```
Amount: GHS 200.00, Method: MTN Mobile Money, Fee: GHS 2.00, Total: GHS 202.00
Amount: GHS 200.00, Method: Card ending 1234, Fee: GHS 5.00, Total: GHS 205.00
Amount: GHS 200.00, Method: Cash, Fee: GHS 0.00, Total: GHS 200.00
Amount: GHS 200.00, Method: Bank Transfer (GCB Bank), Fee: GHS 3.50, Total: GHS 203.50
Total fees: GHS 10.50
Phone number must be 10 digits starting with 0.
```

**How checkout() gives different results, and what a gift voucher would need:**

checkout() only calls getName() and getFee(). Each class has its own version of these methods, so the result depends on the object passed in. To add a gift voucher, I would write a new class that implements PaymentMethod. checkout() would not change.

## Question 4: Abstraction

```
Student,Lab,Score
Ama Mensah,Lab 1,85
Kofi Boateng,Lab 1,72
Esi Owusu,Lab 1,90
Records: 3. Generated on 2026-12-28

Saved: C:\Users\CONTROL C-TECH\OneDrive\Desktop\dcit201-assignment2-php-22481545\q4-abstraction/output/lab-scores.csv
# Lab Scores

| Student | Lab | Score |
| --- | --- | --- |
| Ama Mensah | Lab 1 | 85 |
| Kofi Boateng | Lab 1 | 72 |
| Esi Owusu | Lab 1 | 90 |

Records: 3. Generated on 2026-12-28

Saved: C:\Users\CONTROL C-TECH\OneDrive\Desktop\dcit201-assignment2-php-22481545\q4-abstraction/output/lab-scores.md
Cannot instantiate abstract class ReportExporter
```

**Why export() is final and formatHeader()/formatRow() are abstract:**

export() is final so every exporter builds a report in the same order. formatHeader() and formatRow() are abstract because each format must write these in its own way.

**Roles of the interface, abstract class and trait:**

he interface states what an exporter must be able to do. The abstract class holds the shared steps. The trait provides a reusable stamp() method.

## AI use

I used an AI tool which guides me on how my code should be written and my code following an appropriate order. 
