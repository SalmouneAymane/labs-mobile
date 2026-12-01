# Encapsulation

## Objective

Protect an object's status and let callers change it only through operations that enforce valid transitions.

## Files

- `example.php` — standalone PHP demonstration.
- This tutorial — explanation and run instructions.

## Walk-through

1. `Task` stores `status` in a private property. Code outside the class cannot assign to it directly.
2. `start()` accepts only a task in the `todo` state; `complete()` accepts only a task in the `in progress` state.
3. An invalid `complete()` call throws `LogicException`. The example catches that expected failure at the script boundary and displays its message.
4. The task then follows the valid `start()` and `complete()` operations.
5. `status()` exposes the current value without giving callers permission to modify it.

## Run it

From the repository root:

```bash
cd lab-poo
php examples/encapsulation/example.php
```

Expected output:

```text
Rejected: A task must be started before it can be completed.
Task status: done
```

## Project architecture connection

Encapsulation is useful for protecting state that must follow project rules, such as a workflow status. These transition rules are part of the teaching simulation and must be replaced with confirmed project rules before reuse.

## Limitation / follow-up

This class keeps state only in memory. Try adding a transition back to `todo` only if the real workflow allows it, and test that invalid transitions remain rejected.
