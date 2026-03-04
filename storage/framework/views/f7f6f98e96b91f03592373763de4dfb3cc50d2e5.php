<form method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php if($method == 'edit'): ?>
    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="<?php echo e($item->kode ?? ''); ?>">
    </div>
    <?php endif; ?>

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required  value="<?php echo e($item->nama ?? ''); ?>">
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control" name="harga_beli" required  value="<?php echo e($item->harga_beli ?? ''); ?>">
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input type="number" class="form-control" name="laba" required  value="<?php echo e($item->laba ?? ''); ?>">
    </div>

    <div class="form-group">
    <label>Foto Produk</label>
    <input type="file" class="form-control" name="foto" accept="image/*">
    <?php if($method == 'edit' && !empty($item->foto)): ?>
        <small class="text-muted">Foto saat ini: <?php echo e($item->foto); ?></small>
        <div class="mt-2">
            <img src="<?php echo e(asset('storage/' . $item->foto)); ?>" width="100" class="img-thumbnail">
        </div>
    <?php endif; ?>
    </div>

    <?php $selected = $item->supplier ?? ''; ?>
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option <?php if($selected == ''): ?> selected <?php endif; ?> value="">--Pilih--</option>
            <option <?php if($selected == 'Tokopaedi'): ?> selected <?php endif; ?>>Tokopaedi</option>
            <option <?php if($selected == 'Bukulapuk'): ?> selected <?php endif; ?>>Bukulapuk</option>
            <option <?php if($selected == 'TokoBagas'): ?> selected <?php endif; ?>>TokoBagas</option>
            <option <?php if($selected == 'E Commurz'): ?> selected <?php endif; ?>>E Commurz</option>
            <optio <?php if($selected == 'Blublu'): ?> selected <?php endif; ?>>Blublu</option>
        </select>
    </div>

    <?php $selected = $item->jenis ?? ''; ?>
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option <?php if($selected == ''): ?> selected <?php endif; ?> value="">--Pilih--</option>
            <option <?php if($selected == 'Obat'): ?> selected <?php endif; ?>>Obat</option>
            <option <?php if($selected == 'Alkes'): ?> selected <?php endif; ?>>Alkes</option>
            <option <?php if($selected == 'Matkes'): ?> selected <?php endif; ?>>Matkes</option>
            <optio <?php if($selected == 'Umum'): ?> selected <?php endif; ?>>Umum</option>
            <optio <?php if($selected == 'ATK'): ?> selected <?php endif; ?>>ATK</option>
        </select>
    </div>

    <button class="btn btn-primary mt-3">Submit</button>

</form><?php /**PATH D:\xampp\htdocs\medifytest-development\resources\views/master_items/form/form.blade.php ENDPATH**/ ?>