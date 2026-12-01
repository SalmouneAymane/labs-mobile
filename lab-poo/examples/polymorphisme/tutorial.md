# Polymorphism

## Objective

Pass different concrete task types to one function through the shared `Estimable` interface and observe their different behavior.

## Files

- `example.php` — standalone PHP demonstration.
- This tutorial — explanation and run instructions.

## Walk-through

1. `Estimable` declares the two methods required by the caller.
2. `ResearchTask` and `DevelopmentTask` both implement that interface but return different labels and estimates.
3. `printEstimate(Estimable $task)` accepts either implementation without checking its concrete class.
4. The array contains both task types. The loop passes each one to the same function.
5. PHP dispatches each method call to the object's implementation, producing different output for each task.

## Run it

From the repository root:

```bash
cd lab-poo
php examples/polymorphisme/example.php
```

Expected output:

```text
Research: 2 hours
Development: 5 hours
```

## Project architecture connection

A project component can process different implementations uniformly when they share a meaningful contract. These task types and estimates are simulated examples, not estimates from the technical project.

## Limitation / follow-up

Polymorphism is useful when callers need common behavior, not just to avoid an `if` statement. Try adding another `Estimable` task type without changing `printEstimate()`.
