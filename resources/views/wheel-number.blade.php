@extends('layouts.app')

@section('title', 'Spin the Wheel - Get Love')

@section('content')



    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
                <div class="settings-panel">
                    <h3 class="text-center mb-3">🎯 Wheel Number with Member</h3>
                    <p class="text-center text-muted mb-3">Assign any identifier (number/text) to members</p>

                    <div class="mb-3">
                        <label class="form-label">Add Identifier-Member Pairs</label>
                        <div id="pairsContainer">
                            <div class="pair-input">
                                <input type="text" class="form-control" placeholder="Identifier (number/text)" value="1">
                                <input type="text" class="form-control" placeholder="Member Name" value="John">
                                <button class="btn btn-danger btn-sm" onclick="removePair(this)">×</button>
                            </div>
                            <div class="pair-input">
                                <input type="text" class="form-control" placeholder="Identifier (number/text)" value="2">
                                <input type="text" class="form-control" placeholder="Member Name" value="Sarah">
                                <button class="btn btn-danger btn-sm" onclick="removePair(this)">×</button>
                            </div>
                            <div class="pair-input">
                                <input type="text" class="form-control" placeholder="Identifier (number/text)" value="A-1">
                                <input type="text" class="form-control" placeholder="Member Name" value="Mike">
                                <button class="btn btn-danger btn-sm" onclick="removePair(this)">×</button>
                            </div>
                            <div class="pair-input">
                                <input type="text" class="form-control" placeholder="Identifier (number/text)" value="Team-B">
                                <input type="text" class="form-control" placeholder="Member Name" value="Emma">
                                <button class="btn btn-danger btn-sm" onclick="removePair(this)">×</button>
                            </div>
                            <div class="pair-input">
                                <input type="text" class="form-control" placeholder="Identifier (number/text)" value="5">
                                <input type="text" class="form-control" placeholder="Member Name" value="David">
                                <button class="btn btn-danger btn-sm" onclick="removePair(this)">×</button>
                            </div>
                            <div class="pair-input">
                                <input type="text" class="form-control" placeholder="Identifier (number/text)" value="X-99">
                                <input type="text" class="form-control" placeholder="Member Name" value="Lisa">
                                <button class="btn btn-danger btn-sm" onclick="removePair(this)">×</button>
                            </div>
                        </div>
                        <button class="btn btn-success btn-sm mt-2" id="addPairBtn">+ Add Pair</button>
                    </div>

                    <button class="btn btn-primary w-100 btn-lg" id="updateWheelBtn">Update Wheel</button>
                </div>

                <div class="wheel-container" id="wheelContainer" style="display: none;">
                    <div class="pointer"></div>
                    <canvas id="wheel" width="400" height="400"></canvas>
                    <button class="spin-button" id="spinBtn">SPIN</button>
                </div>

                <div class="text-center mt-3" id="remainingInfo" style="display: none;">
                    <div class="alert alert-info">
                        Remaining: <strong id="remainingCount">0</strong> pairs
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="history-panel">
                    <h5>📋 Winners History</h5>
                    <div id="historyContainer">
                        <p class="text-muted text-center">No winners yet</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Result Modal --}}
    <div class="modal-backdrop-custom" id="modalBackdrop"></div>
    <div class="result-modal" id="resultModal">
        <div class="result-emoji">🎉</div>
        <h2>Winner!</h2>
        <div class="winner-box">
            <div class="winner-identifier" id="winnerIdentifier">1</div>
            <div class="winner-name" id="winnerName">John</div>
        </div>
        <div class="mt-4">
            <button class="btn btn-danger btn-lg me-2" id="removeBtn">Remove from Wheel</button>
            <button class="btn btn-success btn-lg" id="continueBtn">Continue</button>
        </div>
        <p class="mt-3 text-muted"><small>Remaining: <span id="modalRemainingCount">0</span> pairs</small></p>
    </div>

    {{-- Save Modal --}}
    <div class="modal-backdrop-custom" id="saveModalBackdrop"></div>
    <div class="save-modal" id="saveModal">
        <h4 class="mb-4">💾 Save Your Wheel</h4>
        <div class="save-option" onclick="saveAsWheel()">
            <div class="save-option-icon">🎡</div>
            <div>
                <strong>Save as .wheel</strong>
                <div><small class="text-muted">Save wheel data to reopen later</small></div>
            </div>
        </div>
        <div class="save-option" onclick="saveAsExcel()">
            <div class="save-option-icon">📊</div>
            <div>
                <strong>Save as Excel</strong>
                <div><small class="text-muted">Export data to Excel spreadsheet</small></div>
            </div>
        </div>
        <div class="save-option" onclick="saveAsImage()">
            <div class="save-option-icon">🖼️</div>
            <div>
                <strong>Save as Image</strong>
                <div><small class="text-muted">Export wheel as PNG image</small></div>
            </div>
        </div>
        <button class="btn btn-secondary w-100 mt-3" onclick="closeSaveModal()">Cancel</button>
    </div>

    {{-- Hidden file input for opening files --}}
    <input type="file" id="fileInput" accept=".wheel" style="display: none;">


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

        .pair-input {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .pair-input input {
            flex: 1;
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
            min-width: 450px;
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

        .winner-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
        }

        .winner-identifier {
            font-size: 3rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .winner-name {
            font-size: 2rem;
            margin-top: 10px;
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
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .save-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            z-index: 1070;
            display: none;
            min-width: 400px;
        }

        .save-modal.show {
            display: block;
            animation: modalPop 0.3s ease-out;
        }

        .save-option {
            padding: 15px;
            margin: 10px 0;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .save-option:hover {
            border-color: #667eea;
            background: #f8f9fa;
        }

        .save-option-icon {
            font-size: 2rem;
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
        const pairsContainer = document.getElementById('pairsContainer');
        const addPairBtn = document.getElementById('addPairBtn');
        const updateWheelBtn = document.getElementById('updateWheelBtn');
        const historyContainer = document.getElementById('historyContainer');
        const winnerIdentifier = document.getElementById('winnerIdentifier');
        const winnerName = document.getElementById('winnerName');
        const remainingCount = document.getElementById('remainingCount');
        const modalRemainingCount = document.getElementById('modalRemainingCount');
        const remainingInfo = document.getElementById('remainingInfo');
        const removeBtn = document.getElementById('removeBtn');
        const continueBtn = document.getElementById('continueBtn');
        const saveModal = document.getElementById('saveModal');
        const saveModalBackdrop = document.getElementById('saveModalBackdrop');
        const fileInput = document.getElementById('fileInput');

        let pairs = [];
        let allPairs = [];
        let currentWinner = null;
        let isSpinning = false;
        let startAngle = 0;
        let arc = 0;
        let history = [];

        const colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A', '#98D8C8', '#F7DC6F', '#a29bfe', '#fd79a8', '#fdcb6e', '#00b894'];

        const audioContext = new (window.AudioContext || window.webkitAudioContext)();

        // Make functions global for navbar access
        window.wheelNumberNew = createNew;
        window.wheelNumberSave = openSaveModal;
        window.wheelNumberOpen = openFile;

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

        function getPairs() {
            const pairElements = pairsContainer.querySelectorAll('.pair-input');
            const pairsList = [];

            pairElements.forEach(el => {
                const inputs = el.querySelectorAll('input');
                const identifier = inputs[0].value.trim();
                const name = inputs[1].value.trim();

                if (identifier && name) {
                    pairsList.push({ identifier, name });
                }
            });

            return pairsList;
        }

        function updateWheel() {
            allPairs = getPairs();

            if (allPairs.length === 0) {
                alert('Please add at least one identifier-member pair!');
                return;
            }

            pairs = [...allPairs];
            history = [];

            wheelContainer.style.display = 'block';
            remainingInfo.style.display = 'block';

            updateRemainingCount();
            updateHistory();
            drawWheel();
        }

        function drawWheel() {
            if (pairs.length === 0) {
                alert('All pairs have been selected! Click "Update Wheel" to start over.');
                wheelContainer.style.display = 'none';
                return;
            }

            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const centerX = canvas.width / 2;
            const centerY = canvas.height / 2;
            const radius = 200;

            arc = Math.PI / (pairs.length / 2);

            for (let i = 0; i < pairs.length; i++) {
                const angle = startAngle + i * arc;

                ctx.fillStyle = colors[i % colors.length];
                ctx.beginPath();
                ctx.arc(centerX, centerY, radius, angle, angle + arc, false);
                ctx.lineTo(centerX, centerY);
                ctx.fill();

                ctx.save();
                ctx.fillStyle = 'white';
                ctx.font = 'bold 14px Arial';
                ctx.translate(
                    centerX + Math.cos(angle + arc / 2) * radius * 0.7,
                    centerY + Math.sin(angle + arc / 2) * radius * 0.7
                );
                ctx.rotate(angle + arc / 2 + Math.PI / 2);
                const text = `${pairs[i].identifier}`;
                const displayText = text.length > 12 ? text.substring(0, 12) + '...' : text;
                ctx.fillText(displayText, -ctx.measureText(displayText).width / 2, 0);
                ctx.restore();
            }

            ctx.strokeStyle = 'white';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.arc(centerX, centerY, radius, 0, 2 * Math.PI);
            ctx.stroke();
        }

        function spin() {
            if (isSpinning || pairs.length === 0) return;

            isSpinning = true;
            spinBtn.disabled = true;
            hideModal();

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
            currentWinner = pairs[index];

            playSuccessSound();
            setTimeout(playClapSound, 200);
            setTimeout(playClapSound, 400);

            winnerIdentifier.textContent = currentWinner.identifier;
            winnerName.textContent = currentWinner.name;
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
                ...currentWinner,
                time: new Date().toLocaleTimeString()
            });

            pairs = pairs.filter(p => !(p.identifier === currentWinner.identifier && p.name === currentWinner.name));

            updateHistory();
            updateRemainingCount();
            drawWheel();
            hideModal();

            if (pairs.length === 0) {
                setTimeout(() => {
                    alert('All pairs completed! Click "Update Wheel" to start over.');
                    wheelContainer.style.display = 'none';
                    remainingInfo.style.display = 'none';
                }, 300);
            }
        }

        function updateRemainingCount() {
            remainingCount.textContent = pairs.length;
            modalRemainingCount.textContent = pairs.length;
        }

        function updateHistory() {
            if (history.length === 0) {
                historyContainer.innerHTML = '<p class="text-muted text-center">No winners yet</p>';
                return;
            }

            historyContainer.innerHTML = '';
            history.forEach((item, index) => {
                const div = document.createElement('div');
                div.className = 'history-item';
                div.innerHTML = `
                    <div><strong>#${index + 1}</strong></div>
                    <div><strong>ID:</strong> ${item.identifier}</div>
                    <div><strong>Name:</strong> ${item.name}</div>
                    <small class="text-muted">${item.time}</small>
                `;
                historyContainer.appendChild(div);
            });
        }

        function addPair() {
            const div = document.createElement('div');
            div.className = 'pair-input';
            div.innerHTML = `
                <input type="text" class="form-control" placeholder="Identifier (number/text)">
                <input type="text" class="form-control" placeholder="Member Name">
                <button class="btn btn-danger btn-sm" onclick="removePair(this)">×</button>
            `;
            pairsContainer.appendChild(div);
        }

        function removePair(button) {
            if (pairsContainer.children.length > 1) {
                button.parentElement.remove();
            } else {
                alert('You must have at least one pair!');
            }
        }

        // NEW functionality
        function createNew() {
            if (confirm('Create a new wheel? This will clear all current data.')) {
                pairsContainer.innerHTML = `
                    <div class="pair-input">
                        <input type="text" class="form-control" placeholder="Identifier (number/text)" value="1">
                        <input type="text" class="form-control" placeholder="Member Name" value="John">
                        <button class="btn btn-danger btn-sm" onclick="removePair(this)">×</button>
                    </div>
                `;
                pairs = [];
                allPairs = [];
                history = [];
                wheelContainer.style.display = 'none';
                remainingInfo.style.display = 'none';
                updateHistory();
            }
        }

        // SAVE functionality
        function openSaveModal() {
            const currentPairs = getPairs();
            if (currentPairs.length === 0) {
                alert('Please add some pairs before saving!');
                return;
            }
            saveModalBackdrop.classList.add('show');
            saveModal.classList.add('show');
        }

        function closeSaveModal() {
            saveModalBackdrop.classList.remove('show');
            saveModal.classList.remove('show');
        }

        function saveAsWheel() {
            const data = {
                type: 'wheel-number-member',
                pairs: getPairs(),
                allPairs: allPairs,
                history: history,
                timestamp: new Date().toISOString()
            };

            const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `wheel-${Date.now()}.wheel`;
            a.click();
            URL.revokeObjectURL(url);
            closeSaveModal();
        }

        function saveAsExcel() {
            const currentPairs = getPairs();
            const ws_data = [['Identifier', 'Member Name']];
            currentPairs.forEach(pair => {
                ws_data.push([pair.identifier, pair.name]);
            });

            const ws = XLSX.utils.aoa_to_sheet(ws_data);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Wheel Data');
            XLSX.writeFile(wb, `wheel-${Date.now()}.xlsx`);
            closeSaveModal();
        }

        function saveAsImage() {
            if (pairs.length === 0) {
                alert('Please update the wheel first before saving as image!');
                closeSaveModal();
                return;
            }

            const link = document.createElement('a');
            link.download = `wheel-${Date.now()}.png`;
            link.href = canvas.toDataURL();
            link.click();
            closeSaveModal();
        }

        // OPEN functionality
        function openFile() {
            fileInput.click();
        }

        fileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (event) => {
                try {
                    const data = JSON.parse(event.target.result);

                    if (data.type !== 'wheel-number-member') {
                        alert('Invalid wheel file!');
                        return;
                    }

                    // Load data
                    pairsContainer.innerHTML = '';
                    data.pairs.forEach(pair => {
                        const div = document.createElement('div');
                        div.className = 'pair-input';
                        div.innerHTML = `
                            <input type="text" class="form-control" placeholder="Identifier (number/text)" value="${pair.identifier}">
                            <input type="text" class="form-control" placeholder="Member Name" value="${pair.name}">
                            <button class="btn btn-danger btn-sm" onclick="removePair(this)">×</button>
                        `;
                        pairsContainer.appendChild(div);
                    });

                    allPairs = data.allPairs || data.pairs;
                    history = data.history || [];

                    updateHistory();
                    alert('Wheel data loaded successfully!');

                } catch (error) {
                    alert('Error loading file: ' + error.message);
                }
            };
            reader.readAsText(file);
            fileInput.value = '';
        });

        spinBtn.addEventListener('click', spin);
        addPairBtn.addEventListener('click', addPair);
        updateWheelBtn.addEventListener('click', updateWheel);
        removeBtn.addEventListener('click', removeWinner);
        continueBtn.addEventListener('click', hideModal);
        modalBackdrop.addEventListener('click', hideModal);
        saveModalBackdrop.addEventListener('click', closeSaveModal);
    </script>

@endsection
