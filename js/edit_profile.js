document.addEventListener('DOMContentLoaded', function () {
    const editIcons = document.querySelectorAll('.edit-icon');
    const saveButton = document.getElementById('save-profile-btn');
    const avatarUploadInput = document.getElementById('avatar-upload');
    const profileForm = document.getElementById('profile-form');
    const profileAvatarImg = document.getElementById('profile-avatar'); // Get the image element

    // Отправка аватарки на сервер (AJAX)
    if (avatarUploadInput && profileForm && profileAvatarImg) {
        avatarUploadInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('act', 'profile');
            formData.append('action_type', 'upload_avatar'); // This is where 'upload_avatar' comes from!
            formData.append('avatar', file);

            fetch('/action/profile.php', { // Corrected endpoint
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest' // Add this header to identify AJAX requests
                },
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Обновить изображение на странице
                        profileAvatarImg.src = data.avatar_url + '?' + new Date().getTime(); // Add cache busting
                        // TODO: Показать уведомление об успехе пользователю
                        alert('Аватар успешно обновлен!');
                    } else {
                        // Показать уведомление об ошибке
                        alert('Ошибка при обновлении аватара: ' + (data.error || 'Неизвестная ошибка.'));
                        console.error('Ошибка при загрузке аватара:', data.error);
                    }
                })
                .catch(error => {
                    alert('Произошла ошибка сети при загрузке аватара.');
                    console.error('Ошибка сети:', error);
                });
        });
    }

    editIcons.forEach(icon => {
        icon.style.cursor = 'pointer'; // Make it clear it's clickable
        icon.addEventListener('click', function () {
            const targetId = this.dataset.target;
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                targetElement.removeAttribute('disabled');
                targetElement.focus();
                // Add blur event listener to disable the input when it loses focus
                targetElement.addEventListener('blur', function () {
                    this.setAttribute('disabled', 'true');
                });
                // Enable the save button when any field becomes editable
                if (saveButton) {
                    saveButton.removeAttribute('disabled');
                }
            }
        });
    });

    if (saveButton && profileForm) {
        saveButton.addEventListener('click', function() {
            // Enable all form fields right before submission
            const formInputs = profileForm.querySelectorAll('input, textarea');
            formInputs.forEach(input => {
                input.removeAttribute('disabled');
            });
            // The form will now submit normally with all fields enabled
        });
    }
});
