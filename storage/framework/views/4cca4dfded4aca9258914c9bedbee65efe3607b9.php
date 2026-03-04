<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="<?php echo e(url('master-items')); ?>" class="btn btn-secondary">Kembali ke Daftar Item</a>
            </div>
            <div class="card">

                <?php if($method == 'new'): ?>
                <div class="card-header">Buat Master Item Baru</div>
                <?php else: ?>
                <div class="card-header">Edit Master Item</div>
                <?php endif; ?>

                <div class="card-body">
                    <?php echo $__env->make('master_items.form.form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>

                <div class="form-group mt-3">
                    <label>Pilih Kategori Barang</label>
                    <select name="categories[]" class="form-control" multiple>
                        <?php $__currentLoopData = $all_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cat->id); ?>" 
                                <?php if(isset($item->categories) && $item->categories->contains($cat->id)): ?> selected <?php endif; ?>>
                                <?php echo e($cat->nama_kategori); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <small class="text-secondary">Gunakan Ctrl + Klik untuk memilih banyak kategori.</small>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('js'); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\medifytest-development\resources\views/master_items/form/index.blade.php ENDPATH**/ ?>