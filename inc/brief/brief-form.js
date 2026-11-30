(function () {
    var cfg = window.BRIEF_FORM_CONFIG;
    if (!cfg || !cfg.saleId || !cfg.apiUrl || !cfg.apiKey) {
        return;
    }

    var form = document.getElementById('brief-form');
    if (!form) {
        return;
    }

    var errorBox = document.getElementById('brief-form-error');
    var submitBtn = form.querySelector('[type="submit"]');

    function showError(message) {
        if (!errorBox) {
            alert(message);
            return;
        }

        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
        errorBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function clearError() {
        if (!errorBox) {
            return;
        }

        errorBox.textContent = '';
        errorBox.classList.add('d-none');
    }

    function api(path, method, body) {
        return fetch(cfg.apiUrl + path, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + cfg.apiKey,
            },
            body: body ? JSON.stringify(body) : undefined,
        }).then(function (res) {
            return res.json().catch(function () {
                return {};
            }).then(function (data) {
                return { ok: res.ok, status: res.status, data: data };
            });
        });
    }

    function collectData() {
        var data = {};
        var formData = new FormData(form);

        formData.forEach(function (value, key) {
            if (value instanceof File) {
                return;
            }

            var field = key.replace(/\[\]$/, '');

            if (Object.prototype.hasOwnProperty.call(data, field)) {
                if (!Array.isArray(data[field])) {
                    data[field] = [data[field]];
                }
                data[field].push(value);
                return;
            }

            data[field] = value;
        });

        return data;
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        clearError();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        if (submitBtn) {
            submitBtn.disabled = true;
        }

        var data = collectData();
        var payload = {
            brief_type: cfg.briefType,
            form_path: cfg.formPath,
            data: data,
            status: 'submitted',
            client_name: data.client_name || data.name || null,
            client_email: data.email || data.person_email || null,
        };

        api('/sales/' + cfg.saleId + '/brief-submissions', 'POST', payload)
            .then(function (result) {
                if (result.ok) {
                    window.location.href = cfg.thankyouUrl;
                    return;
                }

                var message = (result.data && (result.data.error || result.data.message))
                    || ('Unable to save your brief (HTTP ' + result.status + ').');

                showError(message);

                if (submitBtn) {
                    submitBtn.disabled = false;
                }
            })
            .catch(function () {
                showError('Network error. Please check your connection and try again.');

                if (submitBtn) {
                    submitBtn.disabled = false;
                }
            });
    });
})();
