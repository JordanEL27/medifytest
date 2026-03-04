<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="<?php echo e(url('master-items')); ?>" class="btn btn-secondary">Kembali ke Daftar Item</a>
            </div>
            <div class="card">
                <div class="card-header">Master Item</div>

                <div class="card-body">
                    <table>
                        <tr>
                            <th>Nama</th>
                            <td>:</td>
                            <td><?php echo e($data->nama); ?></td>
                        </tr>
                        <tr>
                            <th>Harga Beli</th>
                            <td>:</td>
                            <td><?php echo e($data->harga_beli); ?></td>
                        </tr>
                        <tr>
                            <th>Laba</th>
                            <td>:</td>
                            <td><?php echo e($data->laba); ?></td>
                        </tr>
                        <tr>
                            <th>Harga Jual</th>
                            <td>:</td>
                            <td><?php echo e($data->harga_beli + $data->harga_beli * $data->laba / 100); ?></td>
                        </tr>
                        <tr>
                            <th>Supplier</th>
                            <td>:</td>
                            <td><?php echo e($data->supplier); ?></td>
                        </tr>
                        <tr>
                            <th>Jenis</th>
                            <td>:</td>
                            <td><?php echo e($data->jenis); ?></td>
                        </tr>
                    </table>
                    <div class="row">
                        <div class="col-md-4">
                            <label>Foto Produk</label>
                                <div class="mt-2">
                                    <?php if($data->foto): ?>
                                        <img src="<?php echo e(asset('storage/' . $data->foto)); ?>" alt="Foto <?php echo e($data->nama); ?>" class="img-fluid img-thumbnail" style="max-width: 300px;">
                                    <?php else: ?>
                                        <img src="<?php echo e(asset('images/no-image.png')); ?>" alt="No Image" class="img-fluid img-thumbnail" style="max-width: 300px;">
                                        <p class="text-muted mt-1">Tidak ada foto tersedia.</p>
                                    <?php endif; ?>
                                </div>
                        </div>
                        <div class="col-md-8">
                                <h3><?php echo e($data->nama); ?></h3>
                                <p>Kode: <?php echo e($data->kode); ?></p>
                        </div>
                    </div>
                    <a class="btn btn-info" href="<?php echo e(url('master-items/form/edit')); ?>/<?php echo e($data->id); ?>">Edit</a>
                    <a class="btn btn-danger" href="<?php echo e(url('master-items/delete')); ?>/<?php echo e($data->id); ?>" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('js'); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\medifytest-development\resources\views/master_items/single/index.blade.php ENDPATH**/ ?>