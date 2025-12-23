@extends('layouts.user')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
    .order-history-wrapper {
        padding-top: 120px;
        background: #fff;
        min-height: 100vh;
    }
    .page-title {
        font-family: 'Bodoni Moda', serif;
        font-size: 2.8rem;
        margin-bottom: 40px;
        letter-spacing: -1px;
    }
    .lux-table {
        border: none;
    }
    .lux-table thead {
        background: #000;
        color: #fff;
    }
    .lux-table th {
        font-family: 'Inter', sans-serif;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 20px;
        border: none;
    }
    .lux-table tbody tr {
        border-bottom: 1px solid #eee;
        transition: 0.3s;
    }
    .lux-table tbody tr:hover {
        background-color: #fcfcfc;
    }
    .lux-table td {
        padding: 25px 20px;
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        color: #333;
    }
    .status-badge {
        font-size: 0.65rem;
        letter-spacing: 1px;
        font-weight: 700;
        padding: 8px 15px;
        border-radius: 0; /* Boxy look */
        text-transform: uppercase;
        display: inline-block;
        min-width: 100px;
    }
    .price-tag {
        font-weight: 600;
        color: #000;
    }
    .order-ref {
        letter-spacing: 1px;
        font-size: 0.85rem;
    }
</style>

<div class="order-history-wrapper">
    <div class="container py-4">
        <div class="row mb-5">
            <div class="col-12 text-center text-lg-start">
                <h3 class="page-title">Your Orders</h3>
                <p class="text-muted">Pantau status pengiriman koleksi Sapatu Urang milik Anda.</p>
            </div>
        </div>
        
        <div class="shadow-sm border rounded-0 overflow-auto">
            <table class="table lux-table text-center mb-0">
                <thead>
                    <tr>
                        <th scope="col">Order Reference</th>
                        <th scope="col">Total Price</th>
                        <th scope="col">Shipment Address</th>
                        <th scope="col">Delivery Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                    <tr class="align-middle">
                        <td>
                            <div class="d-flex align-items-center justify-content-center">
                                <img src="{{ asset('img/unnamed-removebg-preview.png') }}" width="40px" class="me-3 d-none d-md-block" alt="logo">
                                <span class="fw-bold order-ref">#ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        </td>
                        <td class="price-tag">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                        <td class="text-muted" style="max-width: 250px;">
                            <small>{{ $order->address }}</small>
                        </td>
                        <td>
                            @php
                                // Menyesuaikan dengan status 'P' yang kita set di CartController
                                switch($order->status) {
                                    case 'P':
                                        $label = 'Pending';
                                        $class = 'bg-warning text-dark';
                                        break;
                                    case 'S':
                                        $label = 'Success';
                                        $class = 'bg-success text-white';
                                        break;
                                    case 'C':
                                        $label = 'Cancelled';
                                        $class = 'bg-danger text-white';
                                        break;
                                    default:
                                        $label = 'Processing';
                                        $class = 'bg-dark text-white';
                                }
                            @endphp
                            
                            <span class="status-badge {{ $class }}">
                                {{ $label }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-5">
                            <div class="text-center py-5">
                                <i class="fa-solid fa-box-open fs-1 text-light mb-3"></i>
                                <p class="text-muted italic">You haven't made any transactions yet.</p>
                                <a href="{{ route('home') }}" class="btn btn-dark btn-sm rounded-0 px-4 mt-2">START SHOPPING</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5 text-center">
            <small class="text-muted">Butuh bantuan terkait pesanan? <a href="#" class="text-dark border-bottom text-decoration-none">Hubungi Concierge Kami</a></small>
        </div>
    </div>
</div>
@endsection