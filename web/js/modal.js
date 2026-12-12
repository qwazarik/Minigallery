document.addEventListener('DOMContentLoaded', function() {
  // --- Открытие/Закрытие модалки удаления ---
  const openDeleteBtn = document.getElementById('open-delete-modal');
  const deleteModal = document.getElementById('deleteModal');

  if (openDeleteBtn) {
    openDeleteBtn.addEventListener('click', function() {
      if (deleteModal) deleteModal.classList.add('active');
    });
  }

  // Закрытие по клику на оверлей
  document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
    overlay.addEventListener('click', function(e) {
      if (e.target === overlay) closeModal(overlay.id);
    });
  });

  // Закрытие по Esc
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal-overlay.active').forEach(function(m) {
        closeModal(m.id);
      });
    }
  });

  // --- Drag & Drop для загрузки ---
  const dropZone = document.getElementById('drop-zone');
  const fileInput = document.getElementById('image-file-input');
  const selectedFile = document.getElementById('selected-file');
  const preview = document.getElementById('selected-file-preview');
  const nameEl = document.getElementById('selected-file-name');
  const sizeEl = document.getElementById('selected-file-size');

  if (dropZone && fileInput) {
    // Клик по зоне -> открываем файловый диалог
    dropZone.addEventListener('click', function(e) {
      if (e.target.tagName !== 'INPUT') {
        fileInput.click();
      }
    });

    // Drag events
    ['dragenter', 'dragover'].forEach(eventName => {
      dropZone.addEventListener(eventName, function(e) {
        e.preventDefault();
        dropZone.classList.add('dragover');
      });
    });
    ['dragleave', 'drop'].forEach(eventName => {
      dropZone.addEventListener(eventName, function(e) {
        e.preventDefault();
        dropZone.classList.remove('dragover');
      });
    });

    dropZone.addEventListener('drop', function(e) {
      const files = e.dataTransfer.files;
      if (files.length > 0) {
        fileInput.files = files;
        updatePreview(files[0]);
      }
    });

    fileInput.addEventListener('change', function() {
      if (fileInput.files.length > 0) {
        updatePreview(fileInput.files[0]);
      }
    });

    function updatePreview(file) {
      if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.style.backgroundImage = 'url(' + e.target.result + ')';
          selectedFile.style.display = 'flex';
          dropZone.style.display = 'none';
          nameEl.textContent = file.name;
          sizeEl.textContent = (file.size / (1024 * 1024)).toFixed(2) + ' МБ · Готово к загрузке';
        };
        reader.readAsDataURL(file);
      }
    }
  }
});

function closeModal(id) {
  const modal = document.getElementById(id);
  if (modal) modal.classList.remove('active');
}

document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.custom-select').forEach(function(select) {
    select.addEventListener('click', function(e) {
      // Если кликнули по ссылке — не открываем повторно
      if (e.target.closest('.custom-select__option')) return;
      e.stopPropagation();
      select.classList.toggle('is-open');
    });
  });

  // Закрытие при клике вне
  document.addEventListener('click', function() {
    document.querySelectorAll('.custom-select.is-open').forEach(function(s) {
      s.classList.remove('is-open');
    });
  });
});

// --- Выпадающее меню на карточках ---
window.toggleMenu = function(event) {
  event.stopPropagation(); // Чтобы клик не закрывал само меню сразу
  const btn = event.currentTarget;
  const dropdown = btn.nextElementSibling;

  // Закрываем все другие открытые меню
  document.querySelectorAll('.card-dropdown.is-open').forEach(menu => {
    if (menu !== dropdown) {
      menu.classList.remove('is-open');
    }
  });

  // Переключаем текущее
  dropdown.classList.toggle('is-open');
};

// Закрытие меню при клике вне его
document.addEventListener('click', function() {
  document.querySelectorAll('.card-dropdown.is-open').forEach(menu => {
    menu.classList.remove('is-open');
  });
});


// --- Модалка создания категории ---
window.openCategoryModal = function() {
  document.getElementById('categoryModal').classList.add('active');
  document.getElementById('new-category-name').value = '';
  document.getElementById('category-error').style.display = 'none';
  setTimeout(() => document.getElementById('new-category-name').focus(), 100);
};

document.addEventListener('DOMContentLoaded', function() {
  const submitBtn = document.getElementById('submit-category-btn');
  if (submitBtn) {
    submitBtn.addEventListener('click', function() {
      const nameInput = document.getElementById('new-category-name');
      const name = nameInput.value.trim();
      const errorDiv = document.getElementById('category-error');

      if (!name) {
        errorDiv.textContent = 'Введите название категории.';
        errorDiv.style.display = 'block';
        return;
      }

      // Блокируем кнопку, чтобы не было двойных кликов
      submitBtn.disabled = true;
      submitBtn.textContent = 'Создание...';

      // Берем CSRF-токен из мета-тега
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

      // Собираем данные
      const formData = new URLSearchParams();
      formData.append('name', name);
      formData.append('_csrf', csrfToken); // ВАЖНО: Yii ждет _csrf именно так

      fetch('/category/create', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData.toString()
      })
        .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          return response.json();
        })
        .then(data => {
          if (data.success) {
            window.location.reload(); // Перезагружаем страницу при успехе
          } else {
            errorDiv.textContent = data.message || 'Ошибка.';
            errorDiv.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.textContent = 'Создать категорию';
          }
        })
        .catch(err => {
          errorDiv.textContent = 'Ошибка при отправке запроса.';
          errorDiv.style.display = 'block';
          submitBtn.disabled = false;
          submitBtn.textContent = 'Создать категорию';
          console.error(err);
        });
    });
  }
});
