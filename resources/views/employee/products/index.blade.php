@extends('layouts.employee')
@section('title', 'Products')
@section('subtitle', 'Browse available products')

@section('content')
<div class="row g-3">
    @forelse($products as $product)
    <div class="col-md-4">
        <div class="crm-card" style="height:100%">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px">
                <div style="width:44px;height:44px;background:linear-gradient(135deg,#43e97b,#38f9d7);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px">
                    📦
                </div>
                <span class="badge-{{ $product->status }}">{{ ucfirst($product->status) }}</span>
            </div>
            <div style="font-weight:600;font-size:15px;margin-bottom:4px">{{ $product->name }}</div>
            <div style="font-size:12px;color:var(--text-muted);margin-bottom:12px">
                {{ $product->description ?? 'No description' }}
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center">
                <div>
                    <span style="background:rgba(56,249,215,0.15);color:var(--accent2);padding:3px 8px;border-radius:20px;font-size:11px">
                        {{ $product->category->name ?? '—' }}
                    </span>
                </div>
                <div style="font-family:'Syne',sans-serif;font-weight:800;color:var(--accent)">
                    {{ number_format($product->price, 2) }} MAD
                </div>
            </div>
            <div style="margin-top:10px;font-size:12px;color:var(--text-muted)">
                Stock: <span style="color:{{ $product->stock > 10 ? 'var(--accent)' : ($product->stock > 0 ? '#ffc107' : '#ff6584') }}">
                    {{ $product->stock }} units
                </span>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="crm-card" style="text-align:center;padding:60px;color:var(--text-muted)">
            <i class="fas fa-box" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
            No products available.
        </div>
    </div>
    @endforelse
</div>
@endsection