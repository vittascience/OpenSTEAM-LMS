// Some fields are still stored HTML-encoded (legacy write-time htmlspecialchars): decode once, then escape or set as text
function decodeStoredText(value) {
    const textarea = document.createElement('textarea');
    textarea.innerHTML = String(value ?? '');
    return textarea.value;
}

function escapeStoredText(value) {
    return escapeHtml(decodeStoredText(value));
}
