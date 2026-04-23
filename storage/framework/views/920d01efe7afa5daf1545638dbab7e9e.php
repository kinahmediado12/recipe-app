<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo $__env->yieldContent('title', 'Recipe Manager'); ?> — 🍽️ RecipeHub</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-primary: #2d6a4f;
            --brand-accent:  #74c69d;
            --brand-dark:    #1b4332;
            --brand-light:   #d8f3dc;
            --brand-warm:    #f4a261;
            --text-main:     #212529;
            --text-muted:    #6c757d;
            --bg-soft:       #f8fdf9;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--bg-soft);
            color: var(--text-main);
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: var(--brand-dark) !important;
            letter-spacing: -.5px;
        }
        .navbar-brand span { color: var(--brand-primary); }
        .navbar { background: #fff; box-shadow: 0 2px 12px rgba(0,0,0,.07); }
        .nav-link {
            font-weight: 500;
            color: var(--text-main) !important;
            transition: color .2s;
        }
        .nav-link:hover, .nav-link.active { color: var(--brand-primary) !important; }
        .btn-nav-cta {
            background: var(--brand-primary);
            color: #fff !important;
            border-radius: 50px;
            padding: 6px 18px !important;
            font-weight: 500;
            transition: background .2s, transform .15s;
        }
        .btn-nav-cta:hover {
            background: var(--brand-dark);
            transform: translateY(-1px);
        }

        /* ── Hero strip ── */
        .page-hero {
            background: linear-gradient(135deg, var(--brand-dark) 0%, var(--brand-primary) 100%);
            color: #fff;
            padding: 48px 0 40px;
        }
        .page-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.4rem;
            font-weight: 700;
        }
        .page-hero p { opacity: .85; font-size: 1.05rem; }

        /* ── Cards ── */
        .recipe-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,.07);
            transition: transform .25s, box-shadow .25s;
            background: #fff;
            height: 100%;
        }
        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 32px rgba(45,106,79,.15);
        }
        .recipe-card .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .recipe-card .card-img-placeholder {
            height: 200px;
            background: linear-gradient(135deg, var(--brand-light) 0%, #b7e4c7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
        }
        .recipe-card .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem;
            font-weight: 600;
        }
        .recipe-card .card-body { padding: 1.25rem 1.4rem; }

        /* ── Buttons ── */
        .btn-brand {
            background: var(--brand-primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            transition: background .2s, transform .15s;
        }
        .btn-brand:hover { background: var(--brand-dark); color: #fff; transform: translateY(-1px); }
        .btn-brand-outline {
            border: 2px solid var(--brand-primary);
            color: var(--brand-primary);
            border-radius: 8px;
            font-weight: 500;
            background: transparent;
            transition: all .2s;
        }
        .btn-brand-outline:hover {
            background: var(--brand-primary);
            color: #fff;
        }

        /* ── Forms ── */
        .form-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 24px rgba(0,0,0,.08);
            padding: 2.5rem;
        }
        .form-label { font-weight: 500; color: var(--brand-dark); }
        .form-control, .form-select {
            border-radius: 10px;
            border: 1.5px solid #d1e7dd;
            padding: .65rem 1rem;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(45,106,79,.12);
        }
        textarea.form-control { resize: vertical; min-height: 110px; }

        /* ── Alerts ── */
        .alert-success {
            background: var(--brand-light);
            border: 1.5px solid var(--brand-accent);
            color: var(--brand-dark);
            border-radius: 12px;
        }
        .alert-danger {
            border-radius: 12px;
        }

        /* ── Section heading ── */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--brand-dark);
        }

        /* ── Image preview ── */
        #imagePreview {
            max-height: 200px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px dashed var(--brand-accent);
            padding: 4px;
        }

        /* ── Badge tag ── */
        .badge-recipe {
            background: var(--brand-light);
            color: var(--brand-dark);
            font-weight: 500;
            border-radius: 50px;
            font-size: .78rem;
            padding: 4px 12px;
        }

        /* ── Show page ── */
        .show-hero-img {
            width: 100%;
            max-height: 420px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,.12);
        }
        .ingredient-list li, .steps-list li {
            padding: .45rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .ingredient-list li:last-child,
        .steps-list li:last-child { border-bottom: none; }

        /* ── Footer ── */
        footer {
            background: var(--brand-dark);
            color: rgba(255,255,255,.7);
            padding: 28px 0;
            margin-top: 80px;
            font-size: .9rem;
        }
        footer a { color: var(--brand-accent); text-decoration: none; }
        footer a:hover { color: #fff; }

        /* ── About cards ── */
        .about-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,.07);
            transition: transform .2s;
            background: #fff;
        }
        .about-card:hover { transform: translateY(-4px); }
        .about-icon {
            font-size: 3rem;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }
        .about-icon.primary { background: #d8f3dc; }
        .about-icon.success { background: #d4edda; }
        .about-icon.warning { background: #fff3cd; }
        .about-icon.info    { background: #d1ecf1; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

    <!-- ── Navigation ── -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('recipes.index')); ?>">
                🍽️ Recipe<span>Hub</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('recipes.index') ? 'active' : ''); ?>"
                           href="<?php echo e(route('recipes.index')); ?>">
                            <i class="bi bi-grid-fill me-1"></i> All Recipes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('about') ? 'active' : ''); ?>"
                           href="<?php echo e(route('about')); ?>">
                            <i class="bi bi-people-fill me-1"></i> About Us
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link btn-nav-cta" href="<?php echo e(route('recipes.create')); ?>">
                            <i class="bi bi-plus-circle me-1"></i> Add Recipe
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ── Flash Messages ── -->
    <?php if(session('success')): ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <span><?php echo e(session('success')); ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <!-- ── Main Content ── -->
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- ── Footer ── -->
    <footer>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <strong class="text-white">🍽️ RecipeHub</strong> &mdash;
                    A simple recipe management app built with Laravel 11.
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <a href="<?php echo e(route('about')); ?>">About Us</a> &bull;
                    <a href="<?php echo e(route('recipes.create')); ?>">Add Recipe</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\recipe-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>