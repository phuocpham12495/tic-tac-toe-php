# API Endpoint Documentation (PHP)

## Persona: Technical Writer

This internal PHP application utilizes a single JSON endpoint that handles multiplexed requests based on an `action` payload value.

### `api.php` 
Main interface resolving state mutations via Session. Returns `200 OK` and a full State DTO (Data Transfer Object) unconditionally on success.

**Initial State Query**
- **Method**: GET
- **Path**: `/api.php`
- **Response Schema**:
  ```json
  {
    "history": [ [null, null, null, null, null, null, null, null, null] ],
    "currentMove": 0,
    "isXNext": true,
    "winner": null,
    "winningLine": null,
    "isDraw": false
  }
  ```

**Execute Move Mutation**
- **Method**: POST
- **Path**: `/api.php`
- **Request Body**:
  ```json
  {
    "action": "play",
    "index": 4
  }
  ```
- **Response**: The updated State DTO.

**Execute Time-Travel Mutation**
- **Method**: POST
- **Path**: `/api.php`
- **Request Body**:
  ```json
  {
    "action": "jump",
    "move": 1
  }
  ```
- **Response**: State DTO reflecting the time-travel parameters. (Does not mutate the `history` length, but resets `currentMove`).
