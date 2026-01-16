import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('journalApiModal');
    const openBtn = document.getElementById('addJournalApi');
    const closeBtn = document.getElementById('closeJournalApi');
    const form = document.getElementById('apiForm');

    openBtn.addEventListener('click', () => {
        document.getElementById('modalTitle').innerText = 'Add API';
        form.action = '/article-sync';
        document.getElementById('formMethod').value = 'POST';
        form.reset();

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    });

    closeBtn.addEventListener('click', () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    document.querySelectorAll('.editJournalApi').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('modalTitle').innerText = 'Edit API';

            form.action = `/article-sync/${btn.dataset.id}`;
            document.getElementById('formMethod').value = 'PUT';

            document.getElementById('apiName').value = btn.dataset.apiName;
            document.getElementById('apiEndpoint').value = btn.dataset.apiEndpoint;
            document.getElementById('queryParameter').value = btn.dataset.queryParameter;
            document.getElementById('description').value = btn.dataset.description;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });
});
