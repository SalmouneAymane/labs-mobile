# Abstract class

## Objective

Use an abstract class to share task data and behavior while requiring each concrete task type to provide its own category.

## Files

- `example.php` — standalone PHP demonstration.
- This tutorial — explanation and run instructions.

## Walk-through

1. `abstract class ProjectTask` cannot be instantiated directly. It stores a task title and estimate as private properties.
2. The constructor rejects a negative estimate with `InvalidArgumentException`, so invalid input is reported rather than silently accepted.
3. `category()` is abstract: every concrete subclass must provide its implementation.
4. `summary()` combines the shared task data with the subclass's category.
5. `DevelopmentTask` extends the abstract class, supplies `category()`, and can then be instantiated. The final call prints the resulting summary.

## Run it

From the repository root:

```bash
cd lab-poo
php examples/classe-abstraite/example.php
```

Expected output:

```text
Development task: Build the task list page (4 hours)
```

## Project architecture connection

A project could use a shared task base when multiple confirmed task types have the same data but require different behavior. This example simulates that pattern; it is not integrated into the technical project.

## Limitation / follow-up

Do not add an abstract base just to avoid a small amount of duplication. Identify shared behavior and a genuine subclass requirement first. Try adding a second task type with its own category.
