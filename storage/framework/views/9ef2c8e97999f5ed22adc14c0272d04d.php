

<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<div class="container py-5 text-center">

    <h1 class="text-danger mb-5">Admin Dashboard</h1>

    <div class="card p-5 mx-auto" style="max-width: 400px;">

        <h3>Total Fitness Programs</h3>

        <h1 class="text-danger display-2 fw-bold">
            <?php echo e($totalPrograms); ?>

        </h1>

        <p>Available Programs in Super Star Gym</p>

        <a href="<?php echo e(route('programs.index')); ?>" class="btn btn-red mt-3">
            View All Programs
        </a>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\dk-gym\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>