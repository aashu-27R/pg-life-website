

<!-- NAVBAR -->
<div class="header sticky-top">
    <nav class="navbar navbar-expand-md navbar-light">
        <a class="navbar-brand" href="../index.php">
            <img src="/img/logo.png" />
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#my-navbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="my-navbar">
            <ul class="navbar-nav">

                <li class="nav-item nav-guest">
                    <a class="nav-link" href="#" data-toggle="modal" data-target="#signup-modal">
                        <i class="fas fa-user"></i>Signup
                    </a>
                </li>
                <div class="nav-vl nav-guest"></div>
                <li class="nav-item nav-guest">
                    <a class="nav-link" href="#" data-toggle="modal" data-target="#login-modal">
                        <i class="fas fa-sign-in-alt"></i>Login
                    </a>
                </li>

                <li class="nav-item nav-auth d-none">
                    <span class="nav-name">Hi, <span id="nav-user-name">User</span></span>
                </li>
                <li class="nav-item nav-auth d-none">
                    <a class="nav-link" href="dashboard.php">
                        <i class="fas fa-user"></i>Dashboard
                    </a>
                </li>
                <div class="nav-vl nav-auth d-none"></div>
                <li class="nav-item nav-auth d-none">
                    <a class="nav-link" href="#" id="logout-link">
                        <i class="fas fa-sign-out-alt"></i>Logout
                    </a>
                </li>

            </ul>
        </div>
    </nav>
</div>
