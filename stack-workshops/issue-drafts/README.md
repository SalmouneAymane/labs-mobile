# Writing Issue Drafts

Write the title and full issue description yourself. Save each draft as a separate file ending in `.issue.md`, for example `article-crud.issue.md`.

Use the format in [`template.md`](./template.md):

```markdown
---
title: "Your issue title"
---

Your issue description, written by you.
```

The publisher reads only `*.issue.md` files. It does not generate, rewrite, or add content to the issue title or body. The template is not published.

From the repository root, preview what would be published:

```powershell
.\stack-workshops\publish-issue-drafts.ps1 -WhatIf
```

Publish the drafts to the configured repository and Project board:

```powershell
.\stack-workshops\publish-issue-drafts.ps1
```

The script records created issue URLs and board status under the repository's `.git` directory, not in the draft files.
