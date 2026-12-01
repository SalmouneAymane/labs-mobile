# Static properties and methods

## Objective

Observe a class-level property shared by instances and read it through a static method.

## Files

- `example.php` — standalone PHP demonstration.
- This tutorial — explanation and run instructions.

## Walk-through

1. `private static int $createdCount` belongs to the class, so all `ProjectTask` instances share it.
2. Each constructor increments that property and assigns the resulting value to the new object's `id`.
3. `createdCount()` is static because it reads class-level state and does not need a particular task instance.
4. The two instances display their individual descriptions, then `ProjectTask::createdCount()` displays the shared total.

## Run it

From the repository root:

```bash
cd lab-poo
php examples/statique/example.php
```

Expected output:

```text
#1 Write the project brief
#2 Review the project brief
Tasks created: 2
```

## Project architecture connection

Static members can suit behavior or data that genuinely belongs to a class rather than to one object. This counter only demonstrates shared in-process state; it is not an application-wide or persistent task identifier.

## Limitation / follow-up

The counter resets every time the script runs and is not safe for persistent IDs. A real application should use its configured persistence layer for identifiers. Try adding a static method that reports a constant task-type label, and decide whether that behavior truly needs to be static.
