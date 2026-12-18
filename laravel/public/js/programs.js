(() => {
    const refreshButton = document.getElementById('refreshButton');
    const feedback = document.getElementById('feedback');
    const programList = document.getElementById('programList');

    if (!refreshButton || !feedback || !programList) {
        return;
    }

    const metaContent = (name) => document.querySelector(`meta[name="${name}"]`)?.content || '';
    const webBase = window.location.origin.replace(/\/+$/, '');
    const defaultImageUrl = metaContent('programs-default-image') || `${webBase}/images/default-program.svg`;
    const csrfToken = metaContent('csrf-token');
    const programsUrl = `${webBase}/programs`;
    let loadController = null;

    async function request(url, options = {}) {
        const headers = {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...options.headers,
        };

        if (csrfToken && options.method && options.method !== 'GET') {
            headers['X-CSRF-TOKEN'] = csrfToken;
        }

        const response = await fetch(url, {
            ...options,
            headers,
        });
        const payload = await response.json().catch(() => null);

        if (!response.ok) {
            const validationErrors = payload?.errors
                ? Object.values(payload.errors).flat().join(' ')
                : null;
            throw new Error(validationErrors || payload?.message || `Request gagal (${response.status}).`);
        }

        return payload;
    }

    function showFeedback(message, type = 'success') {
        feedback.textContent = message;
        feedback.dataset.type = type;
        feedback.hidden = false;
    }

    function clearFeedback() {
        feedback.textContent = '';
        feedback.hidden = true;
        delete feedback.dataset.type;
    }

    function makeButton(label, className, onClick) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = `button ${className}`;
        button.textContent = label;
        button.addEventListener('click', onClick);
        return button;
    }

    function makeLink(label, className, href) {
        const link = document.createElement('a');
        link.className = `button ${className}`;
        link.href = href;
        link.textContent = label;
        return link;
    }

    function renderPrograms(programs) {
        programList.replaceChildren();

        if (programs.length === 0) {
            const emptyState = document.createElement('p');
            emptyState.className = 'empty-state';
            emptyState.textContent = 'Belum ada barang yang ditawarkan. Klik + Pasang Barang untuk menambahkan penawaran pertama.';
            programList.append(emptyState);
            return;
        }

        programs.forEach((program) => {
            const card = document.createElement('article');
            card.className = 'program-card';

            const image = document.createElement('img');
            image.className = 'program-image';
            image.src = program.image_url || defaultImageUrl;
            image.alt = `Foto barang ${program.nama}`;
            image.width = 640;
            image.height = 360;
            image.loading = 'lazy';
            image.decoding = 'async';
            image.addEventListener('error', () => {
                image.src = defaultImageUrl;
            }, { once: true });

            const body = document.createElement('div');
            body.className = 'program-body';

            const statusBadge = document.createElement('span');
            const isTraded = program.status === 'traded';
            statusBadge.className = `status-pill ${isTraded ? 'status-pill-traded' : 'status-pill-open'}`;
            statusBadge.textContent = isTraded ? 'Sudah Ditukar' : 'Tersedia';

            const name = document.createElement('h3');
            name.textContent = program.nama;

            const description = document.createElement('p');
            description.textContent = program.deskripsi;

            const encodedId = encodeURIComponent(program.id);
            const actions = document.createElement('div');
            actions.className = 'program-actions';
            actions.append(
                makeLink(
                    'Lihat detail',
                    'button-primary button-detail',
                    `${programsUrl}/${encodedId}`,
                ),
            );

            if (program.can_edit) {
                actions.append(
                    makeLink(
                        'Edit',
                        'button-secondary',
                        `${programsUrl}/${encodedId}/edit`,
                    ),
                );
            }

            if (program.can_delete) {
                actions.append(
                    makeButton('Hapus', 'button-danger', () => deleteProgram(program)),
                );
            }

            body.append(statusBadge, name, description);

            if (program.owner_name) {
                const owner = document.createElement('p');
                owner.className = 'program-owner';
                owner.textContent = `Ditawarkan oleh ${program.owner_name}`;
                body.append(owner);
            }

            body.append(actions);
            card.append(image, body);
            programList.append(card);
        });
    }

    async function loadPrograms() {
        if (loadController) {
            loadController.abort();
        }

        const controller = new AbortController();
        loadController = controller;
        refreshButton.disabled = true;
        programList.setAttribute('aria-busy', 'true');

        try {
            const query = window.location.search || '';
            const response = await request(`${programsUrl}${query}`, { signal: controller.signal });
            if (controller.signal.aborted) {
                return;
            }
            renderPrograms(response.data);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            showFeedback(error.message, 'error');
        } finally {
            if (loadController === controller) {
                loadController = null;
                refreshButton.disabled = false;
                programList.setAttribute('aria-busy', 'false');
            }
        }
    }

    async function deleteProgram(program) {
        if (!window.confirm(`Hapus barang "${program.nama}"?`)) {
            return;
        }

        clearFeedback();

        try {
            const response = await request(`${programsUrl}/${encodeURIComponent(program.id)}`, {
                method: 'DELETE',
            });
            showFeedback(response.message);
            await loadPrograms();
        } catch (error) {
            showFeedback(error.message, 'error');
        }
    }

    refreshButton.addEventListener('click', loadPrograms);

    programList.addEventListener('submit', (event) => {
        const deleteForm = event.target.closest('form[data-program-delete]');
        if (!deleteForm) {
            return;
        }

        event.preventDefault();
        try {
            const program = JSON.parse(deleteForm.dataset.programDelete);
            deleteProgram(program);
        } catch {
            deleteForm.submit();
        }
    });
})();
