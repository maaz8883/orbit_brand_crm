(function () {
    var cfg = window.BRIEF_FORM_CONFIG;
    if (!cfg || !cfg.dynamic || !cfg.schema) {
        return;
    }

    var container = document.getElementById('brief-dynamic-fields');
    var form = document.getElementById('brief-form');
    if (!container || !form) {
        return;
    }

    var errorBox = document.getElementById('brief-form-error');
    var submitBtn = form.querySelector('[type="submit"]');
    var attachments = {};

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderField(field) {
        if (field.type === 'section') {
            return '<h2 class="section-title">' + escapeHtml(field.label || '') + '</h2>';
        }

        var html = '';
        var required = field.required ? ' required' : '';
        var reqMark = field.required ? ' *' : '';
        var id = escapeHtml(field.id);
        var label = escapeHtml(field.label || field.id);
        var placeholder = field.placeholder ? ' placeholder="' + escapeHtml(field.placeholder) + '"' : '';
        var helpHtml = field.help
            ? '<div class="form-text text-muted mb-2">' + escapeHtml(field.help) + '</div>'
            : '';

        if (field.type === 'checkbox') {
            return '<div class="form-check mb-2">' +
                '<input class="form-check-input" type="checkbox" id="' + id + '" name="' + id + '" value="1"' + (field.required ? ' required' : '') + '>' +
                '<label class="form-check-label" for="' + id + '">' + label + reqMark + '</label>' +
                '</div>';
        }

        html += '<label for="' + id + '" class="d-block">' + label + reqMark + '</label>';
        html += helpHtml;

        if (field.type === 'textarea') {
            html += '<textarea class="form-control" id="' + id + '" name="' + id + '" rows="3"' + required + placeholder + '></textarea>';
        } else if (field.type === 'radio' && Array.isArray(field.options)) {
            html += '<div class="mb-3">';
            field.options.forEach(function (opt) {
                html += '<label class="me-3 fw-normal"><input type="radio" name="' + id + '" value="' + escapeHtml(opt.value) + '"' + required + '> ' + escapeHtml(opt.label || opt.value) + '</label>';
            });
            html += '</div>';
        } else if (field.type === 'select' && Array.isArray(field.options)) {
            html += '<select class="form-control" id="' + id + '" name="' + id + '"' + required + '>';
            html += '<option value="">Select…</option>';
            field.options.forEach(function (opt) {
                html += '<option value="' + escapeHtml(opt.value) + '">' + escapeHtml(opt.label || opt.value) + '</option>';
            });
            html += '</select>';
        } else if (field.type === 'file') {
            var multiple = field.multiple ? ' multiple' : '';
            var accept = field.accept ? ' accept="' + escapeHtml(field.accept) + '"' : '';
            var name = field.multiple ? id + '[]' : id;
            html += '<input class="form-control" type="file" id="' + id + '" name="' + name + '" data-field-id="' + id + '"' + accept + multiple + (field.required ? ' required' : '') + '>';
        } else {
            html += '<input class="form-control" type="' + escapeHtml(field.type || 'text') + '" id="' + id + '" name="' + id + '"' + required + placeholder + '>';
        }

        return html;
    }

    function renderSectionHelp(help) {
        if (!help) {
            return '';
        }

        return '<p class="section-help text-muted mb-3">' + escapeHtml(help) + '</p>';
    }

    function renderSchema() {
        var html = '';

        if (cfg.schema.description) {
            html += '<p class="brief-form-intro text-muted mb-4">' + escapeHtml(cfg.schema.description) + '</p>';
        }

        (cfg.schema.sections || []).forEach(function (section) {
            if (section.title) {
                html += '<h2 class="section-title">' + escapeHtml(section.title) + '</h2>';
            }
            html += renderSectionHelp(section.help);
            (section.fields || []).forEach(function (field) {
                html += renderField(field);
            });
        });
        container.innerHTML = html;
    }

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
        if (!errorBox) return;
        errorBox.textContent = '';
        errorBox.classList.add('d-none');
    }

    function api(path, method, body, isFormData) {
        var headers = {
            'Accept': 'application/json',
            'Authorization': 'Bearer ' + cfg.apiKey,
        };
        if (!isFormData) {
            headers['Content-Type'] = 'application/json';
        }
        return fetch(cfg.apiUrl + path, {
            method: method,
            headers: headers,
            body: body,
        }).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (data) {
                return { ok: res.ok, status: res.status, data: data };
            });
        });
    }

    function collectData() {
        var data = {};
        var formData = new FormData(form);
        formData.forEach(function (value, key) {
            if (value instanceof File) return;
            var field = key.replace(/\[\]$/, '');
            if (field === 'sale_id') return;
            if (Object.prototype.hasOwnProperty.call(data, field)) {
                if (!Array.isArray(data[field])) data[field] = [data[field]];
                data[field].push(value);
                return;
            }
            data[field] = value;
        });
        return data;
    }

    function uploadFile(fieldId, file) {
        var fd = new FormData();
        fd.append('field', fieldId);
        fd.append('file', file);
        return api('/sales/' + cfg.saleId + '/brief-upload', 'POST', fd, true);
    }

    function uploadAllFiles() {
        var inputs = form.querySelectorAll('input[type="file"][data-field-id]');
        var tasks = [];
        inputs.forEach(function (input) {
            var fieldId = input.getAttribute('data-field-id');
            Array.prototype.forEach.call(input.files || [], function (file) {
                tasks.push(uploadFile(fieldId, file).then(function (result) {
                    if (!result.ok) throw new Error('File upload failed for ' + fieldId);
                    if (!attachments[fieldId]) attachments[fieldId] = [];
                    attachments[fieldId].push({
                        original_name: result.data.original_name,
                        public_url: result.data.public_url,
                    });
                }));
            });
        });
        return Promise.all(tasks);
    }

    renderSchema();

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        clearError();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        if (submitBtn) submitBtn.disabled = true;

        uploadAllFiles()
            .then(function () {
                var data = collectData();
                var flatAttachments = [];
                Object.keys(attachments).forEach(function (key) {
                    (attachments[key] || []).forEach(function (item) {
                        flatAttachments.push(Object.assign({ field: key }, item));
                    });
                });

                var payload = {
                    brief_type: cfg.briefType,
                    form_path: cfg.formPath,
                    data: data,
                    status: 'submitted',
                    client_name: data.client_name || data.name || null,
                    client_email: data.email || data.person_email || null,
                };

                if (cfg.brandBriefFormId) {
                    payload.brand_brief_form_id = cfg.brandBriefFormId;
                }
                if (flatAttachments.length) {
                    payload.attachments = flatAttachments;
                }

                return api('/sales/' + cfg.saleId + '/brief-submissions', 'POST', JSON.stringify(payload));
            })
            .then(function (result) {
                if (result.ok) {
                    window.location.href = cfg.thankyouUrl;
                    return;
                }
                var message = (result.data && (result.data.error || result.data.message))
                    || ('Unable to save your brief (HTTP ' + result.status + ').');
                showError(typeof message === 'string' ? message : 'Unable to save your brief.');
                if (submitBtn) submitBtn.disabled = false;
            })
            .catch(function (err) {
                showError(err && err.message ? err.message : 'Network error. Please try again.');
                if (submitBtn) submitBtn.disabled = false;
            });
    });
})();
