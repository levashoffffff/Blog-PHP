<?php include_once 'templates/header.php'; ?>
<?php include_once 'templates/menu.php'; ?>  

<main class="container-xl" style="padding-bottom: 0px;">
        <!-- Page Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center pt-4 pb-2 mb-4 border-bottom">
            <h2 class="fw-bold mb-3 mb-md-0 text-center text-md-start">Все статьи</h2>
            <a href="/?act=add" class="btn btn-sm btn-primary-custom d-none d-md-flex align-items-center gap-2">
                <span class="material-symbols-outlined" style="font-size: 16px;">add_circle</span>
                Добавить статью
            </a>
        </div>

        <!-- Filter Bar -->
        <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2 mb-5">
            <button class="filter-pill active" style="background-color: var(--primary-color); color: white;">Все</button>
            <button class="filter-pill">Россия</button>
            <button class="filter-pill">Китай</button>
            <button class="filter-pill">США</button>
            <button class="filter-pill">Европа</button>
            <button class="filter-pill">Африка</button>
            <button class="filter-pill">Ближний Восток</button>
        </div>

        <!-- Articles Grid -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <!-- Article Card 1 -->
            <?php foreach($results as $article): ?>
                <div class="col">
                    <div class="card article-card h-100">
                        <div class="card-img-wrapper">
                            <!--<img src="https://images.unsplash.com/photo-1554995207-c18c203602cb?q=80&w=2070" class="card-img-top" alt="Abstract building">-->
                            <img src="/uploads/articles/<?= htmlspecialchars($article['image']) ?>" class="card-img-top" alt="Abstract building">
                        </div>
                        <div class="article-body">
                            <div class="article-meta">
                                <span><?= htmlspecialchars($article['category']) ?></span>
                                <span class="date"><?= htmlspecialchars($article['created_at']) ?></span>
                            </div>
                            <h5 class="article-title"><?= htmlspecialchars($article['title']) ?></h5>
                            <p class="article-excerpt"><?= htmlspecialchars($article['excerpt']) ?></p>
                        </div>
                        <div class="author-info">
                            <div class="d-flex align-items-center">
                                <img src="uploads/avatars/default_avatar.png" class="author-avatar" alt="Author">
                                <span class="author-name"><?= htmlspecialchars($user['name'] . ' ' . $user['surname']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($article)): ?>
                <p>Нет данных для отображения.</p>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <nav aria-label="Page navigation" class="d-flex justify-content-center mt-5">
            <ul class="pagination d-flex align-items-center gap-2">
                <li class="page-item disabled"><a class="page-link-custom" href="#"><span class="material-symbols-outlined">chevron_left</span></a></li>
                <li class="page-item"><a class="page-link-custom active" href="#">1</a></li>
                <li class="page-item"><a class="page-link-custom" href="#">2</a></li>
                <li class="page-item"><a class="page-link-custom" href="#">3</a></li>
                <li class="page-item"><a class="page-link-custom" href="#"><span class="material-symbols-outlined">chevron_right</span></a></li>
            </ul>
        </nav>

    </main>
<?php include_once 'templates/footer.php'; ?>