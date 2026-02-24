@extends('layouts.app')

@section('title', $category['name'] . ' - MegaShop')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('home') }}">Accueil</a>
    <span>/</span>
    <strong>{{ $category['name'] }}</strong>
</div>

<h1 class="page-title">{{ $category['icon'] }} {{ $category['name'] }}</h1>

<p class="category-description">{{ $category['description'] }}</p>

<div class="products-grid">
    @if(count($products) > 0)
    @foreach($products as $product)
    <div class="product-card">
        <div class="product-image">{{ $product['image'] ?? '📦' }}</div>
        <div class="product-info">
            <div class="product-name">{{ $product['name'] }}</div>
            <div class="product-price">{{ formatPrice($product['price']) }}</div>
            <div class="product-description">{{ $product['description'] }}</div>
            <a href="{{ route('product.show', $product['id']) }}" class="btn">Détails</a>
        </div>
    </div>
    @endforeach
    @else
    <p>Aucun produit disponible dans cette catégorie.</p>
    @endif
</div>
@endsection