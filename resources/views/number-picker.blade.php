@extends('layouts.app')

@section('title', 'Spin the Wheel - Get Love')

@section('content')




    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
                <div class="settings-panel">
                    <h3 class="text-center mb-3">🎲 Number Picker Wheel</h3>

                    <div class="mode-selector">
                        <div class="mode-card active" data-mode="number">
                            <h5>🔢 Random Number</h5>
                            <p class="mb-0"><small>Pick a random number</small></p>
                        </div>
                        <div class="mode-card" data-mode="digit">
                            <h5>🎯 Random Digit</h5>
                            <p class="mb-0"><small>Pick random digits (0-9)</small></p>
                        </div>
                    </div>

                    <div id="numberMode">
                        <h6>Input Mode</h6>
                        <div class="input-mode-selector">
                            <div class="input-mode-btn active" data-input="range">
                                📊 By Range
                            </div>
                            <div class="input-mode-btn" data-input="formula">
                                🧮 By Formula
                            </div>
                        </div>

                        <div id="rangeInput">
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label">Minimum</label>
                                    <input type="number" class="form-control" id="minNumber" value="1">
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label">Maximum</label>
                                    <input type="number" class="form-control" id="maxNumber" value="100">
                                </div>
                            </div>
                        </div>

                        <div id="formulaInput" style="display: none;">
                            <div class="mb-3">
                                <label class="form-label">Enter Numbers (comma separated)</label>
                                <textarea class="form-control" id="formulaNumbers" rows="3" placeholder="1, 5, 10, 15, 20, 25, 30">1, 5, 10, 15, 20, 25, 30</textarea>
                                <small class="text-muted">Enter specific numbers separated by commas</small>
                            </div>
                        </div>
                    </div>

                    <div id="digitMode" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">Number of Digits</label>
                            <input type="number" class="form-control" id="numDigits" value="4" min="1" max="10">
                            <small class="text-muted">How many random digits to generate (1-10)</small>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100 btn-lg" id="generateWheelBtn">Generate Wheel</button>
                </div>

                <div class="wheel-container" id="wheelContainer" style="display: none;">
                    <div class="pointer"></div>
                    <canvas id="wheel" width="400" height="400"></canvas>
                    <button class="spin-button" id="spinBtn">SPIN</button>
                </div>

                <div class="text-center mt-3" id="remainingInfo" style="display: none;">
                    <div class="alert alert-info">
                        Remaining: <strong id="remainingCount">0</strong> numbers
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="history-panel">
                    <h5>📋 Picked Numbers</h5>
                    <div id="historyContainer">
                        <p class="text-muted text-center">No numbers picked yet</p>
                    </div>
                    <button class="btn btn-secondary w-100 mt-3" id="clearHistoryBtn">Clear History</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Result Modal --}}
    <div class="modal-backdrop-custom" id="modalBackdrop"></div>
    <div class="result-modal" id="resultModal">
        <div class="result-emoji">🎉</div>
        <h2>Your Number!</h2>
        <div class="winner-number" id="winnerDisplay">42</div>
        <div class="mt-4">
            <button class="btn btn-danger btn-lg me-2" id="removeBtn">Remove Number</button>
            <button class="btn btn-success btn-lg" id="continueBtn">Pick Again</button>
        </div>
        <p class="mt-3 text-muted" id="remainingText"><small>Remaining: <span id="modalRemainingCount">0</span></small></p>
    </div>

    @endsection

    @section('styles')
      <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .wheel-container {
            position: relative;
            width: 400px;
            height: 400px;
            margin: 50px auto;
        }

        canvas {
            border-radius: 50%;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }

        .spin-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(145deg, #fff, #e0e0e0);
            border: none;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
            transition: all 0.3s;
            z-index: 10;
        }

        .spin-button:hover {
            transform: translate(-50%, -50%) scale(1.1);
        }

        .spin-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .pointer {
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 20px solid transparent;
            border-right: 20px solid transparent;
            border-top: 40px solid #ff4757;
            z-index: 5;
        }

        .settings-panel {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }

        .mode-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }

        .mode-card {
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
        }

        .mode-card:hover {
            border-color: #667eea;
            transform: scale(1.05);
        }

        .mode-card.active {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .input-mode-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px;
        }

        .input-mode-btn {
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
            background: white;
        }

        .input-mode-btn:hover {
            border-color: #667eea;
        }

        .input-mode-btn.active {
            border-color: #667eea;
            background: #667eea;
            color: white;
        }

        .modal-backdrop-custom {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1050;
            display: none;
        }

        .modal-backdrop-custom.show {
            display: block;
            animation: fadeIn 0.3s ease-out;
        }

        .result-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.7);
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            z-index: 1060;
            display: none;
            text-align: center;
            min-width: 400px;
            opacity: 0;
        }

        .result-modal.show {
            display: block;
            animation: modalPop 0.5s ease-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes modalPop {
            0% {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.7);
            }
            50% {
                transform: translate(-50%, -50%) scale(1.05);
            }
            100% {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        .result-emoji {
            font-size: 5rem;
            animation: bounce 1s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .winner-number {
            font-size: 5rem;
            font-weight: bold;
            color: #667eea;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            margin: 20px 0;
        }

        .history-panel {
            background: white;
            padding: 20px;
            border-radius: 10px;
            max-height: 400px;
            overflow-y: auto;
        }

        .history-item {
            padding: 12px;
            margin: 8px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .digit-display {
            font-family: 'Courier New', monospace;
            font-size: 4rem;
            letter-spacing: 10px;
        }
    </style>
    @endsection
    @section('scripts')
    <script>
        const canvas = document.getElementById('wheel');
        const ctx = canvas.getContext('2d');
        const spinBtn = document.getElementById('spinBtn');
        const resultModal = document.getElementById('resultModal');
        const modalBackdrop = document.getElementById('modalBackdrop');
        const wheelContainer = document.getElementById('wheelContainer');
        const generateWheelBtn = document.getElementById('generateWheelBtn');
        const historyContainer = document.getElementById('historyContainer');
        const winnerDisplay = document.getElementById('winnerDisplay');
        const remainingCount = document.getElementById('remainingCount');
        const modalRemainingCount = document.getElementById('modalRemainingCount');
        const remainingInfo = document.getElementById('remainingInfo');
        const remainingText = document.getElementById('remainingText');
        const removeBtn = document.getElementById('removeBtn');
        const continueBtn = document.getElementById('continueBtn');
        const clearHistoryBtn = document.getElementById('clearHistoryBtn');

        let currentMode = 'number';
        let currentInputMode = 'range';
        let numbers = [];
        let allNumbers = [];
        let currentWinner = null;
        let isSpinning = false;
        let startAngle = 0;
        let arc = 0;
        let history = [];

        const colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A', '#98D8C8', '#F7DC6F', '#a29bfe', '#fd79a8', '#fdcb6e', '#00b894'];

        const audioContext = new (window.AudioContext || window.webkitAudioContext)();

        // Mode selection
        document.querySelectorAll('.mode-card').forEach(card => {
            card.addEventListener('click', () => {
                document.querySelectorAll('.mode-card').forEach(c => c.classList.remove('active'));
                card.classList.add('active');
                currentMode = card.dataset.mode;

                document.getElementById('numberMode').style.display = currentMode === 'number' ? 'block' : 'none';
                document.getElementById('digitMode').style.display = currentMode === 'digit' ? 'block' : 'none';
            });
        });

        // Input mode selection
        document.querySelectorAll('.input-mode-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.input-mode-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                currentInputMode = btn.dataset.input;

                document.getElementById('rangeInput').style.display = currentInputMode === 'range' ? 'block' : 'none';
                document.getElementById('formulaInput').style.display = currentInputMode === 'formula' ? 'block' : 'none';
            });
        });

        function playSuccessSound() {
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);

            oscillator.frequency.setValueAtTime(523.25, audioContext.currentTime);
            oscillator.frequency.setValueAtTime(659.25, audioContext.currentTime + 0.1);
            oscillator.frequency.setValueAtTime(783.99, audioContext.currentTime + 0.2);

            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);

            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.5);
        }

        function playClapSound() {
            const bufferSize = audioContext.sampleRate * 0.1;
            const buffer = audioContext.createBuffer(1, bufferSize, audioContext.sampleRate);
            const output = buffer.getChannelData(0);

            for (let i = 0; i < bufferSize; i++) {
                output[i] = Math.random() * 2 - 1;
            }

            const noise = audioContext.createBufferSource();
            noise.buffer = buffer;

            const gainNode = audioContext.createGain();
            noise.connect(gainNode);
            gainNode.connect(audioContext.destination);

            gainNode.gain.setValueAtTime(0.5, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.1);

            noise.start(audioContext.currentTime);
        }

        function generateWheel() {
            if (currentMode === 'number') {
                if (currentInputMode === 'range') {
                    const min = parseInt(document.getElementById('minNumber').value);
                    const max = parseInt(document.getElementById('maxNumber').value);

                    if (min >= max) {
                        alert('Minimum must be less than maximum!');
                        return;
                    }

                    allNumbers = [];
                    for (let i = min; i <= max; i++) {
                        allNumbers.push(i.toString());
                    }
                } else {
                    const formulaText = document.getElementById('formulaNumbers').value;
                    allNumbers = formulaText.split(',').map(n => n.trim()).filter(n => n && !isNaN(n));

                    if (allNumbers.length === 0) {
                        alert('Please enter valid numbers!');
                        return;
                    }
                }
            } else {
                // Digit mode
                const numDigits = parseInt(document.getElementById('numDigits').value);
                if (numDigits < 1 || numDigits > 10) {
                    alert('Number of digits must be between 1 and 10!');
                    return;
                }

                // Generate random digit combination
                let digitStr = '';
                for (let i = 0; i < numDigits; i++) {
                    digitStr += Math.floor(Math.random() * 10);
                }

                winnerDisplay.textContent = digitStr;
                winnerDisplay.classList.add('digit-display');

                playSuccessSound();
                setTimeout(playClapSound, 200);

                history.push({
                    number: digitStr,
                    time: new Date().toLocaleTimeString()
                });

                updateHistory();

                remainingText.style.display = 'none';
                showModal();
                return;
            }

            numbers = [...allNumbers];
            history = [];

            wheelContainer.style.display = 'block';
            remainingInfo.style.display = 'block';
            remainingText.style.display = 'block';

            updateRemainingCount();
            updateHistory();
            drawWheel();
        }

        function drawWheel() {
            if (numbers.length === 0) {
                alert('All numbers have been picked! Click "Generate Wheel" to start over.');
                wheelContainer.style.display = 'none';
                return;
            }

            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const centerX = canvas.width / 2;
            const centerY = canvas.height / 2;
            const radius = 200;

            // Limit displayed numbers for visual clarity
            const displayNumbers = numbers.length > 20 ? numbers.slice(0, 20) : numbers;
            arc = Math.PI / (displayNumbers.length / 2);

            for (let i = 0; i < displayNumbers.length; i++) {
                const angle = startAngle + i * arc;

                ctx.fillStyle = colors[i % colors.length];
                ctx.beginPath();
                ctx.arc(centerX, centerY, radius, angle, angle + arc, false);
                ctx.lineTo(centerX, centerY);
                ctx.fill();

                ctx.save();
                ctx.fillStyle = 'white';
                ctx.font = 'bold 18px Arial';
                ctx.translate(
                    centerX + Math.cos(angle + arc / 2) * radius * 0.7,
                    centerY + Math.sin(angle + arc / 2) * radius * 0.7
                );
                ctx.rotate(angle + arc / 2 + Math.PI / 2);
                ctx.fillText(displayNumbers[i], -ctx.measureText(displayNumbers[i]).width / 2, 0);
                ctx.restore();
            }

            ctx.strokeStyle = 'white';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.arc(centerX, centerY, radius, 0, 2 * Math.PI);
            ctx.stroke();
        }

        function spin() {
            if (isSpinning || numbers.length === 0) return;

            isSpinning = true;
            spinBtn.disabled = true;
            hideModal();
            winnerDisplay.classList.remove('digit-display');

            const spinTime = 3000 + Math.random() * 2000;
            const spinAngle = 360 * 5 + Math.random() * 360;

            let startTime = null;

            function animate(timestamp) {
                if (!startTime) startTime = timestamp;
                const elapsed = timestamp - startTime;

                if (elapsed < spinTime) {
                    const progress = elapsed / spinTime;
                    const eased = 1 - Math.pow(1 - progress, 3);
                    startAngle = (eased * spinAngle * Math.PI / 180);
                    drawWheel();
                    requestAnimationFrame(animate);
                } else {
                    stopSpin();
                }
            }

            requestAnimationFrame(animate);
        }

        function stopSpin() {
            const displayNumbers = numbers.length > 20 ? numbers.slice(0, 20) : numbers;
            const degrees = startAngle * 180 / Math.PI + 90;
            const arcd = arc * 180 / Math.PI;
            const index = Math.floor((360 - degrees % 360) / arcd) % displayNumbers.length;

            // Pick random from all numbers
            const randomIndex = Math.floor(Math.random() * numbers.length);
            currentWinner = numbers[randomIndex];

            playSuccessSound();
            setTimeout(playClapSound, 200);
            setTimeout(playClapSound, 400);

            winnerDisplay.textContent = currentWinner;
            updateRemainingCount();

            showModal();

            isSpinning = false;
            spinBtn.disabled = false;
        }

        function showModal() {
            modalBackdrop.classList.add('show');
            resultModal.classList.add('show');
        }

        function hideModal() {
            modalBackdrop.classList.remove('show');
            resultModal.classList.remove('show');
        }

        function removeWinner() {
            history.push({
                number: currentWinner,
                time: new Date().toLocaleTimeString()
            });

            numbers = numbers.filter(n => n !== currentWinner);

            updateHistory();
            updateRemainingCount();
            drawWheel();
            hideModal();

            if (numbers.length === 0) {
                setTimeout(() => {
                    alert('All numbers picked! Click "Generate Wheel" to start over.');
                    wheelContainer.style.display = 'none';
                    remainingInfo.style.display = 'none';
                }, 300);
            }
        }

        function updateRemainingCount() {
            remainingCount.textContent = numbers.length;
            modalRemainingCount.textContent = numbers.length;
        }

        function updateHistory() {
            if (history.length === 0) {
                historyContainer.innerHTML = '<p class="text-muted text-center">No numbers picked yet</p>';
                return;
            }

            historyContainer.innerHTML = '';
            history.forEach((item, index) => {
                const div = document.createElement('div');
                div.className = 'history-item';
                div.innerHTML = `
                    <div>
                        <strong>#${index + 1}</strong>
                        <div style="font-size: 1.5rem;">${item.number}</div>
                    </div>
                    <small>${item.time}</small>
                `;
                historyContainer.appendChild(div);
            });
        }

        function clearHistory() {
            if (confirm('Clear all history?')) {
                history = [];
                updateHistory();
            }
        }

        spinBtn.addEventListener('click', spin);
        generateWheelBtn.addEventListener('click', generateWheel);
        removeBtn.addEventListener('click', removeWinner);
        continueBtn.addEventListener('click', hideModal);
        clearHistoryBtn.addEventListener('click', clearHistory);
        modalBackdrop.addEventListener('click', hideModal);
    </script>
    @endsection

