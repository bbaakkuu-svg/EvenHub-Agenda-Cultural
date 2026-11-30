# EvenHub — Agenda Cultural · Project Rules

## Git & GitHub Naming Conventions

### Branch names
- Always in **English**
- Format: `feature/<english-description-kebab-case>-#<issue-number(s)>`
- Multiple issues: `feature/<description>-#13-#14-#15`
- Examples:
  - ✅ `feature/js-client-side-interactivity-#13-#14-#15-#16`
  - ✅ `feature/attendee-registration-seat-reservation-#11`
  - ❌ `feature/issue-13-14-15-16-js-frontend-interactivity`

### Commit messages
- Always in **English**
- Conventional Commits format: `type(scope): description (#issue-number)`
- Types: `feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`
- Examples:
  - ✅ `feat(frontend): cookie-based user preference persistence (#15)`
  - ✅ `feat(frontend): DOM manipulation and live event filtering (#14)`
  - ❌ `feat(frontend): validación dinámica de formularios`

### Issue titles
- Always in **English**
- Format: `type(scope): short imperative description`
- Examples:
  - ✅ `feat(frontend): client-side dynamic form validation with JavaScript and regex`
  - ❌ `Validación de formularios con JS`

### PR titles
- Always in **English**
- Format matches the main commit: `type(scope): description (#issue-numbers)`

### Linking branches to issues
- Branch name **must** include `#<issue-number>` for every issue it covers
- PR body must include `Closes #<number>` for each issue being closed
- Example body footer: `Closes #13\nCloses #14\nCloses #15\nCloses #16`

## Class design

- Keep behavior-bearing classes small and cohesive. Prefer multiple short, single-responsibility classes over one or a few lengthy classes.
- Split a class when it accumulates unrelated responsibilities or becomes difficult to understand, test, or maintain. Avoid arbitrary line-count limits and artificial classes created only to make code shorter.

## Repository privacy and excluded content

- `WorkFlow/` is intentionally excluded from GitHub. Keep its tools and any evidence of using that folder local; do not remove or weaken its ignore rule, copy its contents into tracked files, or publish them through commits, issues, or pull requests.
- Do not add or publish evidence of AI use in the GitHub repository, including prompts, conversation transcripts, AI-use notes, or related generated artifacts and metadata. Keep such material outside tracked files and GitHub commits, issues, and pull requests.
