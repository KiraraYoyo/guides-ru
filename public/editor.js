const form = document.querySelector('#editor-form');
const field = form.elements.body;
const preview = document.querySelector('#preview');
const status = document.querySelector('#editor-message');
const upload = document.querySelector('#editor-file');
const save = form.querySelector('button[type="submit"]');

const editor = new EasyMDE({
    element: field,
    autoDownloadFontAwesome: false,
    spellChecker: false,
    status: false,
    forceSync: true,
    toolbar: [
        { name: 'bold', action: EasyMDE.toggleBold, className: 'tool-bold', title: 'Жирный' },
        { name: 'italic', action: EasyMDE.toggleItalic, className: 'tool-italic', title: 'Курсив' },
        { name: 'heading', action: EasyMDE.toggleHeadingSmaller, className: 'tool-heading', title: 'Заголовок' },
        { name: 'list', action: EasyMDE.toggleUnorderedList, className: 'tool-list', title: 'Список' },
        { name: 'table', action: EasyMDE.drawTable, className: 'tool-table', title: 'Таблица' },
        { name: 'link', action: EasyMDE.drawLink, className: 'tool-link', title: 'Ссылка' },
        { name: 'code', action: EasyMDE.toggleCodeBlock, className: 'tool-code', title: 'Код' },
    ],
});

document.querySelector('#preview-button').addEventListener('click', async () => {
    try {
        const data = editorData();
        data.set('body', editor.value());
        const result = await send('preview', data);
        preview.innerHTML = result.html;
        preview.hidden = false;
        status.textContent = '';
    } catch (error) {
        status.textContent = error.message;
    }
});

upload.addEventListener('change', async () => {
    const file = upload.files[0];
    if (!file) return;

    upload.disabled = true;
    save.disabled = true;
    status.textContent = 'Загрузка…';
    try {
        const data = editorData();
        data.set('file', file);
        const result = await send('upload', data);
        editor.codemirror.replaceSelection('\n\n' + result.markdown + '\n\n');
        status.textContent = 'Файл добавлен.';
    } catch (error) {
        status.textContent = error.message;
    } finally {
        upload.value = '';
        upload.disabled = false;
        save.disabled = false;
    }
});

const search = document.querySelector('#game-search');
if (search) {
    let timer;
    search.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(findGames, 250);
    });
    search.addEventListener('keydown', event => {
        if (event.key === 'Enter') event.preventDefault();
    });
}

async function findGames() {
    const text = search.value;
    const select = form.elements.game_id;
    try {
        const response = await fetch('/?page=game-options&q=' + encodeURIComponent(text));
        const games = await response.json();
        if (text !== search.value) return;

        const selected = select.selectedOptions[0];
        const options = games.map(game => new Option(game.name, game.id));
        if (selected?.value && !options.some(option => option.value === selected.value)) options.unshift(selected);
        select.replaceChildren(new Option('Выберите игру', ''), ...options);
        select.value = selected?.value || '';
    } catch {
        status.textContent = 'Не удалось найти игры.';
    }
}

function editorData() {
    const data = new FormData();
    for (const key of ['_token', 'id', 'batch']) {
        data.set(key, form.elements[key].value);
    }
    return data;
}

async function send(page, data) {
    const response = await fetch('/?page=' + page, { method: 'POST', body: data });
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'Не удалось выполнить действие.');
    return result;
}
