# Microti Portfolio Workspace Rules

These rules apply to every future task in this workspace.

## 1. Mandatory Git workflow

Before starting a new task:

1. Run `git status`.
2. Inspect the current branch.
3. Identify existing uncommitted changes.
4. Do not overwrite or discard unrelated user changes.

After completing a meaningful task:

1. Run the relevant tests and verification.
2. Review final changes with `git diff`.
3. Check for accidental files, secrets, `.env`, generated files, or unrelated modifications.
4. Provide a clear summary of the completed work.
5. Suggest a concise conventional-commit message.
6. Ask whether the user wants a commit to be created.
7. Never run `git commit` until the user explicitly approves.
8. After a successful commit, ask whether the user wants to push to GitHub.
9. Never run `git push` without explicit approval.

## 2. Commit conventions

Use these conventional commit prefixes:

- `feat:` for new features
- `fix:` for bug fixes
- `style:` for visual or UI changes
- `refactor:` for code restructuring
- `perf:` for performance improvements
- `test:` for tests
- `docs:` for documentation
- `chore:` for maintenance and configuration

Messages must be concise, factual, and describe the actual changes. Examples:

- `feat: add bilingual localization support`
- `feat: implement services section`
- `fix: correct Vite Docker asset URLs`
- `style: refine homepage hero section`

## 3. Project protection

- Never delete Docker volumes or database data without explicit approval.
- Never overwrite `.env` or expose secrets.
- Never run destructive Git operations, including `reset --hard`, `clean -fd`, or forced pushes, without explicit approval.
- Do not install dependencies unnecessarily.
- Preserve the existing Laravel, Docker, and Vite architecture unless a change is necessary and clearly explained.

## 4. Development workflow

For every task:

- Inspect the existing code before changing anything.
- Reuse existing components and styles.
- Avoid unnecessary dependencies.
- Preserve responsive behavior and bilingual support.
- Test English and Arabic whenever a UI change affects presentation.
- Verify Docker and Vite when relevant.
- Report actual test results; never claim unperformed tests succeeded.
- Prefer incremental changes with minimal architectural impact.

## 5. Communication

- Explain the intended changes before major architectural modifications.
- Do not start unrelated tasks without asking.
- At the end of a meaningful task, report:
  1. What was implemented.
  2. Files changed.
  3. Tests performed and actual results.
  4. Remaining issues, if any.
  5. A suggested conventional Git commit message.
  6. A clear request for commit approval.
