<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <h3 class="fw-bold text-primary mb-4"><?= $event ? 'Edit' : 'Tambah' ?> Acara</h3>
                <form action="<?= $event ? '/admin/events/' . $event['id'] : '/admin/events' ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Acara</label>
                        <input type="text" name="event_name" class="form-control" required value="<?= old('event_name', $event['event_name'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= old('category_id', $event['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Acara</label>
                        <input type="date" name="event_date" class="form-control" required value="<?= old('event_date', $event['event_date'] ?? '') ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Waktu Mulai</label>
                            <input type="time" name="start_time" class="form-control" required value="<?= old('start_time', $event['start_time'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Waktu Selesai</label>
                            <input type="time" name="end_time" class="form-control" value="<?= old('end_time', $event['end_time'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Venue / Tempat</label>
                        <input type="text" name="venue" class="form-control" required value="<?= old('venue', $event['venue'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="form-control" rows="2"><?= old('address', $event['address'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3"><?= old('description', $event['description'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Poster Acara</label>
                        <input type="file" name="poster" class="form-control" accept="image/*">
                        <div class="form-text">Format: JPG, PNG (maks. 2MB)</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" <?= old('status', $event['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= old('status', $event['status'] ?? 'draft') === 'published' ? 'selected' : '' ?>>Dipublikasikan</option>
                            <option value="archived" <?= old('status', $event['status'] ?? 'draft') === 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
                        </select>
                    </div>
                    <?php if ($event && session()->get('role_name') === 'Super Admin'): ?>
                    <div class="mb-3">
                        <label class="form-label">Organizer</label>
                        <select name="organizer_id" class="form-select">
                            <?php
                            $userModel = new \App\Models\UserModel();
                            $organizers = $userModel->where('role_id', 2)->findAll();
                            foreach ($organizers as $o): ?>
                                <option value="<?= $o['id'] ?>" <?= old('organizer_id', $event['organizer_id'] ?? '') == $o['id'] ? 'selected' : '' ?>><?= esc($o['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="/admin/events" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
