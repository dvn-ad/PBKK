<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Dashboard Organizer</h2>
        <p class="text-muted mb-0">Ringkasan acara yang menjadi tanggung jawab Anda.</p>
    </div>
    <a href="/admin/events/create" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Buat Acara</a>
</div>

<div class="row row-cols-2 row-cols-lg-3 g-3 mb-4">
    <div class="col">
        <div class="stat-card">
            <div class="stat-number"><?= (int) ($stats['total_events'] ?? 0) ?></div>
            <div class="stat-label">Total Acara</div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-number"><?= (int) ($stats['quota'] ?? 0) ?></div>
            <div class="stat-label">Total Kuota Tiket</div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-number"><?= (int) ($stats['sold'] ?? 0) ?></div>
            <div class="stat-label">Tiket Terjual</div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-number"><?= (int) ($stats['available'] ?? 0) ?></div>
            <div class="stat-label">Tiket Tersedia</div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-number">Rp<?= number_format($stats['revenue'] ?? 0, 0, ',', '.') ?></div>
            <div class="stat-label">Pendapatan</div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-number"><?= (int) ($stats['attendees'] ?? 0) ?></div>
            <div class="stat-label">Peserta</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title mb-3">Acara yang Dikelola</h5>
        <?php if (empty($events)): ?>
            <div class="text-center text-muted py-4">
                Belum ada acara. <a href="/admin/events/create">Buat acara pertama Anda</a>.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Acara</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Kuota</th>
                            <th>Terjual</th>
                            <th>Tersedia</th>
                            <th>Pendapatan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $e): ?>
                        <tr>
                            <td>
                                <strong><?= esc($e['event_name']) ?></strong><br>
                                <small class="text-muted"><i class="bi bi-geo-alt"></i> <?= esc($e['venue']) ?></small>
                            </td>
                            <td><?= esc($e['category_name'] ?? '-') ?></td>
                            <td><?= esc($e['event_date']) ?></td>
                            <td><?= (int) $e['quota'] ?></td>
                            <td><?= (int) $e['sold'] ?></td>
                            <td><?= (int) $e['available'] ?></td>
                            <td>Rp<?= number_format($e['revenue'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge bg-<?= $e['status'] === 'published' ? 'success' : ($e['status'] === 'draft' ? 'secondary' : 'warning') ?>">
                                    <?= esc(ucfirst($e['status'])) ?>
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <a href="/admin/events/<?= (int) $e['id'] ?>/tickets" class="btn btn-sm btn-outline-primary">Kelola Tiket</a>
                                <a href="/admin/events/<?= (int) $e['id'] ?>/edit" class="btn btn-sm btn-outline-secondary">Edit</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
