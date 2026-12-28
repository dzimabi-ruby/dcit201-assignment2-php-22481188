# dcit201-assignment2-php-22481188

Name: DZIMABI RUBY
Student ID: 22481188
Repository: https://github.com/dzimabi-ruby/dcit201-assignment2-php-22481188.git

## q1-encapsulation

Run:

```
cd q1-encapsulation
php index.php
```

Output:

```
Add DCIT 201 (85): true
Add DCIT 203 (72.5): true
Add MATH 223 (58): true
Add DCIT 205 (105): false
Add DCIT 201 again: false
Add dcit201: false
Courses: 3
Average: 71.83
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: D+
Grade for DCIT 205: N/A
Caught: Name cannot be empty
Caught: Student ID must be exactly 8 digits
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

A private property can be used only inside its own class. A readonly property can be set only once and never changed afterwards; readonly does not control who can read it. $studentId is public so other code can read it, and readonly so it cannot be changed. $scores is private because it changes over time, and every change must go through addScore() so the rules are checked.

## q2-inheritance

Run:

```
cd q2-inheritance
php index.php
```

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-01-15
Electric Kettle (EL-001) - GHS 150.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128 GB
FD-001 expired: No
FD-002 expired: Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128 GB
SmartPhone is a Product: Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

SmartPhone can use $this->name because it is protected, so child and grandchild classes can access it. $sku is private, so only Product can use it directly; other classes call getSku().

Error from overriding getSku() in FoodItem:

```
PHP Fatal error:  Cannot override final method Product::getSku() in C:\Users\BAB AL SAFA\PhpstormProjects\dcit201-assignment2-php-22481188\q2-inheritance\FoodItem.php on line 26
Stack trace:
#0 C:\Users\BAB AL SAFA\PhpstormProjects\dcit201-assignment2-php-22481188\q2-inheritance\index.php(7): require_once()
#1 {main}

Fatal error: Cannot override final method Product::getSku() in C:\Users\BAB AL SAFA\PhpstormProjects\dcit201-assignment2-php-22481188\q2-inheritance\FoodItem.php on line 26
Stack trace:
#0 C:\Users\BAB AL SAFA\PhpstormProjects\dcit201-assignment2-php-22481188\q2-inheritance\index.php(7): require_once()
#1 {main}
```

getSku() is final in Product, so no subclass may override it.


## q3-polymorphism

Run:

```
cd q3-polymorphism
php index.php
```

Output:

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

checkout() only calls getName() and getFee(), which every PaymentMethod has. Each object runs its own version of those methods, so the result differs. To add a gift voucher, I would write a new class such as GiftVoucher that implements PaymentMethod, then require it and create it where it is used. checkout(), the interface and the other payment classes would not change.


## q4-abstraction

Run:

```
cd q4-abstraction
php index.php
```

Output:

```
id,name,score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Esi Appiah,64
Records: 3. Generated on 2026-12-26

Saved to output/lab-scores.csv

# Lab Scores

| id | name | score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Esi Appiah | 64 |

Records: 3. Generated on 2026-12-26

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

export() is final so that every exporter follows the same steps: header, rows, footer. formatHeader() and formatRow() are abstract because each format must write them differently.

The interface Exportable says what an exporter can do, so saveReport() accepts any of them. The abstract class ReportExporter holds the shared data and steps. The trait Timestampable is a reusable piece of code, stamp(), that any class can include.

## AI use
I used Claude (an AI tool). It helped me set up PHP and helped in reviewing my code