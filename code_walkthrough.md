# Code Walkthrough: Tic Tac Toe (PHP/JS)

## Persona: Senior Developer Mentor

This document highlights critical structural patterns applied to our PHP/JS native port.

### 1. Unified API Endpoint with Session Persistence
Unlike the React and Vue versions which held state entirely in the client's browser RAM, this implementation is heavily reliant on the backend.
```php
// From api.php
session_start();
// Fetch current state
$history = $_SESSION['tic_tac_toe_state']['history'];
```
Using `$SESSION` provides automatic "cookie-backing" to identify the client, allowing the server to remember the game state implicitly.

### 2. Client-Side Rendering with `fetch`
The HTML doesn't include forms. The `script.js` uses standard DOM logic, but it's completely detached from game logic.
```javascript
// From script.js
async function fetchState(action = null, payload = null) {
  // Asynchronous network bridge
  const response = await fetch(url, { body: JSON.stringify({...}) });
  const state = await response.json();
  render(state); // Wipe DOM and redraw based solely on Server Truth
}
```
This paradigm is often called "Server-Side State, Client-Side Rendering".

### 3. Disconnected Component Handling
Notice how in React/Vue we passed `onClick` props. In vanilla JS, we strictly attach event listeners onto dynamically created elements during the `render` pass.
```javascript
// Event binding dynamically mapped inside the loop
btn.addEventListener('click', () => handleSquareClick(index, currentSquares, winner));
```
