# lab-poo

## 1. Technical Project Need

Object-oriented programming helps organize a PHP project into classes with clear responsibilities. This lab introduces six requested concepts through small, runnable examples.

The brief does not describe the technical project's actual requirements or provide application source code. The examples therefore use a **simulated project task workflow** to make the concepts concrete. They are standalone demonstrations, not features integrated into the project. Adapt their names and behavior to a requirement confirmed by the project brief before presenting them as a project solution.

## 2. Concepts and Techniques to Learn

- **Abstract classes:** provide shared structure while requiring subclasses to implement selected behavior.
- **Interfaces:** define a contract that implementing classes must follow.
- **Inheritance:** reuse and extend the behavior of a parent class.
- **Polymorphism:** work with different implementations through one shared contract.
- **Encapsulation:** protect an object's state and expose controlled operations.
- **Static properties and methods:** store or perform class-level behavior shared by instances.

## 3. Expected Practical Work

Run one focused example for each concept and explain how its code relates to a possible project task workflow:

| Topic | Example | What to observe |
|---|---|---|
| Abstract class | A development task implements an abstract task category | Shared task data and a required subclass method |
| Interface | A task status class implements `StatusTrackable` | The class provides every method in the contract |
| Inheritance | A development task extends a base task | The child reuses the parent's title and accessor |
| Polymorphism | Research and development tasks implement `Estimable` | One function handles both types and calls their different estimates |
| Encapsulation | A task controls its own status transitions | Invalid transitions are rejected; callers cannot set the private status |
| Static members | Task instances share a class-level creation counter | A static method reads a static property without an instance |

### Quick Start

Requirements: PHP 8.0 or later. These examples were checked with PHP 8.5.12.

From the repository root, enter the lab directory and check PHP:

```bash
cd lab-poo
php -v
```

Run a PHP Hello World:

```bash
php -r "echo 'Hello, PHP!', PHP_EOL;"
```

Run each example from the `lab-poo` directory:

```bash
php examples/classe-abstraite/example.php
php examples/interface/example.php
php examples/heritage/example.php
php examples/polymorphisme/example.php
php examples/encapsulation/example.php
php examples/statique/example.php
```

Each example folder contains a `tutorial.md` with an explanation, run command, expected output, and a limitation or follow-up exercise. The presentation outline is available in [presentation.md](./presentation.md).

## 4. Presentation Guidance

Before presenting a practical application of a concept, identify a real requirement from the technical project and explain the connection. If no such requirement is available, keep the example identified as a simulation and leave the project's problem and proposed solution as placeholders.
