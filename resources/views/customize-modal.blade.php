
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

