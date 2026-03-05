# QA Test Plan (PHP/JS Web App)

## Persona: QA Architect

### Unit Test Patterns
Use PHPUnit to mock the `$_SESSION` superglobal and test API functions.
- `calculateWinner(squares)`: Mock arrays of length 9 and assert the output associative array correctly captures the winning tuple vs `null`.
- `handlePlay(index)`: Verify the session array depth increments under normal plays, and truncates correctly when jumping backwards in history.

### Integration Test Scenarios
- **API Endpoint Sanity**: Use `curl` or Postman to dispatch a `{"action":"reset"}` POST to `api.php`. Assert HTTP 200 JSON reflection with `currentMove: 0`.

### E2E Test Flows with User Stories
Testing browsers natively or via Cypress script.
- **User Story**: As a user, I want the web application to recall my state even if I accidentally refresh the page.
  - **Steps**:
    1. Run `php -S localhost:8000`
    2. Open browser, click top-left (X).
    3. Click top-middle (O).
    4. Press **F5 (Refresh)**.
    5. Verify the Board immediately reflects the "X" and "O" placements without restarting.
    6. Complete game until a win.
    7. Click history buttons; verify JS fetch successfully swaps historical states instantly.

### CI/CD Pipeline Configuration (Proposed)
```yaml
name: PHP Linting CI
on: [push, pull_request]
jobs:
  build:
    runs-on: ubuntu-latest
    steps:
    - uses: actions/checkout@v3
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.2'
    - name: PHP Syntax Check
      run: php -l api.php
```
