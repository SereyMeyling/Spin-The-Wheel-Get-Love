<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="/">   <img src="{{ asset('images/logo.png') }}" style="width: 50px;height:50px;" alt=""> SPIN THE WHEEL GET LOVE</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="openCustomizeModal(); return false;">Customize</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Spin Type
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('spin') }}">Spin</a></li>
                        <li><a class="dropdown-item" href="{{ route('team-picker') }}">Team Picker</a></li>
                        <li><a class="dropdown-item" href="{{ route('yes-no-picker') }}">Yes No Picker</a></li>
                        <li><a class="dropdown-item" href="{{ route('wheel-number') }}">Wheel Number With Member</a></li>
                        <li><a class="dropdown-item" href="{{ route('number-picker') }}">Number Picker Wheel</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="handleNew(); return false;">New🆕</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="handleOpen(); return false;">Open📂</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="handleSave(); return false;">Save⬇️</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
    function handleNew() {
        // Check which page we're on and call the appropriate function
        if (typeof window.wheelNumberNew === 'function') {
            window.wheelNumberNew();
        } else if (typeof window.spinWheelNew === 'function') {
            window.spinWheelNew();
        } else if (typeof window.teamPickerNew === 'function') {
            window.teamPickerNew();
        } else if (typeof window.yesNoPickerNew === 'function') {
            window.yesNoPickerNew();
        } else if (typeof window.numberPickerNew === 'function') {
            window.numberPickerNew();
        } else {
            alert('New function not available on this page');
        }
    }

    function handleOpen() {
        // Check which page we're on and call the appropriate function
        if (typeof window.wheelNumberOpen === 'function') {
            window.wheelNumberOpen();
        } else if (typeof window.spinWheelOpen === 'function') {
            window.spinWheelOpen();
        } else if (typeof window.teamPickerOpen === 'function') {
            window.teamPickerOpen();
        } else if (typeof window.yesNoPickerOpen === 'function') {
            window.yesNoPickerOpen();
        } else if (typeof window.numberPickerOpen === 'function') {
            window.numberPickerOpen();
        } else {
            alert('Open function not available on this page');
        }
    }

    function handleSave() {
        // Check which page we're on and call the appropriate function
        if (typeof window.wheelNumberSave === 'function') {
            window.wheelNumberSave();
        } else if (typeof window.spinWheelSave === 'function') {
            window.spinWheelSave();
        } else if (typeof window.teamPickerSave === 'function') {
            window.teamPickerSave();
        } else if (typeof window.yesNoPickerSave === 'function') {
            window.yesNoPickerSave();
        } else if (typeof window.numberPickerSave === 'function') {
            window.numberPickerSave();
        } else {
            alert('Save function not available on this page');
        }
    }
</script>
