---
marp: true
theme: default
paginate: true
size: 16:9
---

# lab-poo
## Object-Oriented Programming in PHP

**Student:** Aymane Salmoune  
**Supervisor:** Fouad ESSARAJ
**Course / group:** DMB 101

---

# Presentation Plan

1. Introduction and technical stack
2. Abstract classes and interfaces
3. Inheritance and polymorphism
4. Encapsulation and static members
5. Student problem and proposed solution
6. Runnable examples

---

# Introduction & Technical Stack

This lab introduces six object-oriented programming concepts in PHP using a simulated project task workflow.

- **Language:** PHP 8.0 or later
- **Runtime:** PHP CLI
- **Verified environment:** PHP 8.5.12
- **Dependencies:** none

The supplied brief does not describe the real project's requirements or provide application source code. These examples are standalone demonstrations, not integrated features.

---

# Quick Start

From the repository root:

```bash
cd lab-poo
php -v
```

Run a PHP **Hello World**:

```bash
php -r "echo 'Hello, PHP!', PHP_EOL;"
```

Expected output: `Hello, PHP!`

---

# Definitions: Abstract Class & Interface

- An **abstract class** can provide shared properties and methods, while requiring subclasses to implement abstract methods. It cannot be instantiated directly.
- An **interface** declares a contract: implementing classes must provide its methods.
- Use an abstract class for shared implementation and an interface for a capability expected from different classes.

---

# Definitions: Inheritance & Polymorphism

- **Inheritance** lets a child class extend a parent class and reuse its behavior.
- **Polymorphism** lets code use different concrete types through the same contract, while each type provides its own behavior.
- Prefer these mechanisms when they model real relationships and shared behavior, not just to add complexity.

---

# Definitions: Encapsulation & Static Members

- **Encapsulation** keeps an object's state private and exposes controlled operations.
- A **static property** belongs to the class and is shared by its instances.
- A **static method** can be called on the class when it does not depend on one particular object's state.

---

# Student Problem

**Concrete project problem:** [To be completed from a confirmed project requirement]

Describe the affected user or component, the current limitation, and the expected behavior. Do not treat the simulated task workflow in this lab as an actual project feature.

---

# Proposed Solution

**Proposed solution:** [To be completed by the student]

Choose the concept that addresses the confirmed problem. Explain why it fits the project's existing code and constraints.

---

# Example: Abstract Class

The abstract base holds shared task details and requires a concrete task to define its category.

```php
abstract class ProjectTask
{
    public function __construct(private string $title)
    {
    }

    abstract protected function category(): string;

    public function summary(): string
    {
        return $this->category() . ': ' . $this->title;
    }
}
```

Run: `php examples/classe-abstraite/example.php`

---

# Example: Interface

The class must implement the status operations declared by the interface.

```php
interface StatusTrackable
{
    public function getStatus(): string;
    public function moveTo(string $status): void;
}
```

Run: `php examples/interface/example.php`

---

# Example: Inheritance

`DevelopmentTask` extends `Task` and reuses the parent's title and accessor.

```php
class Task
{
    public function __construct(protected string $title)
    {
    }

    public function title(): string
    {
        return $this->title;
    }
}

class DevelopmentTask extends Task
{
    public function description(): string
    {
        return 'Development task: ' . $this->title();
    }
}
```

Run: `php examples/heritage/example.php`

---

# Example: Polymorphism

One function accepts any `Estimable` task; each class supplies its own estimate.

```php
function printEstimate(Estimable $task): void
{
    echo $task->label() . ': ' . $task->estimateHours() . ' hours';
}
```

Run: `php examples/polymorphisme/example.php`

---

# Example: Encapsulation

A private status is changed through methods that reject invalid transitions.

```php
final class Task
{
    private string $status = 'todo';

    public function start(): void
    {
        if ($this->status !== 'todo') {
            throw new LogicException('Only a todo task can be started.');
        }
        $this->status = 'in progress';
    }
}
```

Run: `php examples/encapsulation/example.php`

---

# Example: Static Members

All task instances share the same creation counter.

```php
final class ProjectTask
{
    private static int $createdCount = 0;

    public function __construct()
    {
        self::$createdCount++;
    }

    public static function createdCount(): int
    {
        return self::$createdCount;
    }
}
```

Run: `php examples/statique/example.php`

---

# Runnable Demonstrations

From the `lab-poo` directory, run:

```bash
php examples/classe-abstraite/example.php
php examples/interface/example.php
php examples/heritage/example.php
php examples/polymorphisme/example.php
php examples/encapsulation/example.php
php examples/statique/example.php
```

Each example is standalone. Use the tutorials in each example folder to review its expected output, project connection, and limitation.
