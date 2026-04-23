<?php $__env->startSection('title', 'About Us'); ?>

<?php $__env->startSection('content'); ?>

    <div class="page-hero">
        <div class="container text-center">
            <h1><i class="bi bi-people-fill me-2"></i>Meet the Team</h1>
            <p class="mb-0 opacity-75">The developers behind RecipeHub.</p>
        </div>
    </div>

    <div class="container py-5">

        <!-- Intro -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center">
                <h2 class="section-title mb-3">About RecipeHub</h2>
                <p class="text-muted lh-lg">
                    RecipeHub is a collaborative group project built using <strong>Laravel 11</strong>, MySQL, and Bootstrap 5.
                    Our goal was to create a clean, functional recipe management system that demonstrates proper MVC
                    architecture, CRUD operations, image handling, and form validation — all with a polished UI.
                </p>
            </div>
        </div>

        <!-- Team Cards -->
        <div class="row g-4 justify-content-center mb-5">
            <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="about-card card h-100 p-4 text-center">
                        <div class="about-icon <?php echo e($member['color']); ?>">
                            <?php echo e($member['icon']); ?>

                        </div>
                        <h5 class="fw-bold mb-1" style="font-family:'Playfair Display',serif">
                            <?php echo e($member['name']); ?>

                        </h5>
                        <p class="small fw-semibold mb-2" style="color:var(--brand-primary)">
                            <?php echo e($member['role']); ?>

                        </p>
                        <p class="text-muted small mb-0 lh-lg">
                            <?php echo e($member['bio']); ?>

                        </p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Tech Stack -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-card text-center">
                    <h4 class="section-title mb-4">🛠 Tech Stack</h4>
                    <div class="row g-3">
                        <?php
                            $stack = [
                                ['icon' => '🐘', 'name' => 'PHP 8.2+',      'desc' => 'Server-side language'],
                                ['icon' => '⚡', 'name' => 'Laravel 11',    'desc' => 'Backend framework'],
                                ['icon' => '🗄️', 'name' => 'MySQL',         'desc' => 'Relational database'],
                                ['icon' => '🎨', 'name' => 'Bootstrap 5',   'desc' => 'Frontend UI framework'],
                                ['icon' => '🖼️', 'name' => 'Blade',         'desc' => 'Laravel templating engine'],
                                ['icon' => '📦', 'name' => 'Composer',      'desc' => 'PHP dependency manager'],
                            ];
                        ?>
                        <?php $__currentLoopData = $stack; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-6 col-md-4">
                                <div class="p-3 rounded-3" style="background:var(--bg-soft)">
                                    <div class="fs-2 mb-1"><?php echo e($item['icon']); ?></div>
                                    <div class="fw-semibold" style="color:var(--brand-dark)"><?php echo e($item['name']); ?></div>
                                    <div class="text-muted small"><?php echo e($item['desc']); ?></div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\recipe-app\resources\views/pages/about.blade.php ENDPATH**/ ?>