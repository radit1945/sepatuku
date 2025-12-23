@extends('layouts.user')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,wght@0,400;0,700;1,400&family=Playfair+Display:ital,wght@0,400;1,400&family=Inter:wght@200;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

<style>
    :root {
        --gold: #4d3815ff;
        --deep-black: #0a0a0a;
        --soft-white: #ffffff;
        --luxury-gray: #f2f2f2;
    }

    body {
        background-color: var(--soft-white);
        font-family: 'Inter', sans-serif;
        color: var(--deep-black);
        overflow-x: hidden;
    }

    /* --- Preloader --- */
    #loader {
        position: fixed;
        width: 100%; height: 100vh;
        background: #fff; z-index: 9999;
        display: flex; align-items: center; justify-content: center;
        transition: opacity 1s ease;
    }

    .loader-text {
        font-family: 'Bodoni Moda', serif;
        font-size: 1.5rem;
        letter-spacing: 10px;
        text-transform: uppercase;
        animation: pulse 2s infinite;
    }

    @keyframes pulse { 0%, 100% { opacity: 0.2; } 50% { opacity: 1; } }

    /* --- Hero Section --- */
    .hero-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        background: #fff;
        padding: 100px 5% 50px 5%;
    }

    .hero-content { z-index: 2; }

    .hero-title {
        font-family: 'Bodoni Moda', serif;
        font-size: clamp(3rem, 10vw, 6rem);
        line-height: 0.9;
        font-weight: 700;
        letter-spacing: -2px;
        margin-bottom: 2rem;
    }

    .hero-title span {
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-weight: 400;
        font-size: 0.5em;
        display: block;
        color: var(--gold);
        letter-spacing: 0;
    }

    .hero-image-box {
        position: relative;
        text-align: right;
    }

    .floating-main {
        width: 100%;
        max-width: 550px;
        filter: drop-shadow(0 30px 50px rgba(0,0,0,0.1));
        animation: luxFloat 6s ease-in-out infinite;
    }

    @keyframes luxFloat {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(2deg); }
    }

    /* --- Luxury Buttons --- */
    .lux-btn {
        text-decoration: none;
        color: var(--deep-black);
        font-size: 0.7rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        padding: 15px 35px;
        border: 1px solid var(--deep-black);
        transition: 0.4s;
        display: inline-block;
        background: transparent;
        font-weight: 600;
    }

    .lux-btn:hover {
        background: var(--deep-black);
        color: #fff;
        letter-spacing: 5px;
    }

    .search-input {
        border: none;
        border-bottom: 1px solid #ccc;
        border-radius: 0;
        padding: 10px 0;
        font-size: 0.9rem;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .search-input:focus {
        box-shadow: none;
        border-color: var(--gold);
    }

    /* --- Product Grid --- */
    .product-container { padding: 80px 0; }

    .product-card {
        border: none;
        margin-bottom: 40px;
        transition: 0.4s;
    }

    .product-img-wrapper {
        background: var(--luxury-gray);
        aspect-ratio: 1/1;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .product-img-wrapper img {
        width: 80%;
        height: auto;
        transition: 1s cubic-bezier(0.19, 1, 0.22, 1);
    }

    .product-card:hover img {
        transform: scale(1.15) rotate(-5deg);
    }

    .prod-meta {
        font-size: 0.6rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 8px;
        font-weight: 700;
    }

    .prod-name {
        font-family: 'Bodoni Moda', serif;
        font-size: 1.2rem;
        margin-bottom: 5px;
    }

    .prod-price {
        font-weight: 400;
        font-size: 0.9rem;
        color: #666;
    }
</style>

<div id="loader">
    <div class="loader-text">Sapatu Urang</div>
</div>

{{-- Hero Section --}}
<section class="hero-wrapper">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 hero-content" data-aos="fade-right" data-aos-duration="1000">
                <h1 class="hero-title">
                    <span>The Art of</span>
                    Sapatu Urang
                </h1>
                <p class="mb-5 text-muted" style="max-width: 400px; line-height: 1.8; font-weight: 300;">
                    Menawarkan produk terbaik untuk fashion, didesain dengan penuh makna atas kekentalan budaya lokal daerah di Indonesia.
                </p>
                
                <div class="d-flex flex-wrap gap-2">
                    <a href="#products" class="lux-btn">Shop Now</a>
                    
                    <a href="{{ route('home', ['category_id' => 1]) }}" class="btn btn-outline-dark px-3 py-2 text-uppercase" style="font-size: 0.7rem; border-radius:0;">Men <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    <a href="{{ route('home', ['category_id' => 2]) }}" class="btn btn-outline-dark px-3 py-2 text-uppercase" style="font-size: 0.7rem; border-radius:0;">Women <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    <a href="{{ route('home', ['category_id' => 3]) }}" class="btn btn-outline-dark px-3 py-2 text-uppercase" style="font-size: 0.7rem; border-radius:0;">Kids <i class="fa-solid fa-arrow-right ms-1"></i></a>
                </div>
            </div>
            <div class="col-lg-7 hero-image-box text-center" data-aos="fade-left" data-aos-duration="1200">
                <img src="{{ asset('img/sendalsepatu_tradisional.png') }}" class="floating-main" alt="Hero Piece">
            </div>
        </div>
    </div>
</section>

{{-- Search & Product Section --}}
<section class="product-container" id="products">
    <div class="container">
        
        <div class="row justify-content-center mb-5 pb-4">
            <div class="col-md-6 text-center" data-aos="fade-up">
                <form action="{{ route('home') }}" method="GET" class="d-flex gap-2">
                    @if(request('category_id'))
                        <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                    @endif
                    <input type="text" name="search" class="form-control search-input" placeholder="Search our collection..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-dark btn-sm px-4" style="border-radius:0;">FIND</button>
                </form>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12 text-center" data-aos="fade-up">
                <h2 style="font-family: 'Bodoni Moda', serif; font-size: 2.5rem; text-transform: uppercase; letter-spacing: 2px;">
                    @if(request('category_id') == 1) 
                        Men Collection
                    @elseif(request('category_id') == 2) 
                        Women Collection
                    @elseif(request('category_id') == 3) 
                        Kids Collection
                    @elseif(request('search')) 
                        Search Results
                    @else 
                        Our Masterpiece
                    @endif
                </h2>
                <div style="width: 60px; height: 2px; background: var(--gold); margin: 20px auto;"></div>
            </div>
        </div>

        <div class="row g-4">
            @forelse ($products as $product)
            <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                <a href="{{ route('detail', $product->id) }}" class="text-decoration-none text-dark product-card d-block">
                    <div class="product-img-wrapper">
                        <img src="{{ asset('img/'.$product->image_path) }}" alt="{{ $product->name }}">
                    </div>
                    <div class="text-center">
                        <div class="prod-meta">
                            {{-- DIPERBAIKI: Menggunakan 'category' (Tanpa S) --}}
                            {{ $product->category->name ?? 'Collection' }}
                        </div>
                        <h3 class="prod-name">{{ $product->name }}</h3>
                        <p class="prod-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted italic">No products found.</p>
                <a href="{{ route('home') }}" class="text-dark fw-bold">View All Collection</a>
            </div>
            @endforelse
        </div>
    </div>
</section>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({ once: true });

    window.addEventListener('load', () => {
        const loader = document.getElementById('loader');
        setTimeout(() => {
            loader.style.opacity = '0';
            setTimeout(() => { loader.style.display = 'none'; }, 1000);
        }, 1000);
    });
</script>
@endsection