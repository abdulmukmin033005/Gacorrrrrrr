<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Program</title>
    <link rel="stylesheet" href="{{ asset('css/programs.css') }}">
    <script src="{{ asset('js/programs.js') }}" defer></script>
</head>
<body>
    <main class="page">
        <header class="page-header">
            <p class="eyebrow">Pertemuan 13 · Laravel REST API</p>
            <h1>Kelola Program</h1>
            <p>Data ditampilkan dan dikelola langsung melalui API Laravel.</p>
        </header>

        <section class="panel" aria-labelledby="formTitle">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">FORM PROGRAM</p>
                    <h2 id="formTitle">Tambah program</h2>
                </div>
            </div>

            <form id="programForm" enctype="multipart/form-data">
                <input id="programId" name="program_id" type="hidden">

                <div class="form-grid">
                    <div class="field">
                        <label for="nama">Nama program</label>
                        <input id="nama" name="nama" maxlength="100" required>
                    </div>
                    <div class="field">
                        <label for="image">Gambar program</label>
                        <input id="image" name="image" type="file" accept="image/*" required>
                        <small id="imageHelp">Gambar wajib diisi saat membuat program (maksimal 2 MB).</small>
                    </div>
                    <div class="field field-wide">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" required></textarea>
                    </div>
                </div>

                <div id="imagePreview" class="image-preview" hidden>
                    <img id="currentImage" alt="Gambar program saat ini">
                    <span>Gambar saat ini. Pilih file baru jika ingin menggantinya.</span>
                </div>

                <div class="form-actions">
                    <button id="submitButton" class="button button-primary" type="submit">Simpan program</button>
                    <button id="cancelEdit" class="button button-secondary" type="button" hidden>Batalkan edit</button>
                </div>
            </form>
        </section>

        <section class="program-section" aria-labelledby="programListTitle">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">DATABASE</p>
                    <h2 id="programListTitle">Daftar program</h2>
                </div>
                <button id="refreshButton" class="button button-secondary" type="button">Muat ulang</button>
            </div>

            <p id="feedback" class="feedback" role="status" aria-live="polite" hidden></p>
            <div id="programList" class="program-grid" aria-live="polite"></div>
        </section>
    </main>
</body>
</html>
