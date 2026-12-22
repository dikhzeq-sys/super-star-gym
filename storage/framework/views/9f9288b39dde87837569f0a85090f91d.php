

<?php $__env->startSection('title', 'Program Details'); ?>

<?php $__env->startSection('content'); ?>

<div class="container py-5">

    <div class="card p-5 mx-auto" style="max-width:600px">

        <h1 class="text-danger mb-4"><?php echo e($program['name']); ?></h1>

        <h5>Category: <?php echo e($program['category']); ?></h5>

        <h5>Training Duration: <?php echo e($program['duration']); ?></h5>

        <h5>Price: $<?php echo e($program['price']); ?></h5>

        <a href="<?php echo e(route('programs.index')); ?>"
           class="btn btn-red mt-4">
            Back to Programs
        </a>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\dk-gym\resources\views/programs/show.blade.php ENDPATH**/ ?>