import axios from 'axios';

export default axios.create({
    headers: { Accept: 'application/json', 'X-CSRF-TOKEN': window.MiniRed.csrfToken },
});

export const errorDe = (e) => Object.values(e.response?.data?.errors ?? {})[0]?.[0]
    ?? e.response?.data?.message ?? 'Algo falló. Inténtalo de nuevo.';
