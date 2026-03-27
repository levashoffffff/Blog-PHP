<?php include_once 'templates/header.php'; ?>
<?php include_once 'templates/menu.php'; ?>   
    
    <main class="container-xl" style="padding-bottom: 0px;">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <div class="form-container">
            <h2 class="h3 fw-bold mb-4">Создание новой статьи</h2>
            <form action="/" method="post" enctype="multipart/form-data">
                <input type="hidden" name="act" value="add">
                <div class="mb-4">
                    <label for="articleTitle" class="form-label form-label-custom">Наименование статьи</label>
                    <input type="text" class="form-control form-control-custom p-3" id="articleTitle" name="title"
                        placeholder="Введите заголовок вашей статьи..." required>
                </div>

                <div class="mb-4">
                    <label for="articleCategory" class="form-label form-label-custom">Категория</label>
                    <select class="form-select form-control-custom p-3" id="articleCategory" name="category">
                        <option selected>Выберите категорию...</option>
                        <option value="Россия">Россия</option>
                        <option value="Китай">Китай</option>
                        <option value="США">США</option>
                        <option value="Европа">Европа</option>
                        <option value="Африка">Африка</option>
                        <option value="Ближний Восток">Ближний Восток</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="articleDescription" class="form-label form-label-custom">Описание</label>
                    <textarea class="form-control form-control-custom p-3" id="articleDescription" name="content"
                        rows="10" placeholder="Напишите здесь основное содержание вашей статьи..."></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label form-label-custom">Изображение для статьи</label>
                    <div class="file-upload-wrapper">
                        <input type="file" id="articleImage" name="file" accept="image/*">
                        <span class="material-symbols-outlined fs-1">upload</span>
                        <p class="mb-0 mt-2">Нажмите или перетащите файл сюда для загрузки</p>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-5">
                    <button type="submit"
                        class="btn btn-primary-custom d-flex align-items-center justify-content-center gap-2 p-3">
                        <span class="material-symbols-outlined">add</span> Опубликовать статью
                    </button>
                </div>
            </form>
        </div>
    </main>

<?php include_once 'templates/footer.php'; ?>