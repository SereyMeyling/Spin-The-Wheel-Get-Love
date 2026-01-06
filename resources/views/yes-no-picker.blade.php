@extends('layouts.app')

@section('title', 'Spin the Wheel - Get Love')

@section('content')


    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
                <div class="settings-panel">
                    <h3 class="text-center mb-3">🎲 Yes/No Decision Maker</h3>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Mode</label>
                            <select class="form-select" id="modeSelect">
                                <option value="yes-no">Yes / No</option>
                                <option value="yes-no-maybe">Yes / No / Maybe</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Number of Inputs</label>
                            <input type="number" class="form-control" id="numInputs" value="5" min="1" max="50">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Input Items (Questions/Names)</label>
                        <div id="inputsContainer">
                            <div class="input-item">
                                <input type="text" class="form-control" placeholder="Enter question or item" value="Should I go out today?">
                                <button class="btn btn-danger btn-sm" onclick="removeInput(this)">×</button>
                            </div>
                            <div class="input-item">
                                <input type="text" class="form-control" placeholder="Enter question or item" value="Is it a good idea?">
                                <button class="btn btn-danger btn-sm" onclick="removeInput(this)">×</button>
                            </div>
                            <div class="input-item">
                                <input type="text" class="form-control" placeholder="Enter question or item" value="Will it rain?">
                                <button class="btn btn-danger btn-sm" onclick="removeInput(this)">×</button>
                            </div>
                            <div class="input-item">
                                <input type="text" class="form-control" placeholder="Enter question or item" value="Should I study now?">
                                <button class="btn btn-danger btn-sm" onclick="removeInput(this)">×</button>
                            </div>
                            <div class="input-item">
                                <input type="text" class="form-control" placeholder="Enter question or item" value="Is it time for lunch?">
                                <button class="btn btn-danger btn-sm" onclick="removeInput(this)">×</button>
                            </div>
                        </div>
                        <button class="btn btn-success btn-sm mt-2" id="addInputBtn">+ Add Input</button>
                    </div>

                    <button class="btn btn-primary w-100 btn-lg" id="startPickingBtn">Start Picking</button>
                </div>

                <div class="wheel-container" id="wheelContainer" style="display: none;">
                    <div class="pointer"></div>
                    <canvas id="wheel" width="400" height="400"></canvas>
                    <button class="spin-button" id="spinBtn">SPIN</button>
                </div>

                <div class="stats-grid" id="statsGrid" style="display: none;">
                    <div class="stat-box yes">
                        <h6>YES</h6>
                        <div class="count" id="yesCount">0</div>
                    </div>
                    <div class="stat-box no">
                        <h6>NO</h6>
                        <div class="count" id="noCount">0</div>
                    </div>
                    <div class="stat-box maybe" id="maybeStatBox" style="display: none;">
                        <h6>MAYBE</h6>
                        <div class="count" id="maybeCount">0</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="history-panel">
                    <h5>📋 History</h5>
                    <div id="historyContainer">
                        <p class="text-muted text-center">No history yet</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Result Modal --}}
    <div class="modal-backdrop-custom" id="modalBackdrop"></div>
    <div class="result-modal" id="resultModal">
        <div class="result-emoji" id="resultEmoji">🎉</div>
        <div class="result-text" id="resultText">YES</div>
        <h5 id="currentQuestion">Question here</h5>
        <div class="mt-4">
            <button class="btn btn-danger btn-lg me-2" id="removeBtn">Remove</button>
            <button class="btn btn-success btn-lg" id="continueBtn">Continue</button>
        </div>
        <p class="mt-3 text-muted"><small>Remaining: <span id="remainingCount">0</span></small></p>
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .stat-box {
            background: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .stat-box.yes {
            border-left: 5px solid #10b981;
        }

        .stat-box.no {
            border-left: 5px solid #ef4444;
        }

        .stat-box.maybe {
            border-left: 5px solid #f59e0b;
        }

        .stat-box h6 {
            margin: 0;
            color: #6c757d;
            font-size: 0.875rem;
        }

        .stat-box .count {
            font-size: 2rem;
            font-weight: bold;
            margin: 5px 0;
        }

        .stat-box.yes .count {
            color: #10b981;
        }

        .stat-box.no .count {
            color: #ef4444;
        }

        .stat-box.maybe .count {
            color: #f59e0b;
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

        .result-text {
            font-size: 3rem;
            font-weight: bold;
            margin: 20px 0;
        }

        .result-text.yes {
            color: #10b981;
        }

        .result-text.no {
            color: #ef4444;
        }

        .result-text.maybe {
            color: #f59e0b;
        }

        .history-panel {
            background: white;
            padding: 20px;
            border-radius: 10px;
            max-height: 300px;
            overflow-y: auto;
        }

        .history-item {
            padding: 10px;
            margin: 5px 0;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .history-item.yes {
            background: #d1fae5;
            border-left: 4px solid #10b981;
        }

        .history-item.no {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
        }

        .history-item.maybe {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
        }

        .input-item {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .input-item input {
            flex: 1;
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
        const resultEmoji = document.getElementById('resultEmoji');
        const currentQuestion = document.getElementById('currentQuestion');
        const wheelContainer = document.getElementById('wheelContainer');
        const statsGrid = document.getElementById('statsGrid');
        const startPickingBtn = document.getElementById('startPickingBtn');
        const modeSelect = document.getElementById('modeSelect');
        const inputsContainer = document.getElementById('inputsContainer');
        const addInputBtn = document.getElementById('addInputBtn');
        const historyContainer = document.getElementById('historyContainer');
        const yesCountEl = document.getElementById('yesCount');
        const noCountEl = document.getElementById('noCount');
        const maybeCountEl = document.getElementById('maybeCount');
        const maybeStatBox = document.getElementById('maybeStatBox');
        const remainingCountEl = document.getElementById('remainingCount');
        const removeBtn = document.getElementById('removeBtn');
        const continueBtn = document.getElementById('continueBtn');

        let mode = 'yes-no';
        let options = [];
        let items = [];
        let currentItem = '';
        let currentResult = '';
        let stats = { yes: 0, no: 0, maybe: 0 };
        let history = [];
        let isSpinning = false;
        let startAngle = 0;
        let arc = 0;

        const audioContext = new (window.AudioContext || window.webkitAudioContext)();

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

        function getInputItems() {
            const inputs = inputsContainer.querySelectorAll('input');
            return Array.from(inputs)
                .map(input => input.value.trim())
                .filter(val => val !== '');
        }

        function startPicking() {
            mode = modeSelect.value;
            items = getInputItems();

            if (items.length === 0) {
                alert('Please add at least one item!');
                return;
            }

            options = mode === 'yes-no' ? ['YES', 'NO'] : ['YES', 'NO', 'MAYBE'];
            stats = { yes: 0, no: 0, maybe: 0 };
            history = [];

            wheelContainer.style.display = 'block';
            statsGrid.style.display = 'grid';
            maybeStatBox.style.display = mode === 'yes-no-maybe' ? 'block' : 'none';

            updateStats();
            updateHistory();
            drawWheel();
        }

        function drawWheel() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const centerX = canvas.width / 2;
            const centerY = canvas.height / 2;
            const radius = 200;

            arc = Math.PI / (options.length / 2);

            const colors = {
                'YES': '#10b981',
                'NO': '#ef4444',
                'MAYBE': '#f59e0b'
            };

            for (let i = 0; i < options.length; i++) {
                const angle = startAngle + i * arc;

                ctx.fillStyle = colors[options[i]];
                ctx.beginPath();
                ctx.arc(centerX, centerY, radius, angle, angle + arc, false);
                ctx.lineTo(centerX, centerY);
                ctx.fill();

                ctx.save();
                ctx.fillStyle = 'white';
                ctx.font = 'bold 24px Arial';
                ctx.translate(
                    centerX + Math.cos(angle + arc / 2) * radius * 0.7,
                    centerY + Math.sin(angle + arc / 2) * radius * 0.7
                );
                ctx.rotate(angle + arc / 2 + Math.PI / 2);
                ctx.fillText(options[i], -ctx.measureText(options[i]).width / 2, 0);
                ctx.restore();
            }

            ctx.strokeStyle = 'white';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.arc(centerX, centerY, radius, 0, 2 * Math.PI);
            ctx.stroke();
        }

        function spin() {
            if (isSpinning || items.length === 0) return;

            isSpinning = true;
            spinBtn.disabled = true;
            hideModal();

            currentItem = items[0];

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
            const degrees = startAngle * 180 / Math.PI + 90;
            const arcd = arc * 180 / Math.PI;
            const index = Math.floor((360 - degrees % 360) / arcd);
            currentResult = options[index].toLowerCase();

            playSuccessSound();
            setTimeout(playClapSound, 200);

            const emojis = {
                'yes': '✅',
                'no': '❌',
                'maybe': '🤔'
            };

            resultEmoji.textContent = emojis[currentResult];
            resultText.textContent = options[index];
            resultText.className = 'result-text ' + currentResult;
            currentQuestion.textContent = currentItem;
            remainingCountEl.textContent = items.length;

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

        function removeItem() {
            stats[currentResult]++;
            history.unshift({
                item: currentItem,
                result: currentResult,
                time: new Date().toLocaleTimeString()
            });

            items.shift();

            updateStats();
            updateHistory();
            hideModal();

            if (items.length === 0) {
                showFinalResults();
            }
        }

        function continueWithoutRemove() {
            hideModal();
        }

        function updateStats() {
            yesCountEl.textContent = stats.yes;
            noCountEl.textContent = stats.no;
            maybeCountEl.textContent = stats.maybe;
        }

        function updateHistory() {
            if (history.length === 0) {
                historyContainer.innerHTML = '<p class="text-muted text-center">No history yet</p>';
                return;
            }

            historyContainer.innerHTML = '';
            history.forEach(item => {
                const div = document.createElement('div');
                div.className = 'history-item ' + item.result;
                div.innerHTML = `
                    <div>
                        <strong>${item.result.toUpperCase()}</strong>
                        <div><small>${item.item}</small></div>
                    </div>
                    <small class="text-muted">${item.time}</small>
                `;
                historyContainer.appendChild(div);
            });
        }

        function showFinalResults() {
            alert(`All done!\n\nYES: ${stats.yes}\nNO: ${stats.no}${mode === 'yes-no-maybe' ? '\nMAYBE: ' + stats.maybe : ''}`);
        }

        function addInput() {
            const div = document.createElement('div');
            div.className = 'input-item';
            div.innerHTML = `
                <input type="text" class="form-control" placeholder="Enter question or item">
                <button class="btn btn-danger btn-sm" onclick="removeInput(this)">×</button>
            `;
            inputsContainer.appendChild(div);
        }

        function removeInput(button) {
            if (inputsContainer.children.length > 1) {
                button.parentElement.remove();
            }
        }

        spinBtn.addEventListener('click', spin);
        startPickingBtn.addEventListener('click', startPicking);
        addInputBtn.addEventListener('click', addInput);
        removeBtn.addEventListener('click', removeItem);
        continueBtn.addEventListener('click', continueWithoutRemove);
        modalBackdrop.addEventListener('click', hideModal);
    </script>
 @endsection
