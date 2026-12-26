# dcit201-assignment2-php-22481188

Name: DZIMABI RUBY
Student ID: 22481188
Repository: YOUR PUBLIC REPOSITORY LINK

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