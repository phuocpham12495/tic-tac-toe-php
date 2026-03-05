document.addEventListener('DOMContentLoaded', () => {
    const boardElement = document.getElementById('board');
    const statusElement = document.getElementById('status-label');
    const historyElement = document.getElementById('history-list');

    // Fetch state from PHP on load
    fetchState();

    async function fetchState(action = null, payload = null) {
        try {
            const url = 'api.php';
            const options = {
                method: action ? 'POST' : 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            };

            if (action) {
                options.body = JSON.stringify({ action, ...payload });
            }

            const response = await fetch(url, options);
            const state = await response.json();
            render(state);
        } catch (error) {
            console.error("Error communicating with PHP backend:", error);
            statusElement.textContent = "Error loading game.";
        }
    }

    function render(state) {
        const { history, currentMove, isXNext, winner, winningLine, isDraw } = state;
        const currentSquares = history[currentMove];

        // 1. Render Status
        statusElement.className = 'status'; // Reset classes
        if (winner) {
            statusElement.textContent = `Winner: ${winner}`;
            statusElement.classList.add('color-win');
        } else if (isDraw) {
            statusElement.textContent = "Draw!";
            statusElement.classList.add('color-o');
        } else {
            statusElement.textContent = `Next player: ${isXNext ? 'X' : 'O'}`;
            statusElement.classList.add(`color-${isXNext ? 'x' : 'o'}`);
        }

        // 2. Render Board
        boardElement.innerHTML = '';
        currentSquares.forEach((square, index) => {
            const btn = document.createElement('button');
            btn.className = 'square';
            if (square) {
                btn.textContent = square;
                btn.classList.add(`color-${square.toLowerCase()}`);
            }
            if (winningLine && winningLine.includes(index)) {
                btn.classList.add('winning');
            }
            btn.addEventListener('click', () => handleSquareClick(index, currentSquares, winner));
            boardElement.appendChild(btn);
        });

        // 3. Render History
        historyElement.innerHTML = '';
        history.forEach((_, moveIndex) => {
            const li = document.createElement('li');
            const btn = document.createElement('button');
            btn.className = `history-btn ${moveIndex === currentMove ? 'active' : ''}`;
            btn.textContent = moveIndex === 0 ? 'Go to game start' : `Go to move #${moveIndex}`;
            btn.addEventListener('click', () => jumpTo(moveIndex));

            li.appendChild(btn);
            historyElement.appendChild(li);
        });
    }

    function handleSquareClick(index, currentSquares, winner) {
        if (currentSquares[index] || winner) {
            return; // Ignore if already played or game over
        }
        fetchState('play', { index });
    }

    function jumpTo(move) {
        fetchState('jump', { move });
    }
});
