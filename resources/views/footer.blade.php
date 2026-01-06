<footer class="footer bg-body-tertiary border-top mt-5">
    <div class="container py-4">
        <div class="row text-center text-md-start align-items-start">

            <!-- Logo & Name -->
            <div class="col-md-4 mb-3">
                <h6 class="fst-italic">
                    <img src="{{ asset('images/logo.png') }}" style="width: 50px;height:50px;" alt="">
                    SPIN THE WHEEL GET LOVE
                </h6>
                <p class="text-muted small">
                    Fun spin tools for decisions, teams, numbers & love ❤️
                </p>
            </div>

            <!-- Help / Menu -->
            <div class="col-md-4 mb-3">
                <h6 class="fw-semibold">Help</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="footer-link">Customize</a></li>
                    <li><a href="{{ route('spin') }}" class="footer-link">Spin Wheel</a></li>
                    <li><a href="{{ route('team-picker') }}" class="footer-link">Team Picker</a></li>
                    <li><a href="{{ route('yes-no-picker') }}" class="footer-link">Yes No Picker</a></li>
                    <li><a href="{{ route('wheel-number') }}" class="footer-link">Wheel Number With Member</a></li>
                    <li><a href="{{ route('number-picker') }}" class="footer-link">Number Picker Wheel</a></li>
                    <li><a href="{{ route('contact') }}" class="footer-link">Contact</a></li>
                </ul>
            </div>

            <!-- Social -->
            <div class="col-md-4 mb-3">
                <h6 class="fw-semibold">Follow Us</h6>
                <div class="footer-social">
                    <a href="https://www.facebook.com/share/1Z46Jx9jkN" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://github.com/SereyMeyling?tab=repositories" title="GitHub"><i class="fab fa-github"></i></a>
                    <a href="https://www.youtube.com/channel/UCjPPgUUKWG6Y4zAOoHd0ezw" title="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="https://t.me/Sereymeyling" title="Telegram"><i class="fab fa-telegram"></i></a>
                </div>
            </div>

        </div>

        <hr>

        <!-- Copyright -->
        <div class="text-center small text-muted">
            © <span id="year"></span>
            Developed by <strong>Chhiv Serey Meyling</strong>. All rights reserved.
        </div>
    </div>
</footer>

