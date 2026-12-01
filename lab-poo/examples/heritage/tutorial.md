# Inheritance

## Objective

Reuse a parent's property and method in a child class, then add behavior specific to the child.

## Files

- `example.php` — standalone PHP demonstration.
- This tutorial — explanation and run instructions.

## Walk-through

1. `Task` accepts a title in its constructor and stores it in a protected property.
2. The public `title()` method provides access to that title.
3. `DevelopmentTask extends Task`, so it inherits the constructor and `title()` method.
4. `description()` adds child-specific behavior by calling the inherited accessor.
5. The final lines create a child instance and print its description.

## Run it

From the repository root:

```bash
cd lab-poo
php examples/heritage/example.php
```

Expected output:

```text
Development task: Add task filtering
```

## Project architecture connection

Inheritance can represent a genuine “is a” relationship when multiple confirmed project types share state or behavior. Here, a development task is a teaching example of a task subtype, not a feature claim about the technical project.

## Limitation / follow-up

Deep inheritance hierarchies can make changes difficult to trace. Try adding another task subtype and consider whether composition or an interface would communicate the shared behavior more clearly.
