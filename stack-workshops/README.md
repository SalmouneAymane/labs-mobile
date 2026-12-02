# Stack Learning Workshops

## 1. Technical Project Need

The **Blog des Lauréats** and our individual technical projects use a stack that includes Laravel, MySQL, Tailwind CSS, Preline UI, Alpine.js, authorization tools, and Test-Driven Development (TDD). This folder breaks the learning path into small, ordered workshops that can later be turned into GitHub issues.

These are workshop briefs, not issues or claims about features that already exist.

## Write and publish your own issues

The briefs in this folder are not sent to GitHub. Write each issue yourself as a `.issue.md` file inside [`issue-drafts/`](./issue-drafts/), using [`template.md`](./issue-drafts/template.md) as a format example. The publisher does not generate or edit issue text; it uses your title and body as written.

Preview drafts without publishing:

```powershell
.\stack-workshops\publish-issue-drafts.ps1 -WhatIf
```

Create the issues in `SalmouneAymane/labs-mobile` and add them to [Project 5](https://github.com/users/SalmouneAymane/projects/5/views/1):

```powershell
.\stack-workshops\publish-issue-drafts.ps1
```

The publisher requires GitHub CLI (`gh`) authentication with repository issue creation and Projects access. If needed, refresh the CLI scopes interactively with `gh auth refresh -s repo -s read:project -s project`. A local state file is stored under `.git` so rerunning the script does not recreate an issue it has already published.

## 2. Concepts and Techniques to Learn

- Laravel and Composer fundamentals
- Relational data modeling with MySQL and Eloquent
- TDD and automated tests in Laravel
- CRUD workflows, validation, and Blade
- Responsive styling with Tailwind CSS and Preline UI
- Lightweight browser interactions with Alpine.js
- Authentication, roles, permissions, and Laravel Policies
- Integration and quality checks across the stack

## 3. Expected Practical Work

Work through the briefs in order. Each file describes its goal, required deliverables, and a suggested issue title.

Every completed lab or workshop is expected to include:

- **Presentation:** `presentation.md`, with slides introducing the concepts and explaining the practical example.
- **Final lab guide:** `README.md`, with the project need, concepts, verified setup/Quick Start, practice instructions, and expected output.
- **Working example/practice:** a runnable `practice/` or `examples/` directory, verified with the documented commands.

| Order | Workshop | Main outcome |
|---|---|---|
| 1 | [Laravel foundations](./01-laravel-foundations.md) | A small Laravel page and a clear understanding of its request flow |
| 2 | [MySQL and Eloquent](./02-mysql-and-eloquent.md) | A migrated relational schema and working model relationships |
| 3 | [TDD with Laravel](./03-tdd-with-laravel.md) | Tests written and run using the Red–Green–Refactor cycle |
| 4 | [Blog CRUD and validation](./04-blog-crud-and-validation.md) | Tested article and category workflows |
| 5 | [Tailwind CSS and Preline UI](./05-tailwind-and-preline.md) | Responsive, consistent blog views |
| 6 | [Alpine.js interactions](./06-alpine-interactions.md) | Accessible lightweight interactions in Blade views |
| 7 | [Authorization with Spatie and Policies](./07-authorization-spatie-policies.md) | Tested role and resource authorization |
| 8 | [SOLID principles in PHP](./08-solid-principles-php.md) | Runnable examples demonstrating the five SOLID principles |
| 9 | [Stack integration and quality](./09-stack-integration-and-quality.md) | A verified end-to-end feature using the selected stack |

### Expected Output

Each workshop produces its own presentation, final lab guide, and working practice. The TDD workshop can use the [existing testing lab](../lab-test/testing-lab.md) as supporting material; use the [stack rationale](../stack-technique.md) as the technology reference.

### Quick Start

No application setup is prescribed here. Confirm the project's PHP, Laravel, Node.js, and package versions before creating implementation issues.
