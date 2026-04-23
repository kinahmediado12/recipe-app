@extends('layouts.app')

@section('title', $recipe->title)

@section('content')

    <div class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2" style="--bs-breadcrumb-divider-color: rgba(255,255,255,.5)">
                    <li class="breadcrumb-item">
                        <a href="{{ route('recipes.index') }}" class="text-white-50 text-decoration-none">
                            All Recipes
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-white">{{ Str::limit($recipe->title, 40) }}</li>
                </ol>
            </nav>
            <h1>{{ $recipe->title }}</h1>
            <p class="mb-0 opacity-75">
                <i class="bi bi-calendar3 me-1"></i>
                Added {{ $recipe->created_at->format('F d, Y') }}
            </p>
        </div>
    </div>

    <div class="container py-5">
        <div class="row g-5">

            <!-- Left: Image + Actions -->
            <div class="col-lg-5">
                @if($recipe->image)
                    <img src="{{ asset('storage/' . $recipe->image) }}"
                         alt="{{ $recipe->title }}"
                         class="show-hero-img w-100 mb-4">
                @else
                    <div class="rounded-4 d-flex align-items-center justify-content-center mb-4"
                         style="height:320px; background: linear-gradient(135deg,#d8f3dc,#b7e4c7); font-size:5rem;">
                        🍲
                    </div>
                @endif

                <!-- Action buttons -->
                <div class="d-flex gap-2">
                    <a href="{{ route('recipes.edit', $recipe) }}"
                       class="btn btn-brand flex-fill py-2">
                        <i class="bi bi-pencil-fill me-1"></i> Edit Recipe
                    </a>
                    <form action="{{ route('recipes.destroy', $recipe) }}"
                          method="POST"
                          onsubmit="return confirm('Permanently delete this recipe?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger py-2 px-3">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </form>
                    <a href="{{ route('recipes.index') }}" class="btn btn-brand-outline py-2 px-3">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </div>
            </div>

            <!-- Right: Recipe details -->
            <div class="col-lg-7">

                <!-- Description -->
                <div class="mb-4">
                    <h4 class="section-title mb-2">
                        <i class="bi bi-info-circle-fill me-2" style="color:var(--brand-accent)"></i>About
                    </h4>
                    <p class="text-muted lh-lg">{{ $recipe->description }}</p>
                </div>

                <hr class="my-4" style="border-color:#d8f3dc">

                <!-- Ingredients -->
                <div class="mb-4">
                    <h4 class="section-title mb-3">
                        <i class="bi bi-basket-fill me-2" style="color:var(--brand-warm)"></i>Ingredients
                    </h4>
                    <ul class="ingredient-list list-unstyled ps-1">
                        @foreach(array_filter(explode("\n", $recipe->ingredients)) as $ingredient)
                            <li class="d-flex align-items-start gap-2">
                                <span class="mt-1" style="color:var(--brand-primary)">✔</span>
                                <span>{{ trim($ingredient) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <hr class="my-4" style="border-color:#d8f3dc">

                <!-- Steps -->
                <div>
                    <h4 class="section-title mb-3">
                        <i class="bi bi-list-ol me-2" style="color:var(--brand-primary)"></i>Instructions
                    </h4>
                    <ol class="steps-list ps-3">
                        @foreach(array_filter(explode("\n", $recipe->steps)) as $step)
                            <li class="mb-2">{{ trim($step) }}</li>
                        @endforeach
                    </ol>
                </div>

            </div>
        </div>
    </div>

@endsection
