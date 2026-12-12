(() => {
    const dialog = document.querySelector('.range-view');
    if (!dialog?.showModal) return;
    const action = dialog.querySelector('a');
    const title = dialog.querySelector('h2');
    document.querySelectorAll('.range-link').forEach(link => {
        link.setAttribute('aria-haspopup', 'dialog');
        link.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey) return;
            event.preventDefault();
            dialog.querySelector('img').src = link.dataset.detail;
            title.textContent = link.firstElementChild.textContent;
            action.href = link.href;
            action.textContent = link.hash === '#enquiries' ? 'Ask about this product' : 'View in shop';
            dialog.showModal();
        });
    });
    let previousDraft = '';
    action.addEventListener('click', event => {
        dialog.close();
        if (action.hash !== '#enquiries') return;
        event.preventDefault();
        const field = document.getElementById('ml-contact-message');
        if (!field.value || field.value === previousDraft) {
            previousDraft = 'I’d like to know more about ' + title.textContent + '. ';
            field.value = previousDraft;
        }
        field.focus();
        field.scrollIntoView({block:'center'});
    });
    dialog.addEventListener('click', event => {
        if (event.target === dialog) dialog.close();
    });
})();
