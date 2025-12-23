@extends('layouts.user')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

<style>
    .detail-wrapper {
        padding-top: 120px;
        background: #fff;
        min-height: 100vh;
    }
    .product-img-box {
        background: #f8f8f8;
        padding: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.5s;
    }
    .product-img-box:hover img {
        transform: scale(1.05);
    }
    .product-img-box img {
        max-width: 100%;
        height: auto;
        transition: 0.8s cubic-bezier(0.19, 1, 0.22, 1);
        filter: drop-shadow(0 20px 30px rgba(0,0,0,0.08));
    }
    .brand-title {
        font-family: 'Bodoni Moda', serif;
        font-size: 3.5rem;
        letter-spacing: -2px;
        line-height: 1;
        margin-bottom: 15px;
    }
    .category-label {
        font-size: 0.7rem;
        letter-spacing: 5px;
        text-transform: uppercase;
        color: #4d3815; /* Gold tone */
        font-weight: 700;
        margin-bottom: 20px;
        display: block;
    }
    .price-text {
        font-family: 'Inter', sans-serif;
        font-weight: 300;
        font-size: 1.4rem;
        margin-bottom: 30px;
    }
    .lux-input-group {
        border: 1px solid #000;
        display: inline-flex;
        margin-right: 15px;
    }
    .lux-btn-qty {
        background: none;
        border: none;
        width: 45px;
        height: 45px;
        font-size: 1.2rem;
        transition: 0.3s;
        cursor: pointer;
    }
    .lux-btn-qty:hover { background: #000; color: #fff; }
    
    .add-cart-btn {
        background: #000;
        color: #fff;
        border: 1px solid #000;
        padding: 0 40px;
        height: 47px;
        text-transform: uppercase;
        letter-spacing: 3px;
        font-size: 0.75rem;
        transition: 0.5s;
        cursor: pointer;
    }
    .add-cart-btn:hover {
        background: transparent;
        color: #000;
        letter-spacing: 5px;
    }
</style>

<div class="detail-wrapper">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            {{-- Image Section --}}
            <div class="col-lg-6" data-aos="fade-right">
                <div class="product-img-box">
                    <img src="{{ asset('img/'.$product->image_path) }}" alt="{{ $product->name }}">
                </div>
            </div>

            {{-- Info Section --}}
            <div class="col-lg-6" data-aos="fade-left">
                <div class="ps-lg-5">
                    <span class="category-label">
                        {{ $product->categories->name ?? 'Exclusive' }}'s Collection
                    </span>
                    
                    <h1 class="brand-title">{{ $product->name }}</h1>
                    
                    <p class="price-text">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                    
                    <p class="text-muted mb-5" style="line-height: 1.8; font-weight: 300; text-align: justify;">
                        {{ $product->description ?? 'Didesain dengan keanggunan budaya lokal yang dipadukan dengan material premium. Sepatu ini bukan sekadar alas kaki, melainkan sebuah pernyataan gaya yang menghargai warisan nenek moyang.' }}
                    </p>

                    {{-- Form Tambah ke Keranjang --}}
                    <form action="{{ route('cartStore') }}" method="POST" class="d-flex align-items-center">
                        @csrf
                        {{-- Laravel otomatis mengambil Auth::id() di controller, tapi dikirim via hidden input juga boleh --}}
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
                        <div class="lux-input-group">
                            <button type="button" class="lux-btn-qty" id="btn-minus">-</button>
                            <input type="text" class="form-control text-center border-0 bg-transparent" 
                                   style="width: 50px; font-weight: 600;" 
                                   id="quantity" name="quantity" value="1" readonly>
                            <button type="button" class="lux-btn-qty" id="btn-plus">+</button>
                        </div>

                        <button type="submit" class="add-cart-btn flex-grow-1 flex-md-grow-0">
                            Add to Shopping Bag
                        </button>
                    </form>

                    <div class="mt-5 pt-4 border-top">
                        <small class="text-muted text-uppercase" style="letter-spacing: 2px; font-size: 0.6rem;">
                            <i class="fa-solid fa-truck-fast me-2"></i> Free delivery on orders over Rp 1.000.000
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({ once: true });

    // Logic Quantity
    const minus = document.querySelector("#btn-minus");
    const plus = document.querySelector("#btn-plus");
    const quantityInput = document.querySelector("#quantity");

    let currentVal = 1;

    minus.addEventListener("click", () => {
        if (currentVal > 1) {
            currentVal--;
            quantityInput.value = currentVal;
        }
    });

    plus.addEventListener("click", () => {
        currentVal++;
        quantityInput.value = currentVal;
    });
</script>
@endsection