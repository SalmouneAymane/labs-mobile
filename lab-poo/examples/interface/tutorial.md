# Interface

## Objective

Define a contract for reading and updating a task status, then implement that contract in a class.

## Files

- `example.php` — standalone PHP demonstration.
- This tutorial — explanation and run instructions.

## Walk-through

1. `StatusTrackable` declares `getStatus()` and `moveTo()`. An interface specifies method signatures, not the object's stored status.
2. `ProjectTaskStatus implements StatusTrackable`, so PHP requires the class to provide both methods.
3. The class stores its current status in a private property.
4. `moveTo()` checks a proposed value against the supported statuses and throws `InvalidArgumentException` for an unknown value.
5. The final calls move the task to `in progress` and print the value returned by `getStatus()`.

## Run it

From the repository root:

```bash
cd lab-poo
php examples/interface/example.php
```

Expected output:

```text
Task status: in progress
```

## Project architecture connection

An interface can describe behavior needed by several components, such as a status reader or a storage adapter. This simulated task status is not connected to the technical project's actual requirements.

## Limitation / follow-up

The interface does not guarantee that every implementation uses the same transition rules. Try implementing a second class and decide which rules belong in each class or in a shared service.
