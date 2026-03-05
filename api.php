<?php
session_start();

// Enable JSON errors
header('Content-Type: application/json');

// Initialize State if not exists
if (!isset($_SESSION['tic_tac_toe_state'])) {
    resetState();
}

// Read JSON Input (Fetch POST body)
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

// Process Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $input) {
    $action = $input['action'] ?? null;

    if ($action === 'play') {
        $index = $input['index'];
        handlePlay($index);
    } elseif ($action === 'jump') {
        $move = $input['move'];
        handleJump($move);
    } elseif ($action === 'reset') {
        resetState();
    }
}

// Compute Derived State and Return Data
echo json_encode(getState());

// --- Helper Functions ---

function resetState() {
    $_SESSION['tic_tac_toe_state'] = [
        'history' => [array_fill(0, 9, null)],
        'currentMove' => 0
    ];
}

function handlePlay($index) {
    $state = &$_SESSION['tic_tac_toe_state'];
    $history = $state['history'];
    $currentMove = $state['currentMove'];
    
    // Get squares at current time
    $currentSquares = $history[$currentMove];
    
    // Check for win before allowing move
    $winData = calculateWinner($currentSquares);
    if ($currentSquares[$index] !== null || $winData['winner'] !== null) {
        return;
    }
    
    // Determine player
    $isXNext = ($currentMove % 2 === 0);
    $currentSquares[$index] = $isXNext ? 'X' : 'O';
    
    // Truncate future history if jumping back
    $newHistory = array_slice($history, 0, $currentMove + 1);
    $newHistory[] = $currentSquares; // append new move array
    
    // Save to session
    $state['history'] = $newHistory;
    $state['currentMove']++;
}

function handleJump($move) {
    $state = &$_SESSION['tic_tac_toe_state'];
    if ($move >= 0 && $move < count($state['history'])) {
        $state['currentMove'] = $move;
    }
}

function getState() {
    $state = $_SESSION['tic_tac_toe_state'];
    $history = $state['history'];
    $currentMove = $state['currentMove'];
    $currentSquares = $history[$currentMove];
    
    $isXNext = ($currentMove % 2 === 0);
    $winData = calculateWinner($currentSquares);
    
    // Calculate draw (no winner, array entirely filled)
    $isFull = true;
    foreach ($currentSquares as $sq) {
        if ($sq === null) {
            $isFull = false;
            break;
        }
    }
    $isDraw = ($winData['winner'] === null && $isFull);
    
    return [
        'history' => $history,
        'currentMove' => $currentMove,
        'isXNext' => $isXNext,
        'winner' => $winData['winner'],
        'winningLine' => $winData['line'],
        'isDraw' => $isDraw
    ];
}

function calculateWinner($squares) {
    $lines = [
        [0, 1, 2], [3, 4, 5], [6, 7, 8], // Rows
        [0, 3, 6], [1, 4, 7], [2, 5, 8], // Cols
        [0, 4, 8], [2, 4, 6]             // Diagonals
    ];
    
    foreach ($lines as $line) {
        $a = $line[0]; $b = $line[1]; $c = $line[2];
        if ($squares[$a] && $squares[$a] === $squares[$b] && $squares[$a] === $squares[$c]) {
            return ['winner' => $squares[$a], 'line' => $line];
        }
    }
    return ['winner' => null, 'line' => null];
}
