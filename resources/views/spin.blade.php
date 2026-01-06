@extends('layouts.app')

@section('title', 'Spin the Wheel - Get Love')

@section('content')

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <div class="stats">
                    <h5>Statistics</h5>
                    <p class="mb-1">Remaining Options: <strong id="remainingCount">6</strong></p>
                    <p class="mb-0">Total Spins: <strong id="totalSpins">0</strong></p>
                </div>

                <div id="wheelSection">
                    <div class="wheel-container">
                        <div class="pointer"></div>
                        <canvas id="wheel" width="400" height="400"></canvas>
                        <button class="spin-button" id="spinBtn">SPIN</button>
                    </div>


                </div>

                <div class="empty-wheel" id="emptyWheel" style="display: none;">
                    <h3>🎊 All Done! 🎊</h3>
                    <p>All options have been selected!</p>
                    <button class="btn btn-primary" id="resetWheel">Reset Wheel</button>
                </div>
            </div>

            <div class="col-md-4">
                <div class="options-panel">
                    <h4>Wheel Options</h4>
                    <div id="optionsContainer">
                        <div class="option-input">
                            <input type="text" class="form-control" value="Prize 1" data-index="0">
                            <button class="btn btn-danger btn-sm remove-option" onclick="removeOptionInput(this)">×</button>
                        </div>
                        <div class="option-input">
                            <input type="text" class="form-control" value="Prize 2" data-index="1">
                            <button class="btn btn-danger btn-sm remove-option" onclick="removeOptionInput(this)">×</button>
                        </div>
                        <div class="option-input">
                            <input type="text" class="form-control" value="Prize 3" data-index="2">
                            <button class="btn btn-danger btn-sm remove-option" onclick="removeOptionInput(this)">×</button>
                        </div>
                        <div class="option-input">
                            <input type="text" class="form-control" value="Prize 4" data-index="3">
                            <button class="btn btn-danger btn-sm remove-option" onclick="removeOptionInput(this)">×</button>
                        </div>
                        <div class="option-input">
                            <input type="text" class="form-control" value="Prize 5" data-index="4">
                            <button class="btn btn-danger btn-sm remove-option" onclick="removeOptionInput(this)">×</button>
                        </div>
                        <div class="option-input">
                            <input type="text" class="form-control" value="Prize 6" data-index="5">
                            <button class="btn btn-danger btn-sm remove-option" onclick="removeOptionInput(this)">×</button>
                        </div>
                    </div>
                    <button class="btn btn-success w-100 mt-2" id="addOption">+ Add Option</button>
                    <button class="btn btn-primary w-100 mt-2" id="updateWheel">Update Wheel</button>
                </div>

                <div class="options-panel mt-3">
                    <h5>Winners History</h5>
                    <div id="winnersHistory"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Winner Modal --}}
    <div class="modal-backdrop-custom" id="modalBackdrop"></div>
    <div class="result-modal" id="resultModal">
        <div class="modal-emoji celebration">🎉</div>
        <h2 class="mt-3">WINNER!</h2>
        <div class="winner-text celebration" id="resultText"></div>
        <div class="mt-4">
            <button class="btn btn-danger btn-lg me-2" id="removeWinner">
                <i class="bi bi-trash"></i> Remove from Wheel
            </button>
            <button class="btn btn-success btn-lg" id="keepWinner">
                <i class="bi bi-arrow-repeat"></i> Keep & Spin Again
            </button>
        </div>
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

        .spin-button:active {
            transform: translate(-50%, -50%) scale(0.95);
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

        .modal-backdrop-custom {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1050;
            display: none;
            animation: fadeIn 0.3s ease-out;
        }

        .modal-backdrop-custom.show {
            display: block;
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

        .celebration {
            animation: celebrate 0.6s ease-out infinite;
        }

        @keyframes celebrate {
            0%, 100% { transform: rotate(-5deg); }
            50% { transform: rotate(5deg); }
        }

        .winner-text {
            font-size: 2.5rem;
            font-weight: bold;
            color: #4ECDC4;
            margin: 20px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .modal-emoji {
            font-size: 4rem;
            animation: bounce 1s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .options-panel {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            margin-top: 20px;
        }

        .option-input {
            margin-bottom: 10px;
            display: flex;
            gap: 5px;
        }

        .option-input input {
            flex: 1;
        }

        .remove-option {
            width: 40px;
        }

        .stats {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .winner-item {
            padding: 8px;
            margin: 5px 0;
            background: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #4ECDC4;
        }

        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            background: #f0f;
            position: absolute;
            animation: confetti-fall 3s linear;
        }

        @keyframes confetti-fall {
            to {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }

        .empty-wheel {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 10px;
            margin-top: 20px;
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
        const resultText = document.getElementById('resultText');
        const optionsContainer = document.getElementById('optionsContainer');
        const addOptionBtn = document.getElementById('addOption');
        const updateWheelBtn = document.getElementById('updateWheel');
        const removeWinnerBtn = document.getElementById('removeWinner');
        const keepWinnerBtn = document.getElementById('keepWinner');
        const winnersHistory = document.getElementById('winnersHistory');
        const remainingCount = document.getElementById('remainingCount');
        const totalSpins = document.getElementById('totalSpins');
        const wheelSection = document.getElementById('wheelSection');
        const emptyWheel = document.getElementById('emptyWheel');
        const resetWheelBtn = document.getElementById('resetWheel');

        let options = ['Prize 1', 'Prize 2', 'Prize 3', 'Prize 4', 'Prize 5', 'Prize 6'];
        let allOptions = [...options];
        let colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A', '#98D8C8', '#F7DC6F'];
        let startAngle = 0;
        let arc = Math.PI / (options.length / 2);
        let spinTimeout = null;
        let spinAngleStart = 0;
        let spinTime = 0;
        let spinTimeTotal = 0;
        let isSpinning = false;
        let currentWinner = '';
        let spinsCount = 0;
        let winners = [];

        // Sound effects using Web Audio API
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();

        function playBravoSound() {
            // Create celebration sound
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);

            oscillator.frequency.setValueAtTime(523.25, audioContext.currentTime); // C5
            oscillator.frequency.setValueAtTime(659.25, audioContext.currentTime + 0.1); // E5
            oscillator.frequency.setValueAtTime(783.99, audioContext.currentTime + 0.2); // G5

            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);

            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.5);
        }

        function playClapSound() {
            // Create clap sound (noise burst)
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

        function createConfetti() {
            for (let i = 0; i < 50; i++) {
                setTimeout(() => {
                    const confetti = document.createElement('div');
                    confetti.className = 'confetti';
                    confetti.style.left = Math.random() * window.innerWidth + 'px';
                    confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                    confetti.style.animation = `confetti-fall ${2 + Math.random() * 2}s linear`;
                    document.body.appendChild(confetti);

                    setTimeout(() => confetti.remove(), 3000);
                }, i * 30);
            }
        }

        function drawWheel() {
            if (options.length === 0) {
                wheelSection.style.display = 'none';
                emptyWheel.style.display = 'block';
                return;
            }

            wheelSection.style.display = 'block';
            emptyWheel.style.display = 'none';

            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const centerX = canvas.width / 2;
            const centerY = canvas.height / 2;
            const radius = 200;

            arc = Math.PI / (options.length / 2);

            for (let i = 0; i < options.length; i++) {
                const angle = startAngle + i * arc;

                ctx.fillStyle = colors[i % colors.length];
                ctx.beginPath();
                ctx.arc(centerX, centerY, radius, angle, angle + arc, false);
                ctx.lineTo(centerX, centerY);
                ctx.fill();

                ctx.save();
                ctx.fillStyle = 'white';
                ctx.font = 'bold 16px Arial';
                ctx.translate(
                    centerX + Math.cos(angle + arc / 2) * radius * 0.7,
                    centerY + Math.sin(angle + arc / 2) * radius * 0.7
                );
                ctx.rotate(angle + arc / 2 + Math.PI / 2);
                const text = options[i].length > 15 ? options[i].substring(0, 15) + '...' : options[i];
                ctx.fillText(text, -ctx.measureText(text).width / 2, 0);
                ctx.restore();
            }

            ctx.strokeStyle = 'white';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.arc(centerX, centerY, radius, 0, 2 * Math.PI);
            ctx.stroke();

            updateStats();
        }

        function spin() {
            if (isSpinning || options.length === 0) return;

            isSpinning = true;
            spinBtn.disabled = true;
            hideModal();
            spinAngleStart = Math.random() * 10 + 10;
            spinTime = 0;
            spinTimeTotal = Math.random() * 3 + 4 * 1000;
            rotateWheel();
        }

        function rotateWheel() {
            spinTime += 30;
            if (spinTime >= spinTimeTotal) {
                stopRotateWheel();
                return;
            }
            const spinAngle = spinAngleStart - easeOut(spinTime, 0, spinAngleStart, spinTimeTotal);
            startAngle += (spinAngle * Math.PI / 180);
            drawWheel();
            spinTimeout = setTimeout(rotateWheel, 30);
        }

        function stopRotateWheel() {
            clearTimeout(spinTimeout);
            const degrees = startAngle * 180 / Math.PI + 90;
            const arcd = arc * 180 / Math.PI;
            const index = Math.floor((360 - degrees % 360) / arcd);
            currentWinner = options[index];

            spinsCount++;

            // Play celebration sounds
            playBravoSound();
            setTimeout(playClapSound, 200);
            setTimeout(playClapSound, 400);

            // Create confetti
            createConfetti();

            // Show modal with winner
            resultText.textContent = currentWinner;
            showModal();

            isSpinning = false;
            spinBtn.disabled = false;
            updateStats();
        }

        function showModal() {
            modalBackdrop.classList.add('show');
            resultModal.classList.add('show');
        }

        function hideModal() {
            modalBackdrop.classList.remove('show');
            resultModal.classList.remove('show');
        }

        function easeOut(t, b, c, d) {
            const ts = (t /= d) * t;
            const tc = ts * t;
            return b + c * (tc + -3 * ts + 3 * t);
        }

        function removeWinnerFromWheel() {
            winners.push({
                name: currentWinner,
                time: new Date().toLocaleTimeString()
            });

            options = options.filter(opt => opt !== currentWinner);

            updateWinnersHistory();
            drawWheel();
            hideModal();

            if (options.length === 0) {
                wheelSection.style.display = 'none';
                emptyWheel.style.display = 'block';
            }
        }

        function updateWinnersHistory() {
            winnersHistory.innerHTML = '';
            if (winners.length === 0) {
                winnersHistory.innerHTML = '<p class="text-muted">No winners yet</p>';
                return;
            }

            winners.forEach((winner, index) => {
                const div = document.createElement('div');
                div.className = 'winner-item';
                div.innerHTML = `<strong>${index + 1}.</strong> ${winner.name} <small class="text-muted">(${winner.time})</small>`;
                winnersHistory.appendChild(div);
            });
        }

        function updateStats() {
            remainingCount.textContent = options.length;
            totalSpins.textContent = spinsCount;
        }

        function updateOptions() {
            const inputs = optionsContainer.querySelectorAll('input');
            allOptions = Array.from(inputs).map(input => input.value.trim()).filter(v => v);
            options = [...allOptions];

            while (colors.length < options.length) {
                colors.push('#' + Math.floor(Math.random()*16777215).toString(16));
            }

            drawWheel();
        }

        function addOption() {
            const newIndex = optionsContainer.children.length;
            const newInput = document.createElement('div');
            newInput.className = 'option-input';
            newInput.innerHTML = `
                <input type="text" class="form-control" value="Prize ${newIndex + 1}" data-index="${newIndex}">
                <button class="btn btn-danger btn-sm remove-option" onclick="removeOptionInput(this)">×</button>
            `;
            optionsContainer.appendChild(newInput);
        }

        function removeOptionInput(button) {
            if (optionsContainer.children.length > 1) {
                button.parentElement.remove();
            } else {
                alert('You must have at least one option!');
            }
        }

        function resetWheel() {
            options = [...allOptions];
            winners = [];
            spinsCount = 0;
            updateWinnersHistory();
            drawWheel();
            hideModal();
        }

        spinBtn.addEventListener('click', spin);
        addOptionBtn.addEventListener('click', addOption);
        updateWheelBtn.addEventListener('click', updateOptions);
        removeWinnerBtn.addEventListener('click', removeWinnerFromWheel);
        keepWinnerBtn.addEventListener('click', hideModal);
        resetWheelBtn.addEventListener('click', resetWheel);
        modalBackdrop.addEventListener('click', hideModal);

        drawWheel();
        updateWinnersHistory();
    </script>
@endsection


