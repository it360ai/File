(function () {
    let config = { locale: 'ar', direction: 'rtl', phrases: {} };
    const dataElement = document.getElementById('it360ai-data');

    if (dataElement) {
        try {
            config = JSON.parse(dataElement.textContent || '{}');
        } catch (_) {
            config = { locale: 'ar', direction: 'rtl', phrases: {} };
        }
    }

    window.IT360AI = {
        locale: config.locale || 'ar',
        direction: config.direction || 'rtl',
        phrases: config.phrases || {},
        trans(key, replacements = {}) {
            let translation = this.phrases[key] || key;

            if (typeof translation !== 'string') {
                return key;
            }

            Object.entries(replacements).forEach(([parameter, value]) => {
                translation = translation.split(`:${parameter}`).join(String(value));
            });

            return translation;
        },
    };
})();
