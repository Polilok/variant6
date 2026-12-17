const form = document.getElementById('f');
const statusEl = document.getElementById('status');
const listEl = document.getElementById('list');

async function call(options) {
    const response = await fetch('api-books.php', options);
    const data = await response.json();

    if (!response.ok || !data.ok) {
        throw new Error(data.error || 'Ошибка');
    }

    return data;
}

async function send(body) {
    try {
        statusEl.textContent = 'Загрузка…';

        await call({
            method: 'POST',
            headers: { 'X-CSRF': form.dataset.csrf },
            body,
        });

        await load();
        statusEl.textContent = 'Готово';
        return true;
    } catch (error) {
        statusEl.textContent = error.message;
        return false;
    }
}

async function load() {
    statusEl.textContent = 'Загрузка…';

    const { books } = await call();
    listEl.replaceChildren();

    for (const book of books) {
        const li = document.createElement('li');
        li.textContent = `${book.title} — ${book.genre} `;

        const deleteBtn = document.createElement('button');
        deleteBtn.textContent = 'Удалить';
        deleteBtn.onclick = () => {
            if (confirm('Удалить?')) {
                send(new URLSearchParams({ action: 'delete', id: book.id }));
            }
        };

        li.append(deleteBtn);
        listEl.append(li);
    }

    statusEl.textContent = books.length ? '' : 'Список пуст';
}

form.onsubmit = async (event) => {
    event.preventDefault();

    if (await send(new FormData(form))) {
        form.reset();
    }
};

load().catch((error) => {
    statusEl.textContent = error.message;
});
