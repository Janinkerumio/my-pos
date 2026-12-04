export async function apiFetch(route, body) {
    const response = await fetch(route.url, {
        method: route.method.toUpperCase(),
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
        },
        body: body ? JSON.stringify(body) : undefined,
    });
    const data = await response.json();

    if (!response.ok) {
        const error = new Error(data.message || Object.values(data.errors ?? {}).flat()[0] || 'The request could not be completed.');
        error.status = response.status;
        throw error;
    }

    return data;
}
