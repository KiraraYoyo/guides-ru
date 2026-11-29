const dialog = document.querySelector('#moderation-dialog');
const actionForm = dialog.querySelector('form');

for (const trigger of document.querySelectorAll('[data-moderation]')) {
    trigger.addEventListener('click', () => {
        actionForm.action = trigger.dataset.moderation;
        actionForm.elements.id.value = trigger.dataset.id;
        actionForm.elements.from.value = trigger.dataset.from;
        actionForm.elements.article_id.value = trigger.dataset.article;
        actionForm.elements.q.value = trigger.dataset.q;
        actionForm.elements.reason.value = '';
        dialog.querySelector('h2').textContent = trigger.textContent.trim() + '?';
        dialog.querySelector('p').textContent = trigger.dataset.target;
        dialog.showModal();
    });
}

document.querySelector('#cancel-moderation').addEventListener('click', () => dialog.close());
