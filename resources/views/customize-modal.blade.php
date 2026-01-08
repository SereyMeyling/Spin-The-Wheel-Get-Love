@extends('layouts.app')

@section('title', 'Spin the Wheel - Get Love')

@section('content')

<!-- Customize Modal HTML -->
<div class="customize-modal-backdrop" id="customizeBackdrop"></div>
<div class="customize-modal" id="customizeModal">
    <div class="customize-modal-header">
        <h3>⚙️ Customize</h3>
        <button class="close-customize" onclick="closeCustomizeModal()">&times;</button>
    </div>

    <div class="customize-tabs">
        <button class="customize-tab active" data-tab="during-spin">During Spin</button>
        <button class="customize-tab" data-tab="after-spin">After Spin</button>
        <button class="customize-tab" data-tab="appearance">Appearance</button>
    </div>

    <div class="customize-modal-body">
        <!-- During Spin Tab -->
        <div class="customize-section active" id="during-spin">
            <div class="setting-group">
                <label class="setting-label">Sound</label>
                <select class="setting-control" id="duringSpinSound">
                    <option value="ticking">Ticking sound</option>
                    <option value="whoosh">Whoosh sound</option>
                    <option value="none">No sound</option>
                </select>
                <div class="sound-controls">
                    <button class="sound-btn" onclick="playDuringSound()">▶ Preview</button>
                    <button class="sound-btn" onclick="stopDuringSound()">⏹ Stop</button>
                </div>
            </div>

            <div class="setting-group">
                <label class="setting-label">Volume</label>
                <input type="range" class="volume-slider" id="duringVolume" min="0" max="100" value="50">
                <div class="volume-labels">
                    <span>0%</span>
                    <span>25%</span>
                    <span>50%</span>
                    <span>75%</span>
                    <span>100%</span>
                </div>
            </div>

            <div class="setting-group">
                <div class="checkbox-group">
                    <input type="checkbox" id="displayDuplicates" checked>
                    <label for="displayDuplicates">Display duplicates</label>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="spinSlowly">
                    <label for="spinSlowly">Spin slowly</label>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="showTitle" checked>
                    <label for="showTitle">Show title</label>
                </div>
            </div>

            <div class="setting-group">
                <label class="setting-label">Spin time (seconds): <span id="spinTimeValue">10</span></label>
                <input type="range" class="spin-time-slider" id="spinTime" min="1" max="60" value="10">
                <div class="volume-labels">
                    <span>1</span>
                    <span>10</span>
                    <span>20</span>
                    <span>30</span>
                    <span>40</span>
                    <span>50</span>
                    <span>60</span>
                </div>
            </div>
        </div>

        <!-- After Spin Tab -->
        <div class="customize-section" id="after-spin">
            <div class="setting-group">
                <label class="setting-label">Sound</label>
                <select class="setting-control" id="afterSpinSound">
                    <option value="subdued">Subdued applause</option>
                    <option value="applause">Loud applause</option>
                    <option value="fanfare">Fanfare</option>
                    <option value="celebration">Celebration</option>
                    <option value="none">No sound</option>
                </select>
                <div class="sound-controls">
                    <button class="sound-btn" onclick="playAfterSound()">▶ Preview</button>
                    <button class="sound-btn" onclick="stopAfterSound()">⏹ Stop</button>
                </div>
            </div>

            <div class="setting-group">
                <label class="setting-label">Volume</label>
                <input type="range" class="volume-slider" id="afterVolume" min="0" max="100" value="50">
                <div class="volume-labels">
                    <span>0%</span>
                    <span>25%</span>
                    <span>50%</span>
                    <span>75%</span>
                    <span>100%</span>
                </div>
            </div>

            <div class="setting-group">
                <div class="checkbox-group">
                    <input type="checkbox" id="animateWinner">
                    <label for="animateWinner">Animate winning entry</label>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="launchConfetti" checked>
                    <label for="launchConfetti">Launch confetti</label>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="autoRemove">
                    <label for="autoRemove">Auto-remove winner after 5 seconds</label>
                </div>
            </div>

            <div class="setting-group">
                <div class="checkbox-group">
                    <input type="checkbox" id="displayPopup" checked>
                    <label for="displayPopup">Display popup with message:</label>
                </div>
                <input type="text" class="setting-control" id="popupMessage" value="We have a winner!" placeholder="Enter custom message">
            </div>

            <div class="setting-group">
                <div class="checkbox-group">
                    <input type="checkbox" id="displayRemoveBtn" checked>
                    <label for="displayRemoveBtn">Display the "Remove" button</label>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="playSoundOnRemove">
                    <label for="playSoundOnRemove">Play a click sound when the winner is removed</label>
                </div>
            </div>
        </div>

        <!-- Appearance Tab -->
        <div class="customize-section" id="appearance">
            <div class="setting-group">
                <label class="setting-label">Theme</label>
                <div class="theme-selector">
                    <div class="theme-option active" data-theme="light">
                        <div class="theme-preview light"></div>
                        <strong>Light Theme</strong>
                        <div><small>Default bright theme</small></div>
                    </div>
                    <div class="theme-option" data-theme="dark">
                        <div class="theme-preview dark"></div>
                        <strong>Dark Theme</strong>
                        <div><small>Easy on the eyes</small></div>
                    </div>
                </div>
            </div>

            <div class="setting-group">
                <label class="setting-label">Wheel Title</label>
                <input type="text" class="setting-control" id="wheelTitle" placeholder="Enter wheel title">
            </div>

            <div class="setting-group">
                <label class="setting-label">Font Size</label>
                <select class="setting-control" id="fontSize">
                    <option value="small">Small</option>
                    <option value="medium" selected>Medium</option>
                    <option value="large">Large</option>
                </select>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .customize-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 2000;
        display: none;
    }

    .customize-modal-backdrop.show {
        display: block;
        animation: fadeIn 0.3s ease-out;
    }

    .customize-modal {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: var(--modal-bg, white);
        color: var(--modal-text, #000);
        border-radius: 15px;
        padding: 0;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        z-index: 2010;
        display: none;
        width: 90%;
        max-width: 700px;
        max-height: 85vh;
        overflow: hidden;
    }

    .customize-modal.show {
        display: block;
        animation: modalPop 0.3s ease-out;
    }

    .customize-modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .customize-modal-header h3 {
        margin: 0;
        font-size: 1.5rem;
    }

    .close-customize {
        background: none;
        border: none;
        color: white;
        font-size: 2rem;
        cursor: pointer;
        line-height: 1;
        padding: 0;
        width: 30px;
        height: 30px;
    }

    .customize-tabs {
        display: flex;
        background: var(--tabs-bg, #f8f9fa);
        border-bottom: 1px solid var(--border-color, #dee2e6);
    }

    .customize-tab {
        flex: 1;
        padding: 15px;
        text-align: center;
        cursor: pointer;
        border: none;
        background: transparent;
        color: var(--text-color, #666);
        font-weight: 500;
        transition: all 0.3s;
    }

    .customize-tab.active {
        background: var(--modal-bg, white);
        color: #667eea;
        border-bottom: 3px solid #667eea;
    }

    .customize-modal-body {
        padding: 30px;
        max-height: calc(85vh - 180px);
        overflow-y: auto;
    }

    .customize-section {
        display: none;
    }

    .customize-section.active {
        display: block;
    }

    .setting-group {
        margin-bottom: 25px;
    }

    .setting-label {
        display: block;
        font-weight: 600;
        margin-bottom: 10px;
        color: var(--text-color, #333);
    }

    .setting-control {
        width: 100%;
        padding: 10px 15px;
        border: 2px solid var(--border-color, #ddd);
        border-radius: 8px;
        background: var(--input-bg, white);
        color: var(--text-color, #000);
        font-size: 1rem;
    }

    .volume-slider {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        background: var(--slider-bg, #ddd);
        outline: none;
        -webkit-appearance: none;
    }

    .volume-slider::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #667eea;
        cursor: pointer;
    }

    .volume-slider::-moz-range-thumb {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #667eea;
        cursor: pointer;
        border: none;
    }

    .volume-labels {
        display: flex;
        justify-content: space-between;
        margin-top: 5px;
        font-size: 0.875rem;
        color: var(--text-muted, #6c757d);
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .checkbox-group input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }

    .checkbox-group label {
        margin: 0;
        cursor: pointer;
        color: var(--text-color, #333);
    }

    .sound-controls {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }

    .sound-btn {
        padding: 8px 15px;
        border: 2px solid #667eea;
        background: var(--btn-bg, white);
        color: #667eea;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .sound-btn:hover {
        background: #667eea;
        color: white;
    }

    .theme-selector {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .theme-option {
        padding: 20px;
        border: 3px solid var(--border-color, #ddd);
        border-radius: 12px;
        cursor: pointer;
        text-align: center;
        transition: all 0.3s;
    }

    .theme-option.active {
        border-color: #667eea;
        background: rgba(102, 126, 234, 0.1);
    }

    .theme-option:hover {
        border-color: #667eea;
    }

    .theme-preview {
        width: 100%;
        height: 80px;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .theme-preview.light {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    }

    .theme-preview.dark {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    }

    .spin-time-slider {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        background: var(--slider-bg, #ddd);
        outline: none;
        -webkit-appearance: none;
    }

    .spin-time-slider::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #667eea;
        cursor: pointer;
    }

    .spin-time-slider::-moz-range-thumb {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #667eea;
        cursor: pointer;
        border: none;
    }

    /* Dark theme variables */
    body.dark-theme {
        --modal-bg: #1a1a2e;
        --modal-text: #ffffff;
        --tabs-bg: #0f0f1e;
        --border-color: #2d2d44;
        --text-color: #ffffff;
        --text-muted: #a0a0a0;
        --input-bg: #252538;
        --slider-bg: #2d2d44;
        --btn-bg: #252538;
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%) !important;
    }

    body.dark-theme .navbar {
        background-color: #0f0f1e !important;
        border-bottom: 1px solid #2d2d44;
    }

    body.dark-theme .settings-panel,
    body.dark-theme .history-panel,
    body.dark-theme .stats-box,
    body.dark-theme .main-container {
        background: #1a1a2e !important;
        color: white;
        border: 1px solid #2d2d44;
    }

    body.dark-theme .form-control,
    body.dark-theme .form-select {
        background: #252538;
        color: white;
        border-color: #2d2d44;
    }

    body.dark-theme .alert {
        background: #252538;
        color: white;
        border-color: #2d2d44;
    }
</style>
@endsection

@section('scripts')
<script>
    // Customize Modal Functions
    function openCustomizeModal() {
        document.getElementById('customizeBackdrop').classList.add('show');
        document.getElementById('customizeModal').classList.add('show');
        loadSettings();
    }

    function closeCustomizeModal() {
        document.getElementById('customizeBackdrop').classList.remove('show');
        document.getElementById('customizeModal').classList.remove('show');
        saveSettings();
    }

    // Tab switching
    document.querySelectorAll('.customize-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.customize-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.customize-section').forEach(s => s.classList.remove('active'));

            tab.classList.add('active');
            document.getElementById(tab.dataset.tab).classList.add('active');
        });
    });

    // Theme switching
    document.querySelectorAll('.theme-option').forEach(option => {
        option.addEventListener('click', () => {
            document.querySelectorAll('.theme-option').forEach(o => o.classList.remove('active'));
            option.classList.add('active');

            const theme = option.dataset.theme;
            if (theme === 'dark') {
                document.body.classList.add('dark-theme');
            } else {
                document.body.classList.remove('dark-theme');
            }

            localStorage.setItem('wheelTheme', theme);
        });
    });

    // Spin time slider
    document.getElementById('spinTime').addEventListener('input', (e) => {
        document.getElementById('spinTimeValue').textContent = e.target.value;
    });

    // Save settings to localStorage
    function saveSettings() {
        const settings = {
            duringSpinSound: document.getElementById('duringSpinSound').value,
            duringVolume: document.getElementById('duringVolume').value,
            afterSpinSound: document.getElementById('afterSpinSound').value,
            afterVolume: document.getElementById('afterVolume').value,
            displayDuplicates: document.getElementById('displayDuplicates').checked,
            spinSlowly: document.getElementById('spinSlowly').checked,
            showTitle: document.getElementById('showTitle').checked,
            spinTime: document.getElementById('spinTime').value,
            animateWinner: document.getElementById('animateWinner').checked,
            launchConfetti: document.getElementById('launchConfetti').checked,
            autoRemove: document.getElementById('autoRemove').checked,
            displayPopup: document.getElementById('displayPopup').checked,
            popupMessage: document.getElementById('popupMessage').value,
            displayRemoveBtn: document.getElementById('displayRemoveBtn').checked,
            playSoundOnRemove: document.getElementById('playSoundOnRemove').checked,
            wheelTitle: document.getElementById('wheelTitle').value,
            fontSize: document.getElementById('fontSize').value
        };

        localStorage.setItem('wheelSettings', JSON.stringify(settings));

        // Trigger event for other scripts to listen
        window.dispatchEvent(new CustomEvent('settingsUpdated', { detail: settings }));
    }

    // Load settings from localStorage
    function loadSettings() {
        const savedSettings = localStorage.getItem('wheelSettings');
        if (savedSettings) {
            const settings = JSON.parse(savedSettings);

            document.getElementById('duringSpinSound').value = settings.duringSpinSound || 'ticking';
            document.getElementById('duringVolume').value = settings.duringVolume || 50;
            document.getElementById('afterSpinSound').value = settings.afterSpinSound || 'subdued';
            document.getElementById('afterVolume').value = settings.afterVolume || 50;
            document.getElementById('displayDuplicates').checked = settings.displayDuplicates !== false;
            document.getElementById('spinSlowly').checked = settings.spinSlowly || false;
            document.getElementById('showTitle').checked = settings.showTitle !== false;
            document.getElementById('spinTime').value = settings.spinTime || 10;
            document.getElementById('spinTimeValue').textContent = settings.spinTime || 10;
            document.getElementById('animateWinner').checked = settings.animateWinner || false;
            document.getElementById('launchConfetti').checked = settings.launchConfetti !== false;
            document.getElementById('autoRemove').checked = settings.autoRemove || false;
            document.getElementById('displayPopup').checked = settings.displayPopup !== false;
            document.getElementById('popupMessage').value = settings.popupMessage || 'We have a winner!';
            document.getElementById('displayRemoveBtn').checked = settings.displayRemoveBtn !== false;
            document.getElementById('playSoundOnRemove').checked = settings.playSoundOnRemove || false;
            document.getElementById('wheelTitle').value = settings.wheelTitle || '';
            document.getElementById('fontSize').value = settings.fontSize || 'medium';
        }

        // Load theme
        const theme = localStorage.getItem('wheelTheme') || 'light';
        if (theme === 'dark') {
            document.body.classList.add('dark-theme');
            document.querySelectorAll('.theme-option').forEach(o => o.classList.remove('active'));
            document.querySelector('[data-theme="dark"]').classList.add('active');
        }
    }

    // Sound preview functions (placeholder)
    function playDuringSound() {
        console.log('Playing during spin sound...');
    }

    function stopDuringSound() {
        console.log('Stopping during spin sound...');
    }

    function playAfterSound() {
        console.log('Playing after spin sound...');
    }

    function stopAfterSound() {
        console.log('Stopping after spin sound...');
    }

    // Close modal on backdrop click
    document.getElementById('customizeBackdrop').addEventListener('click', closeCustomizeModal);

    // Load settings on page load
    window.addEventListener('DOMContentLoaded', () => {
        const theme = localStorage.getItem('wheelTheme') || 'light';
        if (theme === 'dark') {
            document.body.classList.add('dark-theme');
        }
    });
</script>
@endsection
