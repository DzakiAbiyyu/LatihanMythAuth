<?= $this->extend('layout/admin/indexAdmin'); ?>
<?= $this->section('content'); ?>

<div class="management-content__container">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="management-content__header">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="management-content__header-title">
                            <i class="fas fa-database me-3"></i>Management Content System
                        </h1>
                        <p class="management-content__header-subtitle">
                            Kelola konten Anda dengan mudah dan efisien
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container_kontent">
            <div class="row">
                <div class="col-12">
                    <div class="management-content__card card">
                        <div
                            class="management-content__card-header card-header d-flex justify-content-between align-items-center">
                            <h3 class="management-content__card-title">
                                <i class="fas fa-list me-2"></i>Daftar Konten
                            </h3>
                            <button type="button" class="management-content__btn management-content__btn--primary btn"
                                data-bs-toggle="modal" data-bs-target="#management-content__modal-add">
                                <i class="fas fa-plus me-2"></i>Tambah Konten
                            </button>
                        </div>
                        <div class="card-body">
                            <!-- Alert Messages -->
                            <div id="management-content__alert-container"></div>

                            <!-- Loading Spinner -->
                            <div class="management-content__loading" id="management-content__loading">
                                <div class="management-content__spinner spinner-border" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="management-content__mt-3">Memuat data...</p>
                            </div>

                            <!-- Data Table -->
                            <div class="table-responsive management-content__table-responsive">
                                <table class="management-content__table table table-hover"
                                    id="management-content__data-table">
                                    <thead>
                                        <tr>
                                            <th class="management-content__table-header">
                                                <i class="fas fa-hashtag me-1"></i>ID
                                            </th>
                                            <th class="management-content__table-header">
                                                <i class="fas fa-newspaper me-1"></i>Headline
                                            </th>
                                            <th class="management-content__table-header">
                                                <i class="fas fa-file-text me-1"></i>Deskripsi
                                            </th>
                                            <th class="management-content__table-header">
                                                <i class="fas fa-image me-1"></i>Gambar
                                            </th>
                                            <th class="management-content__table-header">
                                                <i class="fas fa-cogs me-1"></i>Aksi
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="management-content__table-body">
                                        <?php if(session()->has('errors')): ?>
                                        <div class="alert alert-danger">
                                            <ul>
                                                <?php foreach(session('errors') as $error): ?>
                                                <p><?= esc($error) ?></p>
                                                <?php endforeach ?>
                                            </ul>
                                        </div>
                                        <?php endif; ?>
                                        <?php foreach ($home as $H) : ?>
                                        <tr class="management-content__table-row">
                                            <td class="management-content__table-cell">1</td>
                                            <td class="management-content__table-cell">
                                                <?= esc($H['headline']); ?>
                                            </td>
                                            <td class="management-content__table-cell">
                                                <?= esc($H['deskripsi']); ?>
                                            </td>
                                            <td class="management-content__table-cell management-content__text-center">
                                                <!-- <img src="<?= $H['Gambar']; ?>" alt=""> -->
                                                <img src="<?= base_url('image/home/' . $H['Gambar']); ?>"
                                                    alt="Tech News" class="management-content__image-thumb" />
                                            </td>
                                            <td class="management-content__table-cell">
                                                <div class="management-content__btn-group" role="group">
                                                    <!-- <button type="button" -->
                                                    <!-- class="management-content__btn management-content__btn--info management-content__btn--sm btn" -->
                                                    <!-- data-bs-toggle="modal" -->
                                                    <!-- data-bs-target="#management-content__modal-view"> -->
                                                    <!-- <i class="fas fa-eye"></i> -->
                                                    <!-- </button> -->
                                                    <button type="button"
                                                        class="management-content__btn management-content__btn--warning management-content__btn--sm btn btn-edit-home"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#management-content__modal-edit"
                                                        data-id="<?= esc($H['id']); ?>"> <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button"
                                                        class="management-content__btn management-content__btn--danger management-content__btn--sm btn">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Data -->
<div class="modal fade" id="management-content__modal-add" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="management-content__modal modal-content">
            <div class="management-content__modal-header modal-header">
                <h5 class="management-content__modal-title modal-title">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Konten Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="management-content__form-add">
                <div class="modal-body">
                    <div class="management-content__mb-4 mb-4">
                        <label for="management-content__input-headline"
                            class="management-content__form-label form-label">
                            <i class="fas fa-newspaper me-1"></i>Headline
                        </label>
                        <input type="text" class="management-content__form-control form-control"
                            id="management-content__input-headline" name="headline" required
                            placeholder="Masukkan headline yang menarik" />
                    </div>
                    <div class="management-content__mb-4 mb-4">
                        <label for="management-content__textarea-deskripsi"
                            class="management-content__form-label form-label">
                            <i class="fas fa-file-text me-1"></i>Deskripsi
                        </label>
                        <textarea class="management-content__form-control form-control"
                            id="management-content__textarea-deskripsi" name="deskripsi" rows="4" required
                            placeholder="Masukkan deskripsi detail"></textarea>
                    </div>
                    <div class="management-content__mb-4 mb-4">
                        <label for="management-content__input-gambar" class="management-content__form-label form-label">
                            <i class="fas fa-image me-1"></i>Gambar
                        </label>
                        <input type="file" class="management-content__form-control form-control"
                            id="management-content__input-gambar" name="gambar" accept="image/*" />
                        <div class="management-content__form-text form-text">
                            <i class="fas fa-info-circle me-1"></i>Format: JPG, JPEG, PNG.
                            Maksimal 2MB
                        </div>
                    </div>
                    <div id="management-content__preview-add" class="management-content__preview-container"
                        style="display: none">
                        <label class="management-content__form-label form-label">
                            <i class="fas fa-eye me-1"></i>Preview Gambar:
                        </label>
                        <div class="management-content__text-center text-center">
                            <img id="management-content__image-preview-add" src="" alt="Preview"
                                class="management-content__image-preview" />
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="management-content__btn btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="management-content__btn management-content__btn--primary btn">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->include('admin/__modal'); ?>

<?= $this->endSection('content'); ?>