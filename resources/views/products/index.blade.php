@extends('layouts.app')

@section('title', 'Products - Online Store')

@section('header', 'List of Products')

@section('content')

    <div class="row g-4">

        @foreach ($products as $product)

            <div class="col-md-3 col-sm-6">

                <div class="card h-100 shadow-sm">

                    <img
                        src="{{ $product['image'] }}"
                        class="card-img-top"
                        alt="{{ $product['name'] }}"
                    >

                    <div class="card-body text-center">

                        <h5 class="card-title">
                            {{ $product['name'] }}
                        </h5>

                        <p class="card-text">
                            ${{ number_format($product['price'], 2) }}
                        </p>

                        <button class="btn btn-success" disabled>
                            View Product
                        </button>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

@endsection