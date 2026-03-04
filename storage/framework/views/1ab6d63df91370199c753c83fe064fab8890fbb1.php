

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <h4 class="mb-0">Kategori: <?php echo e($category->nama_kategori); ?></h4>
            <a href="<?php echo e(url('/categories')); ?>" class="btn btn-light btn-sm">Kembali ke Daftar</a>
        </div>
        <div class="card-body">
            <p><strong>Kode Kategori:</strong> <?php echo e($category->kode); ?></p>
            <p><strong>Total Barang:</strong> <?php echo e($category->items->count()); ?> Item</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">Daftar Barang dalam Kategori Ini</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Harga Beli</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $category->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td>
                            <?php if($item->foto): ?>
                                <img src="<?php echo e(asset('storage/' . $item->foto)); ?>" width="50" class="img-thumbnail">
                            <?php else: ?>
                                <span class="text-muted small">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($item->kode); ?></td>
                        <td><?php echo e($item->nama); ?></td>
                        <td>Rp <?php echo e(number_format($item->harga_beli, 0, ',', '.')); ?></td>
                        <td>
                            <a href="<?php echo e(url('master-items/view/'.$item->kode)); ?>" class="btn btn-info btn-sm">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada barang yang terdaftar di kategori ini.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary mr-2">Filter</button>
                
                <a href="<?php echo e(url('/categories/export-pdf?' . http_build_query(request()->all()))); ?>" class="btn btn-danger mr-2">
                    <i class="fa fa-file-pdf"></i> Cetak PDF
                </a>
                
                <a href="<?php echo e(url('/categories')); ?>" class="btn btn-outline-secondary">Reset</a>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\medifytest-development\resources\views/categories/single.blade.php ENDPATH**/ ?>