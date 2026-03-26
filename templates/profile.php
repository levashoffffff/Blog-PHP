<?php 
    include_once 'templates/header.php';
    include_once 'templates/menu.php';  
?>
    <main class="container-xl" style="padding-top: 6rem; padding-bottom: 3rem;">
        <div class="row g-4">
            <!-- Sidebar - Profile Header -->
            <aside class="col-lg-4">
                <div class="profile-card text-center mb-4">
                    <div class="profile-img-container">
                        <label for="avatar-upload" class="profile-avatar-label">
                            <img alt="Marcus Thorne" class="profile-img" id="profile-avatar"
                                src="uploads/avatars/<?=$user['avatar']?>?v=<?=time()?>" />
                            <input type="file" id="avatar-upload" name="avatar" accept="image/*" style="display: none;">
                        </label>
                        <div class="verified-badge">
                            <span class="material-symbols-outlined"
                                style="font-size: 14px; font-variation-settings: 'FILL' 1;">verified</span>
                        </div>
                    </div>
                    <form action="/" method="post" class="p-4 mb-4" id="profile-form" enctype="multipart/form-data">
                        <input type="hidden" name="act" value="profile">
                        <input type="hidden" name="action_type" value="update_profile">
                        <div class="mb-3">
                            <div class="text-start d-flex justify-content-between align-items-center">
                                <label for="exampleInputEmail1" class="form-label form-label-custom mb-0">Имя</label>
                                <span class="material-symbols-outlined edit-icon" data-target="exampleInputEmail1">edit</span>
                            </div>
                            <input type="text" value="<?=htmlspecialchars($user['name'] ?? '')?>" class="form-control form-control-custom" id="exampleInputEmail1" aria-describedby="emailHelp" name="name" disabled>
                        </div>
                        <div class="mb-3">
                            <div class="text-start d-flex justify-content-between align-items-center">
                                <label for="exampleInputEmail2" class="form-label form-label-custom mb-0">Фамилия</label>
                                <span class="material-symbols-outlined edit-icon" data-target="exampleInputEmail2">edit</span>
                            </div>
                            <input type="text" value="<?=htmlspecialchars($user['surname'] ?? '')?>" class="form-control form-control-custom" id="exampleInputEmail2" aria-describedby="emailHelp" name="surname" disabled>
                        </div>
                        <div class="mb-3">
                            <div class="text-start d-flex justify-content-between align-items-center">
                                <label for="exampleInputEmail3" class="form-label form-label-custom mb-0">Номер телефона</label>
                                <span class="material-symbols-outlined edit-icon" data-target="exampleInputEmail3">edit</span>
                            </div>
                            <input type="text" value="<?=htmlspecialchars($user['phone'] ?? '')?>" class="form-control form-control-custom" id="exampleInputEmail3" aria-describedby="emailHelp" name="phone" disabled>
                        </div>
                        <div class="mb-3">
                            <div class="text-start d-flex justify-content-between align-items-center">
                                <label for="exampleInputEmail3" class="form-label form-label-custom mb-0">О себе</label>
                                <span class="material-symbols-outlined edit-icon" data-target="exampleInputEmail4">edit</span>
                            </div>
                            <textarea name="about" id="exampleInputEmail4" class="form-control form-control-custom custom-scrollbar" aria-label="With textarea" disabled><?=htmlspecialchars($user['about'] ?? '')?></textarea>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary-custom d-flex align-items-center justify-content-center gap-2" id="save-profile-btn" disabled>
                                <span class="material-symbols-outlined fs-6">save</span> Сохранить</button>
                        </div>
                    </form>
                </div>
            </aside>
            <!-- Main Content: Articles -->
            <section class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h5 fw-bold mb-0">Authored Articles</h2>
                    <div class="d-flex gap-2">
                        <button class="btn btn-light btn-sm text-muted">
                            <span class="material-symbols-outlined">filter_list</span>
                        </button>
                        <button class="btn btn-light btn-sm text-muted">
                            <span class="material-symbols-outlined">grid_view</span>
                        </button>
                    </div>
                </div>
                <div class="article-list">
                    <!-- Article Item 1 -->
                    <div class="article-card">
                        <div class="article-thumb">
                            <img alt="Article"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuA_2SolRY0_fNh-aBqYbx4TlS1d_DPloo4JaVHQYBNDXdUkNC1MkOqvG-lD3MAHh0tR2tKhWysJxSAuO7L6bPsLIzOucbGWFCxSuMsLdIbZLXv6B3Wgt-QVwtZz7AVmalt3pI0rtbuzS3TgagXLt9x6ZjgUtSmex0lRHqIOOeHeWUHzLGpA5hBXfKe1ZiaL8Am6iSC6wAkCo_IMN7qf_uICuWWsIiF2f_8XTHttdbMEBK4EMplBj9dZKcTmRDi_NAxlMEcONcO0j4HG" />
                        </div>
                        <div class="flex-grow-1">
                            <div class="mb-1 d-flex align-items-center gap-2">
                                <span class="category-badge">Architecture</span>
                                <span class="text-muted small">Oct 12, 2024</span>
                            </div>
                            <h3 class="h6 fw-bold mb-1">The Intersection of Sustainable Wood and Glass</h3>
                            <p class="text-muted small mb-0 text-truncate">Exploring the new movement in Nordic
                                architectural design...</p>
                        </div>
                        <button class="btn btn-link text-muted p-1">
                            <span class="material-symbols-outlined">more_vert</span>
                        </button>
                    </div>
                    <!-- Article Item 2 -->
                    <div class="article-card">
                        <div class="article-thumb">
                            <img alt="Article"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAsEsYO__mJk72PNDms0tgF9FOs_yXZ6F5vsc08bXjlIF8Ug8N5FwfCe2vZAoOaP2OqJaisO0mjqk02o3cTi8xUF9c-jq6kgIUJW8mD9MGYkv5coZ_7nxlPdi03y9DHyVEs4nJhjYj_IOnnWkw-a1QipHtoREV_s9nWoc_hb24PgRbakrHLTfNpvqM8Pjx_jKY-3ehA1IJUV17f6Az9a3u0kH9p4oDpnrPMOKB0rSBhd4YcUddGjcISRxzvKGJVk8SSs2rJlSKTzqNx" />
                        </div>
                        <div class="flex-grow-1">
                            <div class="mb-1 d-flex align-items-center gap-2">
                                <span class="category-badge">Interior</span>
                                <span class="text-muted small">Sep 28, 2024</span>
                            </div>
                            <h3 class="h6 fw-bold mb-1">Minimalism as a Productivity Tool</h3>
                            <p class="text-muted small mb-0 text-truncate">How intentional space curation affects daily
                                output...</p>
                        </div>
                        <button class="btn btn-link text-muted p-1">
                            <span class="material-symbols-outlined">more_vert</span>
                        </button>
                    </div>
                    <!-- Article Item 3 -->
                    <div class="article-card">
                        <div class="article-thumb">
                            <img alt="Article"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDO31JJ79LMTHs8Sp_zQRgRTVUi3eXPcc5tNVvCSnsHlhoJDB9P0_k_nGxEoMh_zgrakb7Y2lbQ-aAi9LTmCzyqpPGZp0ic1rUdP9NAEWO4ixVl93IgCrhPMqNzJzKcQledYlqDClcOV2-CHCAwBoVwlKoLZ4IJnkp-W7u933koCnYfjySGuFGdNA1x1TM7GiZo2F6wmaI-xZLLOlM5QAqEIyZF9dEVUCFxgu6SPf82XQsz94exBiW50DC8HUIDAZO8YG9sNj4Ol6p5" />
                        </div>
                        <div class="flex-grow-1">
                            <div class="mb-1 d-flex align-items-center gap-2">
                                <span class="category-badge">Urbanism</span>
                                <span class="text-muted small">Sep 15, 2024</span>
                            </div>
                            <h3 class="h6 fw-bold mb-1">The Rebirth of Brutalism in Berlin</h3>
                            <p class="text-muted small mb-0 text-truncate">Tracing the resurgence of concrete aesthetics
                                in the city center...</p>
                        </div>
                        <button class="btn btn-link text-muted p-1">
                            <span class="material-symbols-outlined">more_vert</span>
                        </button>
                    </div>
                    <!-- Article Item 4 -->
                    <div class="article-card">
                        <div class="article-thumb">
                            <img alt="Article"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAtymuUQ5Mlx82gE3gHTxtvH1eRQ--fGtsg3uRBrVpZFYepxwG7xuHrGUkRioUBH02uGKbeVZjX9Z7zh_Ja-j39HOgp4_WjRDLUv7n4kHLmyFc9oQELWOiCDsoquysmhrJl_6kdHH5ox2Y7DeIVFhEeRPzO12i8V9ZtYmXmlEu-J1GPkqiSgj5fjtBoW_yDAIKJevbNcJ66MnROpAUTqin6IdvYySuVo9y81FzvsMIS84lvckAelUZY-UKMe2ox_MQTcMzLkCA26G3_" />
                        </div>
                        <div class="flex-grow-1">
                            <div class="mb-1 d-flex align-items-center gap-2">
                                <span class="category-badge">Gardens</span>
                                <span class="text-muted small">Aug 22, 2024</span>
                            </div>
                            <h3 class="h6 fw-bold mb-1">Vertical Forests: A New Era</h3>
                            <p class="text-muted small mb-0 text-truncate">Living skyscrapers and the future of green
                                cities...</p>
                        </div>
                        <button class="btn btn-link text-muted p-1">
                            <span class="material-symbols-outlined">more_vert</span>
                        </button>
                    </div>
                </div>
                <div class="mt-4 text-center">
                    <button
                        class="btn btn-link text-decoration-none fw-bold text-uppercase d-inline-flex align-items-center gap-2"
                        style="color: var(--primary-color); font-size: 11px; letter-spacing: 0.1em;">
                        Show more articles <span class="material-symbols-outlined"
                            style="font-size: 16px;">keyboard_arrow_down</span>
                    </button>
                </div>
            </section>
        </div>
    </main>

<?php include_once 'templates/footer.php'; ?>
