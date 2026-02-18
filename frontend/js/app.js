// frontend/js/app.js
const API_BASE = 'http://localhost/dcchlp/backend/api';

/**
 * Helper untuk fetch API dengan error handling
 */
async function fetchAPI(endpoint, method = 'GET', body = null) {
    const options = {
        method,
        headers: {}
    };

    if (body) {
        if (body instanceof FormData) {
            // Let the browser set the Content-Type with boundary for FormData
            options.body = body;
        } else {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(body);
        }
    }

    try {
        const url = `${API_BASE}/${endpoint}`;
        console.log(`Fetching: ${url}`);

        const response = await fetch(url, options);

        if (!response.ok) {
            console.error(`HTTP Error! status: ${response.status}`);
            throw new Error(`HTTP Error! status: ${response.status}`);
        }

        const data = await response.json();
        console.log(`Response from ${endpoint}:`, data);
        return data;
    } catch (error) {
        console.error("API Error:", error);
        return { success: false, error: error.message || "Unknown API Error" };
    }
}

/**
 * Format angka ke format mata uang (IDR) jika perlu
 */
function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}
