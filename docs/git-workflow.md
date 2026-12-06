# Git workflow: feature branches and reviewed pull requests

| Member | GitHub | Role |
| --- | --- | --- |
| Abdullah Almutairi | [@Almutairi0](https://github.com/Almutairi0) | Front end, repository owner |
| Abdulaziz Altamimi | [@mr9ala6h](https://github.com/mr9ala6h) | Back end |

Rules: nobody pushes to `main` directly. Every branch becomes a pull request, the **other** member
reviews it (leave at least one real comment or question), approves it, and it is merged with a merge
commit. Each member commits from their own computer with their own Git identity, so GitHub shows who
did what.

Commands below are for Git Bash (Windows) or a terminal. `gh` is the [GitHub CLI](https://cli.github.com/);
you can do the same steps on github.com instead.

## 0. One-time setup

**Each member, on their own computer** (use the email that is on your GitHub account):

```bash
# Abdullah
git config --global user.name  "Almutairi0"
git config --global user.email "your-github-email@example.com"

# Abdulaziz
git config --global user.name  "mr9ala6h"
git config --global user.email "az14ssf@gmail.com"
```

**Abdullah** creates the repository and invites Abdulaziz:

```bash
gh repo create Almutairi0/mizan --public --description "SENG 362 group project: personal budget and expense tracker"
gh api -X PUT repos/Almutairi0/mizan/collaborators/mr9ala6h -f permission=push
```

Abdulaziz accepts the invitation from his email or github.com/notifications.

In Settings > Branches, add a rule for `main`: "Require a pull request before merging" with 1 approval.

**Both** unzip the project to a separate folder (for example `~/mizan-src`) and clone the empty repo:

```bash
git clone https://github.com/Almutairi0/mizan.git ~/mizan
cd ~/mizan
```

**Abdullah** makes the first commit on `main` (before the branch rule is switched on, or with the
rule's bypass), so branches have something to start from:

```bash
cp ~/mizan-src/README.md ~/mizan-src/.gitignore ~/mizan-src/index.php .
git add . && git commit -m "Initial commit: README, gitignore, root redirect"
git push origin main
```

## 1. The loop for every branch

```bash
git switch main && git pull                 # start from the latest main
git switch -c feature/<name>                # new branch
# copy or write the files for this branch (list below), test, then:
git add <files>
git commit -m "<what and why>"
git push -u origin feature/<name>
gh pr create --base main --title "<title>" --body "<what changed, how to test>"
```

The reviewer:

```bash
gh pr checkout <number>                     # run it locally
gh pr review <number> --comment --body "<question or suggestion>"
gh pr review <number> --approve --body "Tested locally, works."
gh pr merge <number> --merge --delete-branch
```

Commit in small steps where you can (for example one commit per model or per view) rather than one
big commit per branch.

## 2. Branches, owners and files

Do them roughly in this order. A front-end branch can start as soon as the back-end branch it needs
is merged.

| # | Branch | Owner | Reviewer | Files (from `~/mizan-src`) |
| --- | --- | --- | --- | --- |
| 1 | `feature/db-schema` | Abdulaziz | Abdullah | `database/` |
| 2 | `feature/core-mvc` | Abdulaziz | Abdullah | `public/index.php`, `app/core/`, `app/config/`, `app/.htaccess` |
| 3 | `feature/layout-and-styles` | Abdullah | Abdulaziz | `app/views/layouts/`, `app/views/errors/`, `public/assets/css/` |
| 4 | `feature/auth-backend` | Abdulaziz | Abdullah | `app/models/User.php`, `app/controllers/AuthController.php`, `app/controllers/ErrorController.php` |
| 5 | `feature/auth-views` | Abdullah | Abdulaziz | `app/views/auth/` |
| 6 | `feature/transactions-backend` | Abdulaziz | Abdullah | `app/models/Category.php`, `app/models/Transaction.php`, `app/controllers/TransactionController.php`, `app/controllers/CategoryController.php`, `app/controllers/DashboardController.php` |
| 7 | `feature/crud-views` | Abdullah | Abdulaziz | `app/views/dashboard/`, `app/views/transactions/`, `app/views/categories/` |
| 8 | `feature/js-validation` | Abdullah | Abdulaziz | `public/assets/js/` |
| 9 | `feature/tests` | Abdullah | Abdulaziz | `tests/` |
| 10 | `feature/lighthouse-fixes` | Both | Both | `public/.htaccess`, meta description in `app/views/layouts/header.php` (see `docs/lighthouse-improvements.md`) |

Example for branch 1 (Abdulaziz):

```bash
git switch main && git pull
git switch -c feature/db-schema
cp -r ~/mizan-src/database .
git add database
git commit -m "Add database schema: users, categories, transactions, demo data"
git push -u origin feature/db-schema
gh pr create --base main --title "Database schema" --body "Creates budget_tracker with 3 tables, foreign keys and demo data. Test: import in phpMyAdmin."
```

## 3. Evidence for the report

- Screenshot of the Pull requests tab (filter: Closed) showing all 10 merged PRs with approvals.
- Screenshot of Insights > Contributors or Network for the contribution table.
- Copy the PR numbers into the "Pull requests opened" column of the contribution table.
