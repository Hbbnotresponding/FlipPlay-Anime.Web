const API_BASE_URL = document.documentElement.dataset.apiUrl || 'http://localhost:8000/api';

export function getToken() {
    return localStorage.getItem('flipplay_token');
}

export function saveSession(session) {
    localStorage.setItem('flipplay_token', session.token);
    localStorage.setItem('flipplay_user', JSON.stringify(session.user));
}

export function clearSession() {
    localStorage.removeItem('flipplay_token');
    localStorage.removeItem('flipplay_user');
}

export async function apiFetch(path, options = {}) {
    const headers = new Headers(options.headers || {});
    headers.set('Accept', 'application/json');

    const token = getToken();
    if (token) {
        headers.set('Authorization', `Bearer ${token}`);
    }

    let body = options.body;
    if (body && !(body instanceof FormData)) {
        headers.set('Content-Type', 'application/json');
        body = JSON.stringify(body);
    }

    const response = await fetch(`${API_BASE_URL}${path}`, {
        ...options,
        headers,
        body,
    });
    const payload = response.status === 204 ? null : await response.json();

    if (!response.ok) {
        if (response.status === 401) {
            clearSession();
        }

        const validationMessages = payload?.errors
            ? Object.values(payload.errors).flat().join(' ')
            : '';
        const error = new Error(validationMessages || payload?.message || `Request gagal (${response.status}).`);
        error.status = response.status;
        throw error;
    }

    return payload;
}
