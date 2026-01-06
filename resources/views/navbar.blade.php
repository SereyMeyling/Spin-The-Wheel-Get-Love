<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="/"> <img src="{{ asset('images/logo.png') }}" style="width: 50px;height:50px;" alt=""> SPIN THE WHEEL GET LOVE</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav gap-3">
                <li class="nav-item mx-2">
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
                <li class="nav-item mx-2">
                    <a class="nav-link" href="#" onclick="handleNew(); return false;">New🆕</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link" href="#" onclick="handleOpen(); return false;">Open📂</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link" href="#" onclick="handleSave(); return false;">Save⬇️</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

