<?php $prefix = 'ticket-' . ($ticket['id'] ?? 'new') . '-'; ?>
<form method="post" action="<?= site_url('manage/events/' . $event['id'] . '/tickets' . ($ticket ? '/' . $ticket['id'] : '')) ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <?php
        $fields = [
            'ticket_name' => ['Nama kategori', 'text', 'Regular'],
            'price' => ['Harga (rupiah)', 'number', 0],
            'quota' => ['Kuota', 'number', 100],
            'max_per_order' => ['Maksimal tiket per pesanan', 'number', 5],
            'sale_start' => ['Mulai penjualan', 'datetime-local', date('Y-m-d\TH:i')],
            'sale_end' => ['Akhir penjualan', 'datetime-local', $event['event_date'] . 'T' . substr($event['start_time'], 0, 5)],
        ];
        ?>
        <?php foreach ($fields as $key => [$label, $type, $default]): ?>
            <div class="col-md-4">
                <?php
                $isDatetime = $type === 'datetime-local';
                $value = $isDatetime
                    ? date('Y-m-d\TH:i', strtotime($ticket[$key] ?? $default))
                    : ($ticket[$key] ?? $default);
                $range = '';
                if ($type === 'number') {
                    $min = $key === 'max_per_order' ? 1 : 0;
                    $max = $key === 'max_per_order' ? 20 : ($key === 'quota' ? 1000000 : 100000000);
                    $range = 'min="' . $min . '" max="' . $max . '"';
                }
                ?>
                <label class="form-label" for="<?= $prefix . $key ?>"><?= $label ?></label><input class="form-control" type="<?= $type ?>" id="<?= $prefix . $key ?>" name="<?= $key ?>" value="<?= esc($value, 'attr') ?>" <?= $range ?> required>
            </div>
        <?php endforeach ?>
        <div class="col-md-4">
            <label class="form-label" for="<?= $prefix ?>status">Status penjualan</label>
            <select class="form-select" id="<?= $prefix ?>status" name="status">
                <?php foreach (['active', 'inactive'] as $status): ?>
                    <option <?= ($ticket['status'] ?? 'active') === $status ? 'selected' : '' ?>><?= $status ?></option>
                <?php endforeach ?>
            </select>
        </div>
    </div>
    <button class="btn btn-primary mt-3">
        Simpan kategori tiket
    </button>
</form>
