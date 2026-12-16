document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('auth-modal');
    const closeBtn = document.getElementById('close-modal');
    const openBtns = document.querySelectorAll('[data-open-modal]');
    const tabBtns = document.querySelectorAll('[data-tab-btn]');
    const tabContents = document.querySelectorAll('[data-tab-content]');

    function switchTab(tabName) {
        tabContents.forEach(form => {
            form.hidden = form.dataset.tabContent !== tabName;
        });
    }

    // Открытие модалки по кнопкам в шапке
    openBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            switchTab(btn.dataset.openModal);
            modal.showModal();
        });
    });

    // Переключение вкладок внутри модалки
    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            switchTab(btn.dataset.tabBtn);
        });
    });

    // Закрытие по крестику и клику вне окна
    closeBtn.addEventListener('click', () => modal.close());
    modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.close();
    });

    // Автооткрытие окна, если после отправки формы вернулись ошибки
    if (modal.dataset.activeTab) {
        switchTab(modal.dataset.activeTab);
        modal.showModal();
    };

    // Анимация удаления заметки
    document.querySelectorAll('.delete-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const card = link.closest('.note-card');
            card.classList.add('removing');
            setTimeout(() => {
                window.location.href = link.href;
            }, 250);
        });
    });
});
