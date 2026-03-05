# ADR 001: Initial Architecture (PHP / JS)

## Persona: Architecture Auditor

### Status
Accepted

### Context
We need to build a Tic Tac Toe web app using PHP for the backend and HTML/CSS/JS for the frontend that mirrors the premium aesthetic and time-travel functionality of the React/Vue implementations. 

### Decision
- **Pattern Chosen**: API-driven Single Page Application (SPA).
- **Backend (PHP)**: We will create a single `api.php` file acting as a stateless API (structurally), but utilizing `$_SESSION` to persist the state of the game across HTTP requests. It will parse JSON from the body, perform mutations on the game state (playing a move, jumping to a move, determining a winner), and return a JSON dump of the entire state.
- **Frontend (Vanilla JS)**: We will use the built-in `fetch` API to query `api.php`. The frontend is "dumb" and purely functional; it takes the JSON representation of the `board` and draws it, mapping CSS classes natively. It stores *no* state locally other than what the DOM intrinsically remembers between renders.
- **Styling**: Pure CSS Variables imported identically from the previous React stack to guarantee UI parity.

### Consequences
- Requires a PHP webserver environment to run (`php -S localhost:8000`).
- True separation of concerns (Logic on server, UI on client).
- Requires asynchronous error handling in JS.
