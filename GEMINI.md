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
