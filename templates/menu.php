<body>
    <!-- TopAppBar Component -->
    <header class="top-app-bar fixed-top">
        <div class="container-xl">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <button class="icon-btn d-md-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar"
                        aria-label="Toggle navigation">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <a class="brand-logo" href="/">The Curator</a>
                </div>

                <?php if($_SESSION['userId']): ?>
                    <nav class="d-none d-md-flex align-items-center gap-4">
                        <a class="nav-link-custom " href="profile.html">Главная</a>
                        <a class="nav-link-custom " href="profile.html">Статьи</a>
                        <a class="nav-link-custom " href="profile.html">Контакты</a>
                        <a class="nav-link-custom " href="/?act=profile">Профиль</a>
                    </nav>
                    <div class="d-flex align-items-center gap-3">
                        <button class="icon-btn">
                            <span class="material-symbols-outlined">search</span>
                        </button>
                        <a class="btn btn-dark" href="/?act=logout">Выход</a>
                    </div>
                <?php else: ?>
                    <nav class="d-none d-md-flex align-items-center gap-4">
                        <a class="nav-link-custom " href="profile.html">Главная</a>
                        <a class="nav-link-custom " href="profile.html">Статьи</a>
                        <a class="nav-link-custom " href="profile.html">Контакты</a>
                    </nav>
                    <div class="d-flex align-items-center gap-3">
                        <button class="icon-btn">
                            <span class="material-symbols-outlined">search</span>
                        </button>
                        <a class="btn btn-dark" href="/?act=registration">Регистрация</a>
                        <a class="btn btn-dark" href="/?act=login">Вход</a>
                    </div>
                <?php endif; ?>
                
            </div>
        </div>
    </header>
    <!-- Offcanvas Navbar -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
        aria-labelledby="offcanvasNavbarLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasNavbarLabel">The Curator</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                <li class="nav-item">
                    <a class="nav-link " aria-current="page" href="index.html">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="articles.html">Articles</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="profile.html">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="admin/index.html">Admin</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="login.html">Login</a>
                </li>
            </ul>
        </div>
    </div>