<!DOCTYPE html>
<html lang="ur">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Aviator Pro - Real Crash Game</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }

        :root {
            --bg-deep: #0a0c12;
            --card-dark: #11141f;
            --aviator-red: #ff3b4a;
            --aviator-green: #2dd4bf;
            --gold: #fbbf24;
            --graph-bg: #010101;
        }

        body {
            background: radial-gradient(circle at 20% 30%, #0b0e17, #030507);
            color: #f0f3fa;
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            padding: 0;
            overflow: hidden;
            height: 100vh;
        }

        .app-container {
            max-width: 500px;
            margin: 0 auto;
            height: 100vh;
            background: rgba(5, 7, 14, 0.85);
            backdrop-filter: blur(2px);
            display: flex;
            flex-direction: column;
            border-left: 1px solid rgba(45, 212, 191, 0.2);
            border-right: 1px solid rgba(45, 212, 191, 0.2);
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.6);
        }

        /* Top Header */
        .game-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 20px;
            background: rgba(0, 0, 0, 0.6);
            border-bottom: 1px solid rgba(45, 212, 191, 0.4);
        }

        .logo-glow {
            font-weight: 800;
            font-size: 1.7rem;
            background: linear-gradient(135deg, #ff3b4a, #f97316);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.5px;
            text-shadow: 0 0 8px rgba(255, 59, 74, 0.3);
        }

        .wallet-card {
            background: #010103cc;
            backdrop-filter: blur(8px);
            border-radius: 50px;
            padding: 6px 18px;
            border: 1px solid #2dd4bf40;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .wallet-icon {
            color: var(--gold);
            font-size: 1rem;
        }

        #wallet_bal {
            font-weight: 700;
            font-size: 1.3rem;
            color: #ffe484;
            letter-spacing: 1px;
        }

        /* Game Area */
        .game-stage {
            position: relative;
            margin: 12px 16px;
            background: var(--graph-bg);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.7), inset 0 1px 0 rgba(255, 255, 255, 0.05);
            border: 1px solid #2c2f3f;
        }

        #gameCanvas {
            width: 100%;
            height: 280px;
            display: block;
            background: radial-gradient(ellipse at 30% 40%, #0f121f, #020208);
        }

        .multiplier-live {
            position: absolute;
            top: 35%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 4rem;
            font-weight: 900;
            text-shadow: 0 0 15px #ff3b4a, 0 0 5px black;
            background: rgba(0, 0, 0, 0.5);
            padding: 0.2rem 1rem;
            border-radius: 60px;
            backdrop-filter: blur(8px);
            white-space: nowrap;
            z-index: 10;
            font-family: monospace;
            letter-spacing: 2px;
        }

        .round-status {
            position: absolute;
            bottom: 15px;
            left: 0;
            right: 0;
            text-align: center;
            font-weight: 600;
            background: rgba(0, 0, 0, 0.7);
            width: fit-content;
            margin: 0 auto;
            padding: 4px 16px;
            border-radius: 40px;
            font-size: 0.7rem;
            backdrop-filter: blur(4px);
            z-index: 10;
            color: #b9c7d9;
        }

        .timer-badge {
            position: absolute;
            top: 12px;
            right: 16px;
            background: #000000aa;
            padding: 4px 10px;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: bold;
            color: var(--gold);
        }

        /* Controls Panel */
        .bet-panel {
            padding: 6px 16px 12px;
            flex: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .bet-slip {
            background: var(--card-dark);
            border-radius: 24px;
            padding: 12px 14px;
            border: 1px solid rgba(45, 212, 191, 0.25);
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .bet-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.7rem;
            font-weight: 600;
            color: #94a3b8;
        }

        .input-group-custom {
            display: flex;
            align-items: center;
            background: #0f1222;
            border-radius: 60px;
            padding: 4px 8px;
            border: 1px solid #2a2f44;
        }

        .input-group-custom input {
            background: transparent;
            border: none;
            color: white;
            font-weight: 700;
            text-align: center;
            width: 85px;
            font-size: 1.2rem;
            outline: none;
        }

        .qty-btn {
            background: #1e243b;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.3rem;
            transition: 0.1s;
            color: #ccd6f6;
        }

        .qty-btn:active {
            transform: scale(0.92);
            background: #2dd4bf;
            color: black;
        }

        .stake-grid {
            display: flex;
            gap: 6px;
            margin-top: 8px;
        }

        .stake-chip {
            background: #0a0e1a;
            border: 1px solid #2d3e5a;
            font-size: 0.7rem;
            padding: 4px 12px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.1s;
        }

        .stake-chip:active {
            background: #2dd4bf;
            color: #000;
        }

        .action-btn {
            width: 100%;
            border: none;
            border-radius: 44px;
            padding: 12px 0;
            font-weight: 800;
            font-size: 1rem;
            transition: 0.1s linear;
            box-shadow: 0 5px 0 rgba(0, 0, 0, 0.3);
            margin-top: 8px;
        }

        .btn-bet-primary {
            background: linear-gradient(95deg, #2dd4bf, #14b89c);
            color: #000;
        }

        .btn-cash {
            background: linear-gradient(95deg, #f97316, #ea580c);
            color: white;
        }

        .btn-cancel {
            background: #334155;
            color: #eee;
            box-shadow: none;
        }

        .history-section {
            background: #05070e80;
            border-radius: 20px;
            margin: 8px 16px 12px;
            padding: 8px 12px;
            backdrop-filter: blur(4px);
        }

        .history-title {
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 1px;
            color: #7e8aa2;
        }

        .crash-list {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 5px;
        }

        .crash-badge {
            background: #1e1f2c;
            border-radius: 30px;
            padding: 2px 12px;
            font-weight: bold;
            font-size: 0.8rem;
            color: #facc15;
        }

        .crash-badge.red {
            color: #ff5e7c;
        }

        /* Disabled style */
        .disabled-ctrl {
            opacity: 0.6;
            pointer-events: none;
        }

        ::-webkit-scrollbar {
            width: 2px;
        }
    </style>
</head>

<body>
    <div class="app-container">
        <div class="game-header">
            <div class="logo-glow"><i class="fas fa-plane-departure"></i> AVIATOR</div>
            <div class="wallet-card">
                <i class="fas fa-coins wallet-icon"></i>
                <span id="wallet_bal">1000.00</span>
                <span style="font-size:0.7rem;">PKR</span>
            </div>
        </div>

        <div class="game-stage">
            <canvas id="gameCanvas" width="450" height="280"></canvas>
            <div id="multiplier_display" class="multiplier-live">1.00x</div>
            <div id="game_status" class="round-status">⚡ NEXT ROUND</div>
            <div id="countdown_timer" class="timer-badge">--</div>
        </div>

        <div class="bet-panel">
            <!-- BET SLOT 1 -->
            <div class="bet-slip" id="slot1">
                <div class="bet-header"><span>✈️ BET 1</span><span id="b1_state_label">● READY</span></div>
                <div class="input-group-custom justify-content-between">
                    <div class="qty-btn" data-slot="b1" data-delta="-10">−</div>
                    <input type="number" id="b1_val" value="20.00" step="1">
                    <div class="qty-btn" data-slot="b1" data-delta="10">+</div>
                </div>
                <div class="stake-grid">
                    <div class="stake-chip" data-slot="b1" data-amt="50">50</div>
                    <div class="stake-chip" data-slot="b1" data-amt="100">100</div>
                    <div class="stake-chip" data-slot="b1" data-amt="250">250</div>
                    <div class="stake-chip" data-slot="b1" data-amt="500">500</div>
                </div>
                <button id="b1_action_btn" class="action-btn btn-bet-primary">💰 PLACE BET</button>
            </div>

            <!-- BET SLOT 2 -->
            <div class="bet-slip" id="slot2">
                <div class="bet-header"><span>🛩️ BET 2</span><span id="b2_state_label">● READY</span></div>
                <div class="input-group-custom justify-content-between">
                    <div class="qty-btn" data-slot="b2" data-delta="-10">−</div>
                    <input type="number" id="b2_val" value="20.00" step="1">
                    <div class="qty-btn" data-slot="b2" data-delta="10">+</div>
                </div>
                <div class="stake-grid">
                    <div class="stake-chip" data-slot="b2" data-amt="50">50</div>
                    <div class="stake-chip" data-slot="b2" data-amt="100">100</div>
                    <div class="stake-chip" data-slot="b2" data-amt="250">250</div>
                    <div class="stake-chip" data-slot="b2" data-amt="500">500</div>
                </div>
                <button id="b2_action_btn" class="action-btn btn-bet-primary">💰 PLACE BET</button>
            </div>
        </div>

        <div class="history-section">
            <div class="history-title"><i class="fas fa-chart-line"></i> CRASH HISTORY</div>
            <div id="crash_history_list" class="crash-list">
                <span class="crash-badge">—</span>
            </div>
        </div>
    </div>

    <script>
        // ------------------- REALISTIC AVIATOR ENGINE -------------------
        let wallet = 1000.00;
        let gameState = "WAITING"; // WAITING, FLYING, CRASHED
        let roundTimerInterval = null;
        let animationFrameId = null;
        let roundStartTime = 0;
        let currentMultiplier = 1.00;
        let crashPoint = 0.00;
        let countdownSeconds = 5;

        // active bets structure
        let bets = {
            b1: {
                placed: false,
                amount: 0,
                cashedOut: false,
                winAmount: 0
            },
            b2: {
                placed: false,
                amount: 0,
                cashedOut: false,
                winAmount: 0
            }
        };

        let crashHistory = []; // last 10 crashes

        // DOM elements
        const walletEl = document.getElementById('wallet_bal');
        const multiplierDisplay = document.getElementById('multiplier_display');
        const gameStatusDiv = document.getElementById('game_status');
        const countdownTimerSpan = document.getElementById('countdown_timer');
        const canvas = document.getElementById('gameCanvas');
        const ctx = canvas.getContext('2d');

        // helpers
        function updateWalletUI() {
            walletEl.innerText = wallet.toFixed(2);
        }

        function setGameControlsEnabled(enabled) {
            // only for modifying UI while waiting
            ['b1', 'b2'].forEach(slot => {
                const inp = document.getElementById(`${slot}_val`);
                const chips = document.querySelectorAll(`.stake-chip[data-slot="${slot}"]`);
                const qtyBtns = document.querySelectorAll(`.qty-btn[data-slot="${slot}"]`);
                if (gameState === "WAITING" && !bets[slot].placed) {
                    inp.disabled = false;
                    chips.forEach(c => c.style.pointerEvents = 'auto');
                    qtyBtns.forEach(b => b.style.pointerEvents = 'auto');
                } else {
                    inp.disabled = true;
                    chips.forEach(c => c.style.pointerEvents = 'none');
                    qtyBtns.forEach(b => b.style.pointerEvents = 'none');
                }
            });
        }

        function updateBetButtonsUI() {
            for (let slot of ['b1', 'b2']) {
                const btn = document.getElementById(`${slot}_action_btn`);
                const stateSpan = document.getElementById(`${slot}_state_label`);
                const betData = bets[slot];

                if (gameState === "CRASHED") {
                    btn.disabled = false;
                    btn.innerHTML = "💀 ROUND ENDED";
                    btn.classList.remove('btn-cash', 'btn-bet-primary', 'btn-cancel');
                    btn.classList.add('btn-cancel');
                    stateSpan.innerText = "⛔ CRASHED";
                    stateSpan.style.color = "#ff6b7c";
                    return;
                }

                if (betData.placed && !betData.cashedOut && gameState === "FLYING") {
                    // cashout mode
                    const potentialWin = betData.amount * currentMultiplier;
                    btn.innerHTML = `💸 CASH OUT<br><span style="font-size:0.7rem;">+${potentialWin.toFixed(2)} PKR</span>`;
                    btn.classList.remove('btn-bet-primary', 'btn-cancel');
                    btn.classList.add('btn-cash');
                    btn.disabled = false;
                    stateSpan.innerText = "✈️ IN FLIGHT";
                    stateSpan.style.color = "#facc15";
                } else if (betData.placed && gameState === "WAITING") {
                    btn.innerHTML = `❌ CANCEL BET<br><span style="font-size:0.7rem;">${betData.amount.toFixed(2)} PKR</span>`;
                    btn.classList.remove('btn-cash', 'btn-bet-primary');
                    btn.classList.add('btn-cancel');
                    btn.disabled = false;
                    stateSpan.innerText = "⏳ ACTIVE";
                    stateSpan.style.color = "#2dd4bf";
                } else if (!betData.placed && gameState !== "CRASHED") {
                    const amt = parseFloat(document.getElementById(`${slot}_val`).value) || 10;
                    btn.innerHTML = `🚀 PLACE BET<br><span style="font-size:0.7rem;">${amt.toFixed(2)} PKR</span>`;
                    btn.classList.remove('btn-cash', 'btn-cancel');
                    btn.classList.add('btn-bet-primary');
                    btn.disabled = (gameState === "FLYING"); // can't place mid flight
                    stateSpan.innerText = (gameState === "FLYING") ? "🔴 ROUND ACTIVE" : "⚡ READY";
                    stateSpan.style.color = "#94a3b8";
                } else if (betData.cashedOut) {
                    btn.innerHTML = `✅ WIN ${betData.winAmount.toFixed(2)}<br><span style="font-size:0.7rem;">cashed out</span>`;
                    btn.disabled = true;
                    btn.classList.add('btn-cancel');
                    stateSpan.innerText = "🏆 CASHED";
                    stateSpan.style.color = "#2dd4bf";
                }
            }
            setGameControlsEnabled();
        }

        // crash generation (realistic probability: low multipliers common, rare high)
        function generateCrashPoint() {
            let r = Math.random();
            let crash;
            if (r < 0.07) crash = 1.00; // early crash 7%
            else if (r < 0.28) crash = 1.01 + Math.random() * 0.5; // 1.01 - 1.5
            else if (r < 0.55) crash = 1.55 + Math.random() * 1.0; // 1.55 - 2.5
            else if (r < 0.80) crash = 2.6 + Math.random() * 2.5; // 2.6 - 5.1
            else if (r < 0.95) crash = 5.2 + Math.random() * 6; // 5.2 - 11.2
            else crash = 12 + Math.random() * 20; // huge multipliers
            crash = Math.min(99, Math.max(1.00, crash));
            return parseFloat(crash.toFixed(2));
        }

        // add crash to history UI
        function addCrashToHistory(crashVal) {
            crashHistory.unshift(crashVal);
            if (crashHistory.length > 12) crashHistory.pop();
            const container = document.getElementById('crash_history_list');
            container.innerHTML = crashHistory.map(val => {
                const colorClass = val >= 3 ? 'crash-badge' : 'crash-badge red';
                return `<span class="${colorClass}">${val.toFixed(2)}x</span>`;
            }).join('');
            if (crashHistory.length === 0) container.innerHTML = '<span class="crash-badge">—</span>';
        }

        // reset round & clean uncashed bets (they lose)
        function resetUncashedBets() {
            for (let slot of ['b1', 'b2']) {
                if (bets[slot].placed && !bets[slot].cashedOut) {
                    // lost bet - already deducted from wallet when placed, nothing to refund
                    bets[slot] = {
                        placed: false,
                        amount: 0,
                        cashedOut: false,
                        winAmount: 0
                    };
                } else if (bets[slot].cashedOut) {
                    bets[slot] = {
                        placed: false,
                        amount: 0,
                        cashedOut: false,
                        winAmount: 0
                    };
                } else {
                    bets[slot] = {
                        placed: false,
                        amount: 0,
                        cashedOut: false,
                        winAmount: 0
                    };
                }
            }
        }

        // end round (crash)
        function crashRound() {
            if (gameState === "CRASHED") return;
            if (animationFrameId) cancelAnimationFrame(animationFrameId);
            gameState = "CRASHED";
            currentMultiplier = crashPoint;
            multiplierDisplay.innerText = `${crashPoint.toFixed(2)}x`;
            multiplierDisplay.style.color = "#ff5e7c";
            gameStatusDiv.innerText = `💥 CRASHED AT ${crashPoint.toFixed(2)}x`;

            // any active bet not cashed out loses money (already deducted)
            for (let slot of ['b1', 'b2']) {
                if (bets[slot].placed && !bets[slot].cashedOut) {
                    // loss: just remove bet record
                    bets[slot] = {
                        placed: false,
                        amount: 0,
                        cashedOut: false,
                        winAmount: 0
                    };
                } else if (bets[slot].cashedOut) {
                    // already paid, just reset
                    bets[slot] = {
                        placed: false,
                        amount: 0,
                        cashedOut: false,
                        winAmount: 0
                    };
                }
            }
            addCrashToHistory(crashPoint);
            updateBetButtonsUI();
            updateWalletUI();
            drawCanvasCrash();

            // after 3 secs start next countdown
            setTimeout(() => {
                if (gameState === "CRASHED") {
                    startCountdown();
                }
            }, 3200);
        }

        // Flying animation & multiplier update
        function updateFlyingAnimation() {
            if (gameState !== "FLYING") return;
            const now = Date.now();
            let elapsed = (now - roundStartTime) / 1000;
            // curve formula: smooth acceleration
            let rawMulti = 1 + Math.pow(elapsed * 0.85, 1.65) * 1.35;
            rawMulti = Math.min(rawMulti, 50);
            if (rawMulti >= crashPoint) {
                currentMultiplier = crashPoint;
                multiplierDisplay.innerText = `${crashPoint.toFixed(2)}x`;
                crashRound();
                return;
            }
            currentMultiplier = parseFloat(rawMulti.toFixed(3));
            multiplierDisplay.innerText = `${currentMultiplier.toFixed(2)}x`;
            multiplierDisplay.style.color = "#facc15";
            gameStatusDiv.innerText = "🔴 FLYING · CASHOUT ANYTIME";
            updateBetButtonsUI(); // update cashout dynamic values
            drawCanvas(currentMultiplier, elapsed);
            animationFrameId = requestAnimationFrame(updateFlyingAnimation);
        }

        // start flight phase
        function startFlight() {
            if (roundTimerInterval) clearInterval(roundTimerInterval);
            gameState = "FLYING";
            crashPoint = generateCrashPoint();
            currentMultiplier = 1.00;
            multiplierDisplay.innerText = "1.00x";
            multiplierDisplay.style.color = "#facc15";
            roundStartTime = Date.now();
            gameStatusDiv.innerText = "✈️ PLANE TAKEOFF!";
            countdownTimerSpan.innerText = "⚡ LIVE";
            updateBetButtonsUI();
            drawCanvas(1.00, 0);
            if (animationFrameId) cancelAnimationFrame(animationFrameId);
            animationFrameId = requestAnimationFrame(updateFlyingAnimation);
        }

        // Countdown before round
        function startCountdown() {
            if (roundTimerInterval) clearInterval(roundTimerInterval);
            gameState = "WAITING";
            currentMultiplier = 1.00;
            multiplierDisplay.innerText = "1.00x";
            multiplierDisplay.style.color = "#ccc";
            gameStatusDiv.innerText = "⏳ NEXT ROUND";
            let remaining = countdownSeconds;
            countdownTimerSpan.innerText = `${remaining}s`;
            resetUncashedBets(); // fresh start for new round
            updateBetButtonsUI();
            updateWalletUI();
            drawCanvas(1.00, 0);

            roundTimerInterval = setInterval(() => {
                if (gameState !== "WAITING") {
                    clearInterval(roundTimerInterval);
                    return;
                }
                remaining--;
                countdownTimerSpan.innerText = remaining > 0 ? `${remaining}s` : "GO!";
                if (remaining <= 0) {
                    clearInterval(roundTimerInterval);
                    startFlight();
                }
            }, 1000);
        }

        // ------------------ BET ACTIONS ------------------
        function placeBet(slotId) {
            if (gameState !== "WAITING") {
                // only waiting period can place
                gameStatusDiv.innerText = "❌ Place bets only before takeoff!";
                setTimeout(() => {
                    if (gameState === "WAITING") gameStatusDiv.innerText = "⏳ NEXT ROUND";
                }, 800);
                return false;
            }
            if (bets[slotId].placed) return false;
            let amount = parseFloat(document.getElementById(`${slotId}_val`).value);
            if (isNaN(amount) || amount <= 0) amount = 10;
            amount = Math.floor(amount * 100) / 100;
            if (amount > wallet) {
                gameStatusDiv.innerText = "⚠️ INSUFFICIENT BALANCE!";
                return false;
            }
            wallet -= amount;
            updateWalletUI();
            bets[slotId] = {
                placed: true,
                amount: amount,
                cashedOut: false,
                winAmount: 0
            };
            updateBetButtonsUI();
            gameStatusDiv.innerText = `✅ BET ${slotId.toUpperCase()} : ${amount} PKR`;
            return true;
        }

        function cancelBet(slotId) {
            if (gameState !== "WAITING") return;
            if (!bets[slotId].placed) return;
            const refund = bets[slotId].amount;
            wallet += refund;
            updateWalletUI();
            bets[slotId] = {
                placed: false,
                amount: 0,
                cashedOut: false,
                winAmount: 0
            };
            updateBetButtonsUI();
            gameStatusDiv.innerText = `↩️ Bet ${slotId} canceled, refund ${refund} PKR`;
        }

        function cashOut(slotId) {
            if (gameState !== "FLYING") {
                gameStatusDiv.innerText = "❌ Can't cashout now! Round not active.";
                return false;
            }
            const betData = bets[slotId];
            if (!betData.placed || betData.cashedOut) return false;
            const winAmount = betData.amount * currentMultiplier;
            wallet += winAmount;
            updateWalletUI();
            bets[slotId].cashedOut = true;
            bets[slotId].winAmount = winAmount;
            updateBetButtonsUI();
            gameStatusDiv.innerText = `🎉 ${slotId.toUpperCase()} CASHED OUT ${winAmount.toFixed(2)} PKR @ ${currentMultiplier.toFixed(2)}x`;
            // show flash effect
            const displayDiv = document.getElementById('multiplier_display');
            displayDiv.style.transform = "scale(1.1)";
            setTimeout(() => displayDiv.style.transform = "", 200);
            return true;
        }

        function handleSlotAction(slotId) {
            const bet = bets[slotId];
            if (gameState === "CRASHED") return;
            if (gameState === "FLYING" && bet.placed && !bet.cashedOut) {
                cashOut(slotId);
            } else if (gameState === "WAITING" && bet.placed) {
                cancelBet(slotId);
            } else if (gameState === "WAITING" && !bet.placed) {
                placeBet(slotId);
            } else if (gameState === "FLYING" && !bet.placed) {
                gameStatusDiv.innerText = "⛔ Bets closed! Round in progress.";
            }
        }

        // modify bet amount (only when waiting and not placed)
        function modifyAmount(slot, delta) {
            if (gameState !== "WAITING") return;
            if (bets[slot].placed) return;
            let inp = document.getElementById(`${slot}_val`);
            let newVal = parseFloat(inp.value) + delta;
            if (newVal < 5) newVal = 5;
            if (newVal > 5000) newVal = 5000;
            inp.value = newVal.toFixed(2);
            updateBetButtonsUI();
        }

        function setAmount(slot, val) {
            if (gameState !== "WAITING") return;
            if (bets[slot].placed) return;
            let inp = document.getElementById(`${slot}_val`);
            inp.value = val.toFixed(2);
            updateBetButtonsUI();
        }

        // -------------- CANVAS GRAPHICS (realistic flight path) --------------
        function drawCanvas(mult, elapsedSec = null) {
            if (!ctx) return;
            const w = canvas.clientWidth,
                h = canvas.clientHeight;
            canvas.width = w;
            canvas.height = h;
            ctx.clearRect(0, 0, w, h);
            ctx.beginPath();
            ctx.strokeStyle = "#2dd4bf";
            ctx.lineWidth = 4;
            ctx.shadowBlur = 6;
            ctx.shadowColor = "#2dd4bf80";
            let progress = Math.min(1, (mult - 1) / (Math.max(crashPoint, 2) - 1));
            let x = Math.min(w - 50, 20 + progress * (w - 70));
            let y = h - 30 - (mult * 12);
            y = Math.max(25, Math.min(h - 20, y));
            ctx.moveTo(10, h - 25);
            ctx.quadraticCurveTo(x * 0.6, h - 35, x, y);
            ctx.stroke();
            // plane icon
            ctx.font = `28px "Segoe UI Emoji"`;
            ctx.fillStyle = "#facc15";
            ctx.shadowBlur = 8;
            ctx.fillText("✈️", x - 15, y - 5);
            ctx.font = "bold 12px monospace";
            ctx.fillStyle = "#ccddf8";
            ctx.fillText(`${mult.toFixed(2)}x`, x + 5, y - 8);
            ctx.shadowBlur = 0;
            // grid lines
            ctx.beginPath();
            ctx.strokeStyle = "#2a2f44";
            ctx.lineWidth = 0.5;
            for (let i = 0; i < 4; i++) {
                let gy = h - 35 - i * 50;
                ctx.moveTo(10, gy);
                ctx.lineTo(w - 10, gy);
                ctx.stroke();
            }
        }

        function drawCanvasCrash() {
            if (!ctx) return;
            const w = canvas.clientWidth,
                h = canvas.clientHeight;
            canvas.width = w;
            canvas.height = h;
            ctx.fillStyle = "#5e0f1e80";
            ctx.fillRect(0, 0, w, h);
            ctx.font = "bold 18px monospace";
            ctx.fillStyle = "#ff6b7c";
            ctx.fillText("💥 CRASHED", w / 2 - 50, h / 2);
        }

        // event binding
        function bindEvents() {
            document.querySelectorAll('.qty-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const slot = btn.dataset.slot;
                    const delta = parseInt(btn.dataset.delta);
                    if (slot && delta) modifyAmount(slot, delta);
                });
            });
            document.querySelectorAll('.stake-chip').forEach(chip => {
                chip.addEventListener('click', (e) => {
                    const slot = chip.dataset.slot;
                    const amt = parseFloat(chip.dataset.amt);
                    if (slot && amt) setAmount(slot, amt);
                });
            });
            document.getElementById('b1_action_btn').addEventListener('click', () => handleSlotAction('b1'));
            document.getElementById('b2_action_btn').addEventListener('click', () => handleSlotAction('b2'));
        }

        function resizeCanvas() {
            drawCanvas(currentMultiplier);
        }
        window.addEventListener('resize', () => {
            if (gameState !== "CRASHED") drawCanvas(currentMultiplier);
        });

        function init() {
            bindEvents();
            updateWalletUI();
            startCountdown();
        }

        init();
    </script>
</body>

</html>