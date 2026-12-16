<?= $this->extend('layout') ?><?= $this->section('content') ?>
<div class="container py-5">
    <p class="eyebrow">
        ORGANISASI ACARA
    </p>
    <h1 class="h2 mb-4">
        Kategori acara
    </h1>
    <?php foreach ([null, ...$categories] as $category): $prefix = 'category-' . ($category['id'] ?? 'new'); ?>
    <div class="card card-body mb-3">
        <h2 class="h6">
            <?= $category ? 'Edit kategori' : 'Tambah kategori' ?>
        </h2>
        <form class="row g-3 align-items-end" method="post" action="<?= site_url('manage/categories' . ($category ? '/' . $category['id'] : '')) ?>">
            <?= csrf_field() ?>
            <div class="col-md-4">
                <label class="form-label" for="<?= $prefix ?>-name">Nama kategori</label><input class="form-control" id="<?= $prefix ?>-name" name="category_name" value="<?= esc($category['category_name'] ?? '', 'attr') ?>" required maxlength="80">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="<?= $prefix ?>-description">Deskripsi</label><input class="form-control" id="<?= $prefix ?>-description" name="description" value="<?= esc($category['description'] ?? '', 'attr') ?>" maxlength="255">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">
                    Simpan
                </button>
            </div>
        </form>
        <?php if ($category): ?>
        <form method="post" action="<?= site_url('manage/categories/' . $category['id'] . '/delete') ?>" data-confirm="Hapus kategori ini? Hanya kategori yang belum dipakai acara yang dapat dihapus." class="mt-2">
            <?= csrf_field() ?>
            <button class="btn btn-outline-danger btn-sm">
                Hapus kategori
            </button>
        </form>
        <?php endif ?>
    </div>
<?php endforeach ?>
</div>
<?= $this->endSection() ?>
