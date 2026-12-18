(() => {
    const form = document.getElementById('programForm');
    const programId = document.getElementById('programId');
    const imageInput = document.getElementById('image');
    const imageHelp = document.getElementById('imageHelp');
    const imagePreview = document.getElementById('imagePreview');
    const currentImage = document.getElementById('currentImage');
    const formTitle = document.getElementById('formTitle');
    const submitButton = document.getElementById('submitButton');
    const cancelEditButton = document.getElementById('cancelEdit');
    const refreshButton = document.getElementById('refreshButton');
    const feedback = document.getElementById('feedback');
    const programList = document.getElementById('programList');

    if (
        !form ||
        !programId ||
        !imageInput ||
        !imageHelp ||
        !imagePreview ||
        !currentImage ||
        !formTitle ||
        !submitButton ||
        !cancelEditButton ||
        !refreshButton ||
        !feedback ||
        !programList
    ) {
        return;
    }

    const metaContent = (name) => document.querySelector(`meta[name="${name}"]`)?.content || '';
    const apiBase = (window.PROGRAMS_API_BASE_URL || window.location.origin).replace(/\/+$/, '');
    const webBase = window.location.origin.replace(/\/+$/, '');
    const defaultImageUrl = metaContent('programs-default-image') || `${webBase}/images/default-program.svg`;
    const programsUrl = `${apiBase}/api/programs`;
    const reducedMotion = Boolean(
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches
    );
    let loadController = null;

    async function request(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                Accept: 'application/json',
                ...options.headers,
            },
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
            emptyState.textContent = 'Belum ada program. Tambahkan program menggunakan form di atas.';
            programList.append(emptyState);
            return;
        }

        programs.forEach((program) => {
            const card = document.createElement('article');
            card.className = 'program-card';

            const image = document.createElement('img');
            image.className = 'program-image';
            image.src = program.image_url || defaultImageUrl;
            image.alt = `Ilustrasi program ${program.nama}`;
            image.width = 640;
            image.height = 360;
            image.loading = 'lazy';
            image.decoding = 'async';
            image.addEventListener('error', () => {
                image.src = defaultImageUrl;
            }, { once: true });

            const body = document.createElement('div');
            body.className = 'program-body';

            const name = document.createElement('h3');
            name.textContent = program.nama;

            const description = document.createElement('p');
            description.textContent = program.deskripsi;

            const actions = document.createElement('div');
            actions.className = 'program-actions';
            actions.append(
                makeLink(
                    'Lihat detail',
                    'button-primary button-detail',
                    `${webBase}/programs/${encodeURIComponent(program.id)}`,
                ),
                makeButton('Edit', 'button-secondary', () => editProgram(program)),
                makeButton('Hapus', 'button-danger', () => deleteProgram(program)),
            );

            body.append(name, description, actions);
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
            const response = await request(programsUrl, { signal: controller.signal });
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

    function editProgram(program) {
        clearFeedback();
        programId.value = program.id;
        form.elements.nama.value = program.nama;
        form.elements.deskripsi.value = program.deskripsi;
        imageInput.value = '';
        imageInput.required = false;
        imageHelp.textContent = 'Opsional saat edit. Jika tidak memilih file, gambar saat ini tetap digunakan.';
        currentImage.src = program.image_url || defaultImageUrl;
        currentImage.alt = `Gambar program ${program.nama}`;
        currentImage.onerror = () => {
            currentImage.onerror = null;
            currentImage.src = defaultImageUrl;
        };
        imagePreview.hidden = false;
        formTitle.textContent = 'Edit program';
        submitButton.textContent = 'Simpan perubahan';
        cancelEditButton.hidden = false;
        form.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'center' });
        form.elements.nama.focus();
    }

    function resetForm() {
        form.reset();
        programId.value = '';
        imageInput.required = true;
        imageHelp.textContent = 'Gambar wajib diisi saat membuat program (maksimal 2 MB).';
        imagePreview.hidden = true;
        currentImage.src = defaultImageUrl;
        currentImage.alt = 'Pratinjau gambar program';
        currentImage.onerror = null;
        formTitle.textContent = 'Tambah program';
        submitButton.textContent = 'Simpan program';
        cancelEditButton.hidden = true;
    }

    async function deleteProgram(program) {
        if (!window.confirm(`Hapus program "${program.nama}"?`)) {
            return;
        }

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

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearFeedback();
        submitButton.disabled = true;

        const data = new FormData(form);
        const id = data.get('program_id');
        data.delete('program_id');

        if (id) {
            data.append('_method', 'PUT');
        }

        try {
            const response = await request(id ? `${programsUrl}/${encodeURIComponent(id)}` : programsUrl, {
                method: 'POST',
                body: data,
            });
            showFeedback(response.message);
            resetForm();
            await loadPrograms();
        } catch (error) {
            showFeedback(error.message, 'error');
        } finally {
            submitButton.disabled = false;
        }
    });

    cancelEditButton.addEventListener('click', resetForm);
    refreshButton.addEventListener('click', loadPrograms);
    loadPrograms();
})();
