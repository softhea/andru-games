<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minimal Walker</title>
    <style>
        :root {
            color-scheme: light;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            background: radial-gradient(circle at top, #ffffff 0%, #f1f5f9 60%, #e2e8f0 100%);
            color: #0f172a;
            padding: 2rem 1rem;
        }

        h1 {
            margin: 0 0 1rem;
            font-size: clamp(1.8rem, 4vw, 2.4rem);
        }

        p.instructions {
            margin: 0 0 1.5rem;
            text-align: center;
            max-width: 420px;
            line-height: 1.5;
        }

        .game-area {
            position: relative;
            width: min(90vw, 720px);
            height: min(60vh, 420px);
            border: 3px solid #94a3b8;
            border-radius: 1rem;
            background: linear-gradient(#e2e8f0 0%, #f8fafc 70%, #cbd5f5 70%, #94a3b8 100%);
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
            overflow: hidden;
            transition: transform 0.2s ease;
        }

        .scoreboard {
            position: absolute;
            top: 18px;
            left: 18px;
            display: flex;
            gap: 1rem;
            padding: 0.6rem 0.9rem;
            background: rgba(241, 245, 249, 0.9);
            border: 1px solid rgba(148, 163, 184, 0.6);
            border-radius: 0.75rem;
            backdrop-filter: blur(6px);
            box-shadow: 0 8px 16px rgba(15, 23, 42, 0.12);
            font-size: 0.95rem;
        }

        .scoreboard .block {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
            min-width: 72px;
        }

        .scoreboard .label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
        }

        .scoreboard .value {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1e293b;
        }

        .ground {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 48px;
            background: repeating-linear-gradient(
                -45deg,
                rgba(148, 163, 184, 0.4),
                rgba(148, 163, 184, 0.4) 16px,
                rgba(148, 163, 184, 0.2) 16px,
                rgba(148, 163, 184, 0.2) 32px
            );
        }

        .figure {
            position: absolute;
            bottom: 48px;
            left: 50px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.35rem;
            color: #1e293b;
            transform: translateZ(0);
            transition: transform 0.12s ease-out;
            will-change: transform;
        }

        .figure-head {
            width: 42px;
            height: 42px;
            border: 3px solid currentColor;
            border-radius: 50%;
            background: #f8fafc;
        }

        .figure-body {
            position: relative;
            width: 0;
            height: 56px;
            border-left: 3px solid currentColor;
        }

        .figure-body::before,
        .figure-body::after {
            content: "";
            position: absolute;
            top: 16px;
            width: 48px;
            height: 0;
            border-top: 3px solid currentColor;
            transform-origin: center left;
        }

        .figure-body::before {
            transform: rotate(15deg);
        }

        .figure-body::after {
            transform: rotate(-15deg);
        }

        .figure-legs {
            display: flex;
            gap: 0.35rem;
        }

        .leg {
            position: relative;
            width: 0;
            height: 52px;
            border-left: 3px solid currentColor;
            transform-origin: top;
        }

        .leg::after {
            content: "";
            position: absolute;
            bottom: -4px;
            left: -6px;
            width: 16px;
            height: 6px;
            border-radius: 6px;
            border: 3px solid currentColor;
            border-top: none;
        }

        .figure.walking .leg:nth-child(1) {
            animation: walk-swing 0.32s infinite alternate;
        }

        .figure.walking .leg:nth-child(2) {
            animation: walk-swing 0.32s infinite alternate reverse;
        }

        .figure.walking .figure-body::before {
            animation: arm-swing 0.32s infinite alternate;
        }

        .figure.walking .figure-body::after {
            animation: arm-swing 0.32s infinite alternate reverse;
        }

        .figure.hit {
            animation: hit-flash 0.32s ease;
        }

        @keyframes walk-swing {
            from {
                transform: rotate(15deg);
            }
            to {
                transform: rotate(-15deg);
            }
        }

        @keyframes arm-swing {
            from {
                transform: rotate(20deg);
            }
            to {
                transform: rotate(-20deg);
            }
        }

        @keyframes hit-flash {
            0% {
                filter: none;
            }
            50% {
                filter: brightness(1.25);
            }
            100% {
                filter: none;
            }
        }

        .obstacle {
            position: absolute;
            bottom: 48px;
            left: 0;
            width: 42px;
            background: linear-gradient(180deg, #f87171 0%, #dc2626 100%);
            border-radius: 0.6rem 0.6rem 0.3rem 0.3rem;
            border: 2px solid rgba(220, 38, 38, 0.4);
            box-shadow: 0 10px 18px rgba(220, 38, 38, 0.25);
            transform: translateX(0);
            will-change: transform;
        }

        .obstacle::after {
            content: "";
            position: absolute;
            top: 8px;
            left: 50%;
            width: 50%;
            height: 6px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.35);
            transform: translateX(-50%);
        }

        .game-area.shake {
            animation: shake 0.4s ease;
        }

        @keyframes shake {
            0% {
                transform: translateX(0);
            }
            20% {
                transform: translateX(-6px);
            }
            40% {
                transform: translateX(6px);
            }
            60% {
                transform: translateX(-4px);
            }
            80% {
                transform: translateX(4px);
            }
            100% {
                transform: translateX(0);
            }
        }

        .hud {
            margin-top: 1.5rem;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem;
            color: #475569;
        }

        .hud span {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.6rem 1rem;
            border-radius: 999px;
            background: rgba(148, 163, 184, 0.18);
            border: 1px solid rgba(148, 163, 184, 0.35);
            font-size: 0.95rem;
            letter-spacing: 0.01em;
        }

        .key {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2rem;
            padding: 0.2rem 0.55rem;
            border-radius: 0.5rem;
            background: #fff;
            border: 1px solid rgba(148, 163, 184, 0.8);
            font-weight: 600;
            color: #1f2937;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
        }

        @media (max-width: 600px) {
            .game-area {
                height: 320px;
            }

            .figure-head {
                width: 36px;
                height: 36px;
            }

            .figure-body {
                height: 48px;
            }

            .leg {
                height: 44px;
            }

            .ground {
                height: 40px;
            }
        }
    </style>
</head>
<body>
    <h1>Minimal Walker</h1>
    <p class="instructions">Use the arrow keys or A/D to walk and dodge, and the space bar or W to jump over the red blocks. Stay inside the border and chase a high score!</p>
    <div class="game-area" id="game-area" role="application" aria-label="Minimalist walking area">
        <div class="scoreboard" aria-live="polite">
            <div class="block">
                <span class="label">Score</span>
                <span class="value" id="score-value">0</span>
            </div>
            <div class="block">
                <span class="label">Best</span>
                <span class="value" id="best-value">0</span>
            </div>
        </div>
        <div class="figure" id="figure" aria-live="off">
            <div class="figure-head"></div>
            <div class="figure-body"></div>
            <div class="figure-legs">
                <div class="leg"></div>
                <div class="leg"></div>
            </div>
        </div>
        <div class="ground"></div>
    </div>
    <div class="hud">
        <span><span class="key">←</span>/<span class="key">→</span> Move</span>
        <span><span class="key">A</span>/<span class="key">D</span> Move</span>
        <span><span class="key">Space</span>/<span class="key">W</span> Jump</span>
    </div>

    <script>
        const figure = document.getElementById('figure');
        const gameArea = document.getElementById('game-area');
        const scoreValue = document.getElementById('score-value');
        const bestValue = document.getElementById('best-value');

        const GROUND_HEIGHT = 48;
        const START_X = 60;

        const state = {
            x: START_X,
            y: 0,
            vy: 0,
            width: 0,
            height: 0,
            maxX: 0,
            grounded: true
        };

        const inputs = {
            left: false,
            right: false
        };

        const config = {
            speed: 240,
            jumpStrength: 680,
            gravity: 1_550,
            scoreRate: 55,
            obstacleSpeed: 220,
            obstacleSpeedGain: 0.32,
            spawnInterval: [1.05, 2.35],
            obstacleWidth: [24, 46],
            obstacleHeight: [38, 84],
            recoveryTime: 520
        };

        const obstacles = [];
        let spawnTimer = 0;
        let lastTime = 0;
        let score = 0;
        let bestScore = Number(localStorage.getItem('minimalWalkerBest')) || 0;
        let recovering = false;

        function clamp(value, min, max) {
            return Math.min(Math.max(value, min), max);
        }

        function randomBetween(min, max) {
            return Math.random() * (max - min) + min;
        }

        function cacheDimensions() {
            const rect = figure.getBoundingClientRect();
            const areaRect = gameArea.getBoundingClientRect();
            state.width = rect.width;
            state.height = rect.height;
            state.maxX = Math.max(12, areaRect.width - rect.width - 20);
            state.x = clamp(state.x, 12, state.maxX);
        }

        function updateFigurePosition() {
            figure.style.transform = `translate(${state.x}px, -${state.y}px)`;
        }

        function setWalking(isWalking) {
            if (isWalking) {
                figure.classList.add('walking');
            } else {
                figure.classList.remove('walking');
            }
        }

        function updateScoreDisplay() {
            scoreValue.textContent = Math.floor(score);
            bestValue.textContent = Math.floor(bestScore);
        }

        function handleKeyDown(event) {
            switch (event.key) {
                case 'ArrowLeft':
                case 'a':
                case 'A':
                    inputs.left = true;
                    event.preventDefault();
                    break;
                case 'ArrowRight':
                case 'd':
                case 'D':
                    inputs.right = true;
                    event.preventDefault();
                    break;
                case 'ArrowUp':
                case 'w':
                case 'W':
                case ' ':
                    if (recovering) {
                        event.preventDefault();
                        break;
                    }

                    if (state.grounded) {
                        state.vy = config.jumpStrength;
                        state.grounded = false;
                    }
                    event.preventDefault();
                    break;
                case 'r':
                case 'R':
                    resetRun();
                    event.preventDefault();
                    break;
                default:
                    break;
            }
        }

        function handleKeyUp(event) {
            switch (event.key) {
                case 'ArrowLeft':
                case 'a':
                case 'A':
                    inputs.left = false;
                    event.preventDefault();
                    break;
                case 'ArrowRight':
                case 'd':
                case 'D':
                    inputs.right = false;
                    event.preventDefault();
                    break;
                default:
                    break;
            }
        }

        function spawnObstacle() {
            const obstacle = document.createElement('div');
            obstacle.className = 'obstacle';

            const width = randomBetween(config.obstacleWidth[0], config.obstacleWidth[1]);
            const height = randomBetween(config.obstacleHeight[0], config.obstacleHeight[1]);
            obstacle.style.width = `${width}px`;
            obstacle.style.height = `${height}px`;

            obstacle.style.transform = `translateX(${gameArea.clientWidth + width}px)`;

            gameArea.appendChild(obstacle);

            obstacles.push({
                element: obstacle,
                width,
                height,
                x: gameArea.clientWidth + width,
                passed: false
            });
        }

        function clearObstacles() {
            for (const obstacle of obstacles) {
                obstacle.element.remove();
            }
            obstacles.length = 0;
        }

        function updateObstacles(delta) {
            if (!recovering) {
                spawnTimer -= delta;
            }

            const speed = config.obstacleSpeed + config.obstacleSpeedGain * score;

            if (!recovering && spawnTimer <= 0) {
                spawnObstacle();
                spawnTimer = randomBetween(config.spawnInterval[0], config.spawnInterval[1]);
            }

            for (let i = obstacles.length - 1; i >= 0; i--) {
                const obstacle = obstacles[i];
                obstacle.x -= speed * delta;
                obstacle.element.style.transform = `translateX(${obstacle.x}px)`;

                if (!obstacle.passed && obstacle.x + obstacle.width < state.x) {
                    obstacle.passed = true;
                    score += 35;
                    updateScoreDisplay();
                }

                if (obstacle.x + obstacle.width < -60) {
                    obstacle.element.remove();
                    obstacles.splice(i, 1);
                    continue;
                }

                if (!recovering && checkCollision(obstacle)) {
                    triggerGameOver();
                    break;
                }
            }
        }

        function checkCollision(obstacle) {
            const figureLeft = state.x;
            const figureRight = figureLeft + state.width;
            const figureBottom = state.y;
            const figureTop = figureBottom + state.height;

            const obstacleLeft = obstacle.x;
            const obstacleRight = obstacleLeft + obstacle.width;
            const obstacleBottom = 0;
            const obstacleTop = obstacle.height;

            const overlapX = figureRight > obstacleLeft && figureLeft < obstacleRight;
            const overlapY = figureTop > obstacleBottom && figureBottom < obstacleTop;

            return overlapX && overlapY;
        }

        function triggerGameOver() {
            recovering = true;

            figure.classList.add('hit');
            gameArea.classList.add('shake');

            const roundedScore = Math.floor(score);
            if (roundedScore > bestScore) {
                bestScore = roundedScore;
                localStorage.setItem('minimalWalkerBest', String(bestScore));
            }

            score = 0;
            updateScoreDisplay();

            clearObstacles();
            resetPlayer();

            window.setTimeout(() => {
                recovering = false;
                figure.classList.remove('hit');
                gameArea.classList.remove('shake');
                spawnTimer = randomBetween(config.spawnInterval[0], config.spawnInterval[1]);
            }, config.recoveryTime);
        }

        function resetPlayer() {
            inputs.left = false;
            inputs.right = false;
            state.x = START_X;
            state.y = 0;
            state.vy = 0;
            state.grounded = true;
            setWalking(false);
            updateFigurePosition();
        }

        let previousMoving = false;

        function gameLoop(timestamp) {
            const delta = Math.min(0.032, (timestamp - lastTime) / 1000) || 0;
            lastTime = timestamp;

            const movingLeft = inputs.left && !inputs.right;
            const movingRight = inputs.right && !inputs.left;

            if (!recovering) {
                if (movingLeft) {
                    state.x -= config.speed * delta;
                }
                if (movingRight) {
                    state.x += config.speed * delta;
                }

                state.x = clamp(state.x, 12, state.maxX);

                if (!state.grounded) {
                    state.vy -= config.gravity * delta;
                    state.y += state.vy * delta;

                    if (state.y <= 0) {
                        state.y = 0;
                        state.vy = 0;
                        state.grounded = true;
                    }
                }

                if (state.grounded && (movingLeft || movingRight)) {
                    score += delta * (config.scoreRate * 1.4);
                } else {
                    score += delta * config.scoreRate * 0.6;
                }
                updateScoreDisplay();
            } else {
                if (!state.grounded) {
                    state.vy -= config.gravity * delta;
                    state.y = Math.max(0, state.y + state.vy * delta);
                    if (state.y === 0) {
                        state.vy = 0;
                        state.grounded = true;
                    }
                }
            }

            const isWalking = !recovering && state.grounded && (movingLeft || movingRight);
            if (isWalking !== previousMoving) {
                setWalking(isWalking);
                previousMoving = isWalking;
            }

            updateObstacles(delta);
            updateFigurePosition();

            window.requestAnimationFrame(gameLoop);
        }

        function init() {
            cacheDimensions();
            resetPlayer();
            updateScoreDisplay();
            spawnTimer = randomBetween(config.spawnInterval[0], config.spawnInterval[1]);

            window.addEventListener('resize', () => {
                cacheDimensions();
                updateFigurePosition();
            });
            window.addEventListener('keydown', handleKeyDown, { passive: false });
            window.addEventListener('keyup', handleKeyUp, { passive: false });

            window.requestAnimationFrame((time) => {
                lastTime = time;
                gameLoop(time);
            });
        }

        function resetRun() {
            score = 0;
            updateScoreDisplay();
            clearObstacles();
            resetPlayer();
            spawnTimer = randomBetween(config.spawnInterval[0], config.spawnInterval[1]);
            recovering = false;
            figure.classList.remove('hit');
            gameArea.classList.remove('shake');
        }

        window.addEventListener('load', init);
    </script>
</body>
</html>
