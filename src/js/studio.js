import { apiFetch, clearSession, getToken, saveSession } from './api.js';

const authPanel = document.getElementById('auth-panel');
const roleNotice = document.getElementById('role-notice');
const studioPanel = document.getElementById('studio-panel');
const statusMessage = document.getElementById('status-message');
const logoutButton = document.getElementById('logout-button');
const mediaForm = document.getElementById('media-form');
const mediaList = document.getElementById('media-list');
const cancelEdit = document.getElementById('cancel-edit');
const mediaFormTitle = document.getElementById('media-form-title');

function showMessage(message, isError = false) {
    statusMessage.textContent = message;
    statusMessage.classList.remove('hidden', 'border-emerald-500/30', 'bg-emerald-500/10', 'text-emerald-200', 'border-red-500/30', 'bg-red-500/10', 'text-red-200');
    statusMessage.classList.add(
        ...(isError
            ? ['border-red-500/30', 'bg-red-500/10', 'text-red-200']
            : ['border-emerald-500/30', 'bg-emerald-500/10', 'text-emerald-200'])
    );
}

function clearMessage() {
    statusMessage.textContent = '';
    statusMessage.classList.add('hidden');
}

function showPanel(panel) {
    authPanel.classList.toggle('hidden', panel !== 'auth');
    roleNotice.classList.toggle('hidden', panel !== 'role');
    studioPanel.classList.toggle('hidden', panel !== 'studio');
    logoutButton.classList.toggle('hidden', panel === 'auth');
}

async function loadMedia() {
    const result = await apiFetch('/studio/media');
    mediaList.replaceChildren();

    if (result.data.length === 0) {
        const emptyState = document.createElement('p');
        emptyState.className = 'text-sm text-slate-400';
        emptyState.textContent = 'Belum ada konten. Tambahkan media pertamamu melalui formulir di atas.';
        mediaList.append(emptyState);
        return;
    }

    result.data.forEach((media) => {
        const card = document.createElement('article');
        card.className = 'overflow-hidden rounded-xl border border-slate-800 bg-brand-card';

        if (media.cover_image) {
            const image = document.createElement('img');
            image.src = media.cover_image;
            image.alt = `Sampul ${media.title}`;
            image.className = 'h-48 w-full object-cover';
            card.append(image);
        }

        const details = document.createElement('div');
        details.className = 'p-4';
        const title = document.createElement('h3');
        title.className = 'font-bold text-white';
        title.textContent = media.title;
        const meta = document.createElement('p');
        meta.className = 'mt-1 text-xs text-slate-400';
        meta.textContent = `${media.type} · ${media.release_year} · ${media.aura}`;
        const actions = document.createElement('div');
        actions.className = 'mt-4 flex gap-2';

        const editButton = document.createElement('button');
        editButton.type = 'button';
        editButton.className = 'rounded-lg border border-slate-600 px-3 py-2 text-sm text-slate-200 hover:bg-slate-700';
        editButton.textContent = 'Edit';
        editButton.addEventListener('click', () => editMedia(media));

        const deleteButton = document.createElement('button');
        deleteButton.type = 'button';
        deleteButton.className = 'rounded-lg border border-red-500/40 px-3 py-2 text-sm text-red-200 hover:bg-red-500/10';
        deleteButton.textContent = 'Hapus';
        deleteButton.addEventListener('click', () => deleteMedia(media.id));

        actions.append(editButton, deleteButton);
        details.append(title, meta, actions);
        card.append(details);
        mediaList.append(card);
    });
}

function editMedia(media) {
    mediaForm.elements.id.value = media.id;
    mediaForm.elements.title.value = media.title;
    mediaForm.elements.release_year.value = media.release_year;
    mediaForm.elements.genre.value = media.genre;
    mediaForm.elements.episodes.value = media.episodes || '';
    mediaForm.elements.aura.value = media.aura;
    mediaForm.elements.type.value = media.type;
    mediaForm.elements.synopsis.value = media.synopsis || '';
    mediaForm.elements.cover.value = '';
    mediaFormTitle.textContent = `Edit: ${media.title}`;
    cancelEdit.classList.remove('hidden');
    mediaForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function resetMediaForm() {
    mediaForm.reset();
    mediaForm.elements.id.value = '';
    mediaFormTitle.textContent = 'Tambah media';
    cancelEdit.classList.add('hidden');
}

async function deleteMedia(id) {
    if (!window.confirm('Hapus media ini? Tindakan ini tidak dapat dibatalkan.')) {
        return;
    }

    try {
        await apiFetch(`/media/${id}`, { method: 'DELETE' });
        showMessage('Media berhasil dihapus.');
        await loadMedia();
    } catch (error) {
        showMessage(error.message, true);
    }
}

async function enterStudio(user) {
    logoutButton.classList.remove('hidden');
    if (!['creator', 'admin'].includes(user.role)) {
        showPanel('role');
        return;
    }

    showPanel('studio');
    clearMessage();
    try {
        await loadMedia();
    } catch (error) {
        showMessage(error.message, true);
    }
}

document.getElementById('login-form').addEventListener('submit', async (event) => {
    event.preventDefault();
    const form = event.currentTarget;
    const button = form.querySelector('button[type="submit"], button:not([type])');
    button.disabled = true;
    clearMessage();

    try {
        const session = await apiFetch('/auth/login', {
            method: 'POST',
            body: Object.fromEntries(new FormData(form)),
        });
        saveSession(session);
        await enterStudio(session.user);
    } catch (error) {
        showMessage(error.message, true);
    } finally {
        button.disabled = false;
    }
});

document.getElementById('register-form').addEventListener('submit', async (event) => {
    event.preventDefault();
    const form = event.currentTarget;
    const button = form.querySelector('button');
    button.disabled = true;
    clearMessage();

    try {
        const session = await apiFetch('/auth/register', {
            method: 'POST',
            body: Object.fromEntries(new FormData(form)),
        });
        saveSession(session);
        form.reset();
        showMessage('Akun dibuat. Minta admin mengaktifkan role creator untuk mengelola media.');
        await enterStudio(session.user);
    } catch (error) {
        showMessage(error.message, true);
    } finally {
        button.disabled = false;
    }
});

mediaForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = mediaForm.querySelector('button[type="submit"], button:not([type])');
    button.disabled = true;
    clearMessage();

    const data = new FormData(mediaForm);
    const id = data.get('id');
    data.delete('id');

    try {
        const options = { method: 'POST', body: data };
        if (id) {
            data.set('_method', 'PUT');
            await apiFetch(`/media/${id}`, options);
        } else {
            await apiFetch('/media', options);
        }
        resetMediaForm();
        showMessage(id ? 'Perubahan media berhasil disimpan.' : 'Media berhasil ditambahkan.');
        await loadMedia();
    } catch (error) {
        showMessage(error.message, true);
    } finally {
        button.disabled = false;
    }
});

cancelEdit.addEventListener('click', resetMediaForm);
document.getElementById('refresh-media').addEventListener('click', async () => {
    try {
        await loadMedia();
        clearMessage();
    } catch (error) {
        showMessage(error.message, true);
    }
});

logoutButton.addEventListener('click', () => {
    clearSession();
    showPanel('auth');
    mediaList.replaceChildren();
    clearMessage();
});

if (getToken()) {
    apiFetch('/auth/me')
        .then((response) => enterStudio(response.data))
        .catch((error) => {
            clearSession();
            showPanel('auth');
            showMessage(error.message, true);
        });
} else {
    showPanel('auth');
}
