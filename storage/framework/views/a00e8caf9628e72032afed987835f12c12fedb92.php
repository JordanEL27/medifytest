

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Kategori</h3>
        <a href="<?php echo e(url('/categories/new')); ?>" class="btn btn-primary btn-sm">Tambah Kategori</a>
    </div>

<div class="card mb-4">
        <div class="card-body">
            <form action="<?php echo e(url('/categories')); ?>" method="GET">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Kode Kategori</label>
                            <input type="text" name="kode" class="form-control" placeholder="Contoh: KTG01" value="<?php echo e(request('kode')); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Nama Kategori</label>
                            <input type="text" name="nama" class="form-control" placeholder="Cari nama..." value="<?php echo e(request('nama')); ?>">
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fa fa-search"></i> Filter
                        </button>
                        <a href="<?php echo e(url('/categories')); ?>" class="btn btn-danger">
                            <i class="fa fa-sync"></i> Reset
                        </a>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-2">Filter</button>
                        
                        <a href="<?php echo e(url('/categories/export-pdf?' . http_build_query(request()->all()))); ?>" class="btn btn-danger mr-2">
                            <i class="fa fa-file-pdf"></i> Cetak PDF
                        </a>
                        
                        <a href="<?php echo e(url('/categories')); ?>" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th>
                        <th>Kode</th>
                        <th>Nama Kategori</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($cat->id); ?></td>
                        <td><span class="badge badge-dark" style="background: #333; color: #fff; padding: 5px 10px;"><?php echo e($cat->kode); ?></span></td>
                        <td><?php echo e($cat->nama_kategori); ?></td> <td class="text-center">
                            <a href="<?php echo e(url('/categories/'.$cat->id)); ?>" class="btn btn-info btn-sm">View Items</a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Data kategori tidak ditemukan.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\medifytest-development\resources\views/categories/index.blade.php ENDPATH**/ ?>