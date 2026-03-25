<?php
require_once 'templates/header.php';
require_once 'templates/menu.php';
?>

        <main class="flex-grow-1 d-flex align-items-center justify-content-center py-5 mt-5">
        <div class="auth-container">
            <!-- Visual Narrative Side -->
            <div class="visual-narrative">
                <img alt="Minimalist architectural facade"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCPvWNyvFvz5NzxuEbniW4gJkjkLCDVdSVhJH6FqPGLQXxle7qCjED_T3XW6KHKtUKHAq427Fo08gU15PF1YV0JJ_VwpJMJKUFZJt6vELGGvicTLk1d9ZAIs3BJICbySEXRdnK7pM2TJ6DVU52ePriWfySLyYCDaKFITdU8ByKGOy0PFWkA0pc0uGKxBS19SFNPkFZ28htqN9vCmEr6XXm2KF5qE0O7OKWq3WRHyTwQx7SvIvYzCexCQluIQLHl71fJ1mzxbaLGmw3V" />
                <div class="position-relative z-1">
                    <h2 class="display-5 fw-black text-dark mb-4 lh-1">Форма авторизации Politics Blog</h2>
                </div>
                <div class="position-absolute top-0 end-0 translate-middle bg-primary opacity-10 rounded-circle"
                    style="width: 300px; height: 300px; filter: blur(80px); margin-top: -100px; margin-right: -100px;">
                </div>
            </div>
            <!-- Authentication Form Side -->
            <div class="auth-form-side">
                <div class="mb-4">
                    <h1 class="h3 fw-bold mb-1">Добро пожаловать</h1>
                    <p class="text-muted small">Введите данные в поля ввода</p>
                    <p><b><?=$error?></b></p>
                </div>
                <form action="" method="POST">
                    <div class="mb-4">
                        <label class="form-label-custom px-1" for="email">Почта</label>
                        <input class="form-control-custom" id="email" name="email" placeholder="Введите почту" required="" type="email" />
                        <span id="emailError" class="text-danger small" style="display: none;">Некорректный формат email.</span>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between">
                            <label class="form-label-custom px-1" for="password">Пароль</label>
                        </div>
                        <input class="form-control-custom" id="password" name="password" placeholder="••••••••" required="" type="password" />
                        <span id="passwordLengthError" class="text-danger small" style="display: none;">Пароль должен быть не менее 6 символов.</span>
                    </div>
                    <div class="pt-2">
                        <button class="btn-primary-custom d-flex align-items-center justify-content-center gap-2"
                            type="submit" id="registration">
                            <span>Вход</span>
                            <span class="material-symbols-outlined fs-5">arrow_forward</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
