<?php require_once 'header.php'; ?>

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
                    <a class="brand-logo" href="index.html">The Curator</a>
                </div>
                <nav class="d-none d-md-flex align-items-center gap-4">
                    <a class="nav-link-custom active" href="index.html">Home</a>
                    <a class="nav-link-custom" href="articles.html">Articles</a>
                    <a class="nav-link-custom" href="profile.html">Profile</a>
                    <a class="nav-link-custom" href="admin/index.html">Admin</a>
                </nav>
                <div class="d-flex align-items-center gap-3">
                    <button class="icon-btn">
                        <span class="material-symbols-outlined">search</span>
                    </button>
                    <a class="btn btn-dark" href="/?act=registration">Регистрация</a>
                    <a class="btn btn-dark" href="login.html">Вход</a>
                    <a class="btn btn-dark" href="login.html">Выход</a>
                </div>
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
                    <a class="nav-link active" aria-current="page" href="index.html">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="articles.html">Articles</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="profile.html">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin/index.html">Admin</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="login.html">Login</a>
                </li>
            </ul>
        </div>
    </div>
            </div>
        </div>
    </header>
    <main>
        <!-- Hero Section: Featured Post -->
        <section class="container-xl hero-section">
            <div class="hero-card">
                <div class="row g-0">
                    <div class="col-lg-7 hero-image-container">
                        <img alt="Featured Architecture" class="hero-image"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuClBfa4jwvQMQ_kwZthjShgc8eBBz0lJJDV5_Ov9zgJkvN5HL1FVYVzRoZ3IIE2RaFxp9qlZ5sORDmwB2Ip9SzaHXYEdlPYDzlKHrv6Zc524jE7LGqmXrJDovDHbzTAErbdgn4DQvPCkLzqGvkzetDoxE2XqrrErxUUFf2nhQUc-sJLJ3KgE2qWkixQTACfDz0zEhvCTjoDZkdBJPI24pR6ZtwdY32QVD8FYf118IDe_yO9e2YYcKk4G7EgAp53_kx6kkQ5XXgLnRIe" />
                    </div>
                    <div class="col-lg-5 hero-content">
                        <span class="category-tag">Featured Design</span>
                        <h2 class="hero-title">The Evolution of Sustainable Urban Density</h2>
                        <p class="hero-description">Exploring how metropolitan landscapes are adapting to a post-carbon
                            world through vertical forests and adaptive reuse of industrial concrete shells.</p>
                        <div class="d-flex align-items-center mb-4">
                            <img alt="Julian Thorne" class="author-avatar"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDi1R9wot76MSun5BshTA1z0yzf6R1IAiyKzfcPazPvOrTcgpaVikcJwCaXyV8juVqKYx7ko0EKVPMNN-yo-wGt72ddloWFj36cqec2Lw18twa6NR1Nwtesm28057hQjobl5UYBtthODrG8FTKHOpESWTc03-LxZJlWGRVDeFlzyzsxhhZR61kOAjMxFCHcft15Ag0990l6EYrvWDg_M8d4JqNx1LNyiOTz0ZD3gL9nyhtRWVkei2QadQetLk60vBRAD8LM_jalyXWJ"
                                style="width: 40px; height: 40px;" />
                            <div class="ms-2">
                                <div class="author-name" style="font-size: 0.875rem;">Julian Thorne</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Editorial Director • 5 min read
                                </div>
                            </div>
                        </div>
                        <div>
                            <a class="btn-editorial" href="#">Read Full Story</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Article Grid -->
        <section class="container-xl">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-5">
                <h3 class="fw-bold m-0">Latest Curations</h3>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-1">
                    <button class="filter-pill">Architecture</button>
                    <button class="filter-pill">Interiors</button>
                    <button class="filter-pill">Lifestyle</button>
                </div>
            </div>
            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-md-6 col-lg-4">
                    <article class="article-card">
                        <div class="article-img-wrapper">
                            <img alt="Interiors" class="article-img"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuArOGX4nfRO9CNN5y2aVPp-sLmLW4PD8Y7jQQj9G5bwFD6QJ3CPpnEYE3Y0QEG6JpLwQaJDY4tncLwa7Ie96mS5nWg65QlTtgVb1UmEK5nGVoIKPMbDV72rx_r_D5NC3y3VyPFRX-cyCkq2DyIP8NPved2mBE7mrMy3VBN49i72KQVMOObk-umeU2Lcnf4ppb0B8VH-8gD3Mir2g4DndxRxPhFpGtmdb9ZM5t3fNN0h0beaaXhnAnvB7h7qccaUG6cZmCHMysG21XaF" />
                        </div>
                        <div class="article-body">
                            <div class="article-meta">
                                <span>Interiors</span> <span class="date">• Oct 12, 2024</span>
                            </div>
                            <h4 class="article-title">The Quiet Power of Scandinavian Minimalist Textures</h4>
                            <p class="article-excerpt">Why tactile surfaces are becoming the new focal point in modern
                                residential design.</p>
                            <div class="author-info">
                                <div class="d-flex align-items-center">
                                    <img alt="Elena Rossi" class="author-avatar"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAUnIKDnZFP6em9ei-czu1QFaSLOQ-tqCAo3xAib1uD6x-8hCWYuIoP8fEX_8vqS4Ue0AvCYataZlqbmQgHqhWiy-2vCy0f1JHCrTnPatAUGBsIsKNI1Kz4V4q2YvbZRyve49bJE4Z5SvEMDIBEROmQzFiugwHyb-MfX1aFDuWeZ3-pWnYU4fxQybSJJ6zGt4tCIegTDoFioa42h1NrxJCNVJYl0Z7wLqPbVARcbXWffU7GGare0hWRCroeHbr5tcz1er4bZ1UFPMrC" />
                                    <span class="author-name">Elena Rossi</span>
                                </div>
                                <span class="material-symbols-outlined text-muted">bookmark</span>
                            </div>
                        </div>
                    </article>
                </div>
                <!-- Card 2 -->
                <div class="col-md-6 col-lg-4">
                    <article class="article-card">
                        <div class="article-img-wrapper">
                            <img alt="Brutalist Architecture" class="article-img"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuD453StqJuaaP4DtPyqjOwaRtVwr-8JOR6lunziWJ_622566GD8E2XL7xExSbYtbNA6Hm2EMYMwDh_NLePQLLMP1E50qo7vqXgjopQzt_DFtZRoTNZH7nqZPJaIcJO7PGpyeD97NWvvJQhVu8SRFwNXnL1hnk39NWUQjTO7V-p1zcu7HX9OSxCo6eAhq1nPSXjUEAD2a4Y3fOz9W8juNeAEnbI8BGuDj94w-QtI0ycigWSa1eF4L1cWl03bPxc64HjBObWyZiEE6Y1h" />
                        </div>
                        <div class="article-body">
                            <div class="article-meta">
                                <span>History</span> <span class="date">• Oct 10, 2024</span>
                            </div>
                            <h4 class="article-title">Concrete Dreams: Re-evaluating Brutalist Masterpieces</h4>
                            <p class="article-excerpt">A deep dive into the raw honesty of concrete and why these
                                massive structures are gaining a new generation of admirers.</p>
                            <div class="author-info">
                                <div class="d-flex align-items-center">
                                    <img alt="Marcus Vane" class="author-avatar"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAxWUPPQcBEz12b0zm1zMBOKJMs8ulWHHAdiFb3Hx4gFAU8guywBBYgC507WzalyQYCof64VvafBVmUYM8Wylm2nDrQs3DLa9mgC6ZNXGi3Ps_QUVVgWUfzJijWZf3y92qA_xNr28LdbDAhC-QjcSMDTVRtPsefeWZXz5c2RktY_IRg_eWNwAyxNzGDKX0RVmCdRIyy8WYq0to8B8C2gpo9tYwbTF1qbcPP7qULKl8u2MILcTHFYv3ybstDSvTfPVFCLJFEeAz3ExMm" />
                                    <span class="author-name">Marcus Vane</span>
                                </div>
                                <span class="material-symbols-outlined text-muted">bookmark</span>
                            </div>
                        </div>
                    </article>
                </div>
                <!-- Card 3 -->
                <div class="col-md-6 col-lg-4">
                    <article class="article-card">
                        <div class="article-img-wrapper">
                            <img alt="Urbanism" class="article-img"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuARtVWTNaQFy0iTFYcc0s57DlbncaDXCsyOTOVxPI7csV8HTnkbvJ5pwsv_km_yzWQ820MsEfveSENOm011OWFFa2MXwk6snjemjXf0223z336msaLVfspzuxuVTkaEMzWpFu_k63CQXlrCfdUzUHqpY0F2fNQ4IGcVIRegqfVXdlsC9dUeL4nYENjg0Anl4ba_TiAttFBy99vEubsmKljjwzML4Jsgyqfk1VUz3Q20soVHEh6HCDebc6arnjOxR-9wDDY9cHm5Vk5r" />
                        </div>
                        <div class="article-body">
                            <div class="article-meta">
                                <span>Urbanism</span> <span class="date">• Oct 08, 2024</span>
                            </div>
                            <h4 class="article-title">The 15-Minute City: Designing for Human Connection</h4>
                            <p class="article-excerpt">How urban planning is shifting focus from vehicles to
                                pedestrians, creating vibrant communities.</p>
                            <div class="author-info">
                                <div class="d-flex align-items-center">
                                    <img alt="Sarah Chen" class="author-avatar"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDjjdTUpnc8KVgt-Rm-8rHWOFe-OT4WHWBpj07H8bvwyGyNaP110FmvUVr9NdReCg8_fD1wFy5e0_GvL3-HW4dC19QRFoiJhM2yWApr-3E7d82ZFt-BC4d9FS1kG5aKfADdjobuqShiwH0pqsE0PbcX0GHUQ5y2YC29injkz6d9Ej2z2i7y33_kgKTxP8bOl1OXE0WAuL4uae-lHqJXjNnfRGr-AayhELJsCRmwVeYC5n4ZY2DOIJh4l2sG5rXDpEJ5i69byudBePxD" />
                                    <span class="author-name">Sarah Chen</span>
                                </div>
                                <span class="material-symbols-outlined text-muted">bookmark</span>
                            </div>
                        </div>
                    </article>
                </div>
                <!-- Card 4 -->
                <div class="col-md-6 col-lg-4">
                    <article class="article-card">
                        <div class="article-img-wrapper">
                            <img alt="Biophilic Design" class="article-img"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBW-joWK-9kDe9EWAbkVF1--AowWciukHZOtp1AJtfH27sjQHO4-aQkyfBZNa9KcxzzXOMIn2AQn24Lw7SchOzOZ9URqDdvFFU4_kUES_OVgJHKQ-h5sGf2MUdHy5PavxGNSL6u4Diyv_ghZLzk_r3rxCjndDjJz3TMx3sScTmgWvHpCAygKs6Xmn6Aq9hnOlu3qbeG41E_L-jBXcM9g-Huc-ZmLu3FvA7852sybzJxkeC6PrpJV8jfOEvyf5Ng62RQdVZOTxywx3Do" />
                        </div>
                        <div class="article-body">
                            <div class="article-meta">
                                <span>Biophilic</span> <span class="date">• Oct 05, 2024</span>
                            </div>
                            <h4 class="article-title">Bringing the Outside In: Wood and Light</h4>
                            <p class="article-excerpt">The psychological benefits of integrating natural elements into
                                office environments.</p>
                            <div class="author-info">
                                <div class="d-flex align-items-center">
                                    <img alt="Julian Thorne" class="author-avatar"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuA4CWRoUdrwaTfIa-pxiLFyRhiR6i9fwzkTgpIm2Lv7L9bq7oB8t65-iXTg7pWGzYUbqjtpfVSDJQAmSBhgfYu1UKJfCshNt4inpYlHJlxC-5o_vfo5RC22-z0C1Y-ud7cvejxK2HYim3fjikvLnJW3vcet_j2aRe37UjIb-PYuTieeSOjKoU1cbNI5nj5c5IcnjX3PrD8tt83UkhO2AdEDuPteQus2NTnDD33kcyUctre7iekAkdwf0r1fb-WfuIB2vh3uzTcKE7mN" />
                                    <span class="author-name">Julian Thorne</span>
                                </div>
                                <span class="material-symbols-outlined text-muted">bookmark</span>
                            </div>
                        </div>
                    </article>
                </div>
                <!-- Card 5 -->
                <div class="col-md-6 col-lg-4">
                    <article class="article-card">
                        <div class="article-img-wrapper">
                            <img alt="Luxury Pools" class="article-img"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuA5GnB4mM1_XQQ13U_gKbNMzB6wSK5ilLlLy0Nn2rnwLF4DhNQwFZ3dL-_G7Pj0bh1_J5mdEV88FcEL9BZL4sPbMiXcc5r1uSP0QIT0lnknYElVHkrIQ0dhzd7BlsYKQsBx58A1e2VCKH-Tr8I9QxpJTIS27rWQwJwlCpNtrBCQiFpJaZ4Nr6L7UFWjft6DL_VNQY5Skl1_I1vjaPTiWmsou0qqYvyvMAj0vpmmwcZmJi7KaHTk2X8_Qw52DGH6ULW52UTAaY_KoFh8" />
                        </div>
                        <div class="article-body">
                            <div class="article-meta">
                                <span>Luxury</span> <span class="date">• Oct 02, 2024</span>
                            </div>
                            <h4 class="article-title">Beyond the Blue: The Art of Aquatic Landscape</h4>
                            <p class="article-excerpt">How infinity pools are being redefined as kinetic sculptures in
                                modern estates.</p>
                            <div class="author-info">
                                <div class="d-flex align-items-center">
                                    <img alt="Elena Rossi" class="author-avatar"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCqqRNfQVyfz49mzvaBNOfVBCK6qi5Dnc3BsHaSmUN4qJZkmezBn9l6Q2ZPnwhQzQaRh9hIZTM3lZd0bID70480cQnFQUYLRd5x6KxvTbJUdU5itBCABVTpFpefehMH_mlaszjOIbxSlD9kv93dDHCPU2xwxvCLDmkHhwEEEQ_Bt8py7nBjFbZmX7Cj3VAJ_DsItr9Hhhqd7GghVrmf2HAsLFoar0TBrsba56yojqjVx-QZA48P4rARlySkzqxKo712aaSqTVpvj1cr" />
                                    <span class="author-name">Elena Rossi</span>
                                </div>
                                <span class="material-symbols-outlined text-muted">bookmark</span>
                            </div>
                        </div>
                    </article>
                </div>
                <!-- Card 6 -->
                <div class="col-md-6 col-lg-4">
                    <article class="article-card">
                        <div class="article-img-wrapper">
                            <img alt="Technology" class="article-img"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAfPyu6ba9iHtkXUvb2-L6SI2WDHMWgOcFpCRb-BS2K0qtr6_zWeRq7wkbVUFryezrbus-pL3e_NZkzNRFMhumyYa3RYsOnEEXoTq9z1FO-abzmNfP5bqSbuiRvQXUo9bAhTjQ3Z5R1QNgqAH7Fasg4JHxhhjKXqek24hMVHgQCfABDzU8mAYyaMakcOpHOpN9KzlABCakZHevP-SfFhRKhL93b8LkSY7FMYT54fInq7kPH57NVPvTNVYoLm_6mzzmaBhhegviaq3Oo" />
                        </div>
                        <div class="article-body">
                            <div class="article-meta">
                                <span>Technology</span> <span class="date">• Sep 28, 2024</span>
                            </div>
                            <h4 class="article-title">Circadian Lighting: The Future of Workspace Wellness</h4>
                            <p class="article-excerpt">Smart lighting systems that mimic the sun’s cycle are improving
                                employee focus.</p>
                            <div class="author-info">
                                <div class="d-flex align-items-center">
                                    <img alt="Marcus Vane" class="author-avatar"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDW_e7xjsKsl_snaDxc3LrnhXX1JsTy2c5yxAFnPgR_GYDOCjfjHOMGpUwZRsZFQU5y-K8Rogx0hRTyt84j3_VeHuKO7dU8QW34ZF1EInpCdawdWP2ycNpas91iOGKe40cmJXwVMnNCnHsQ9KVPQnlTMygzGekKX_XZcWfa5FvcScHfRFHslibcoapSy0_ijeAq9YEgI0WdzLVYIF2NZdfwa5Gyl27sbtIVJuYlpO7tuhGdIfb3H-fpkflpGNznZtPyEilFoUHzbjat" />
                                    <span class="author-name">Marcus Vane</span>
                                </div>
                                <span class="material-symbols-outlined text-muted">bookmark</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
            <div class="text-center mt-5 py-4">
                <button class="btn btn-outline-primary px-5 py-3 fw-bold" style="border-width: 2px;">Load More
                    Articles</button>
            </div>
        </section>
    </main>

<?php require_once 'footer.php' ?>