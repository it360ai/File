const dataElement = document.getElementById('it360ai-data');
let config = { locale: 'ar', direction: 'rtl', appearance: 'system', phrases: {} };

if (dataElement) {
    try {
        config = { ...config, ...JSON.parse(dataElement.textContent || '{}') };
    } catch (_) {
        // Keep safe defaults when the JSON bridge is unavailable.
    }
}

window.IT360AI = {
    locale: config.locale,
    direction: config.direction,
    appearance: config.appearance,
    phrases: config.phrases || {},
    trans(key, replacements = {}) {
        let translation = this.phrases[key] || key;
        if (typeof translation !== 'string') return key;
        Object.entries(replacements).forEach(([parameter, value]) => {
            translation = translation.split(`:${parameter}`).join(String(value));
        });
        return translation;
    },
};

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

function base64UrlToBuffer(value) {
    const padding = '='.repeat((4 - (value.length % 4)) % 4);
    const base64 = (value + padding).replace(/-/g, '+').replace(/_/g, '/');
    const raw = atob(base64);
    return Uint8Array.from(raw, (char) => char.charCodeAt(0));
}

function bufferToBase64Url(value) {
    const bytes = new Uint8Array(value);
    let binary = '';
    bytes.forEach((byte) => { binary += String.fromCharCode(byte); });
    return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/g, '');
}

function normalizePublicKeyOptions(options) {
    const normalized = structuredClone(options);
    if (normalized.challenge) normalized.challenge = base64UrlToBuffer(normalized.challenge);
    if (normalized.user?.id) normalized.user.id = base64UrlToBuffer(normalized.user.id);
    for (const key of ['allowCredentials', 'excludeCredentials']) {
        if (Array.isArray(normalized[key])) {
            normalized[key] = normalized[key].map((item) => ({ ...item, id: base64UrlToBuffer(item.id) }));
        }
    }
    return normalized;
}

function credentialToJson(credential) {
    const response = credential.response;
    const json = {
        id: credential.id,
        rawId: bufferToBase64Url(credential.rawId),
        type: credential.type,
        authenticatorAttachment: credential.authenticatorAttachment,
        response: {},
        clientExtensionResults: credential.getClientExtensionResults(),
    };

    for (const field of ['clientDataJSON', 'attestationObject', 'authenticatorData', 'signature', 'userHandle']) {
        if (response[field]) json.response[field] = bufferToBase64Url(response[field]);
    }
    if (typeof response.getTransports === 'function') json.response.transports = response.getTransports();
    return json;
}

async function requestJson(url, options = {}) {
    const response = await fetch(url, {
        credentials: 'same-origin',
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, ...(options.headers || {}) },
        ...options,
    });
    const payload = await response.json().catch(() => ({}));
    if (!response.ok) throw new Error(payload.message || window.IT360AI.trans('common.error'));
    return payload;
}

document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('[data-menu-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');
    menuButton?.addEventListener('click', () => {
        const open = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', String(!open));
        menuButton.setAttribute('aria-label', window.IT360AI.trans(open ? 'navigation.open_menu' : 'navigation.close_menu'));
        if (mobileMenu) mobileMenu.hidden = open;
    });

    document.querySelectorAll('[data-appearance-control]').forEach((control) => {
        const trigger = control.querySelector('[data-appearance-trigger]');
        const menu = control.querySelector('[data-appearance-menu]');
        trigger?.addEventListener('click', (event) => {
            event.stopPropagation();
            const open = trigger.getAttribute('aria-expanded') === 'true';
            trigger.setAttribute('aria-expanded', String(!open));
            if (menu) menu.hidden = open;
        });
        document.addEventListener('click', (event) => {
            if (!control.contains(event.target)) {
                trigger?.setAttribute('aria-expanded', 'false');
                if (menu) menu.hidden = true;
            }
        });
    });

    const recoveryToggle = document.querySelector('[data-recovery-toggle]');
    recoveryToggle?.addEventListener('click', () => {
        const code = document.querySelector('[data-auth-code]');
        const recovery = document.querySelector('[data-recovery-code]');
        const switchingToRecovery = recovery?.hidden ?? true;
        if (code) code.hidden = switchingToRecovery;
        if (recovery) recovery.hidden = !switchingToRecovery;
        recoveryToggle.textContent = switchingToRecovery ? recoveryToggle.dataset.useCode : recoveryToggle.dataset.useRecovery;
    });

    document.querySelector('[data-passkey-login]')?.addEventListener('click', async (event) => {
        const button = event.currentTarget;
        button.disabled = true;
        try {
            const payload = await requestJson('/passkeys/login/options', { method: 'GET' });
            const credential = await navigator.credentials.get({ publicKey: normalizePublicKeyOptions(payload.options) });
            const result = await requestJson('/passkeys/login', { method: 'POST', body: JSON.stringify({ credential: credentialToJson(credential) }) });
            window.location.assign(result.redirect || '/');
        } catch (error) {
            window.alert(error.message || window.IT360AI.trans('common.error'));
        } finally {
            button.disabled = false;
        }
    });

    document.querySelector('[data-passkey-register]')?.addEventListener('click', async (event) => {
        const button = event.currentTarget;
        const nameInput = document.querySelector('[data-passkey-name]');
        if (!nameInput?.value.trim()) {
            nameInput?.focus();
            return;
        }
        button.disabled = true;
        try {
            const payload = await requestJson('/user/passkeys/options', { method: 'GET' });
            const credential = await navigator.credentials.create({ publicKey: normalizePublicKeyOptions(payload.options) });
            await requestJson('/user/passkeys', { method: 'POST', body: JSON.stringify({ name: nameInput.value.trim(), credential: credentialToJson(credential) }) });
            window.location.reload();
        } catch (error) {
            window.alert(error.message || window.IT360AI.trans('common.error'));
        } finally {
            button.disabled = false;
        }
    });

    document.querySelectorAll('[data-two-factor-setup]').forEach(async (container) => {
        try {
            if (container.dataset.qrUrl) {
                const qr = await requestJson(container.dataset.qrUrl, { method: 'GET' });
                if (qr.svg) container.insertAdjacentHTML('beforeend', qr.svg);
            }
            if (container.dataset.recoveryUrl) {
                const codes = await requestJson(container.dataset.recoveryUrl, { method: 'GET' });
                if (Array.isArray(codes)) {
                    const list = document.createElement('div');
                    list.className = 'recovery-codes';
                    codes.forEach((code) => {
                        const element = document.createElement('code');
                        element.textContent = code;
                        list.appendChild(element);
                    });
                    container.appendChild(list);
                }
            }
        } catch (_) {
            // The protected endpoint may require password confirmation.
        }
    });
});
