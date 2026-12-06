<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Acara</h2>
    <a href="/admin/events/create" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Acara</a>
</div>
<?php if (empty($events)): ?>
    <div class="text-center text-muted py-4">Belum ada acara.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Poster</th><th>Nama Acara</th><th>Tanggal</th><th>Lokasi</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $e): ?>
                <tr>
                    <td>
                        <?php if ($e['poster']): ?>
                            <img src="<?= base_url($e['poster']) ?>" class="img-thumbnail" style="width:60px;height:60px;object-fit:cover;">
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td><strong><?= esc($e['event_name']) ?></strong></td>
                    <td><?= esc($e['event_date']) ?></td>
                    <td><?= esc($e['venue']) ?></td>
                    <td><span class="badge bg-<?= $e['status'] === 'published' ? 'success' : ($e['status'] === 'draft' ? 'warning' : 'secondary') ?>"><?= esc($e['status']) ?></span></td>
                    <td>
                        <a href="/admin/events/<?= $e['id'] ?>/tickets" class="btn btn-sm btn-outline-primary">Tiket</a>
                        <a href="/admin/events/<?= $e['id'] ?>/edit" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form action="/admin/events/<?= $e['id'] ?>/delete" method="post" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus acara ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
