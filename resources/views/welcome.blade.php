{{-- File: resources/views/welcome.blade.php --}}

@extends('layouts.landing')

@section('title', 'Welcome to Navix GPS Tracker')

@section('content')

    <section class="section job-hero-section bg-light pb-10" id="hero">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-6">
                    <div>
                        <h1 class="display-6 fw-semibold text-capitalize lh-base mb-3">Lacak Aset Anda dan Lindungi Apa yang
                            Berharga</h1>
                        <p class="lead text-muted lh-base mb-4">Solusi pelacakan GPS real-time untuk kendaraan, personal, dan
                            aset bisnis Anda. Keamanan dan ketenangan dalam genggaman.</p>
                        <a href="{{ route('register') }}" class="btn btn-primary">Mulai Sekarang <i
                                class="ri-arrow-right-line ms-1 align-bottom"></i></a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="position-relative home-img mt-lg-0 mt-5 text-center">
                        <img src="{{ asset('assets/images/navix1.png') }}" alt="Navix GPS Tracker"
                            class="img-fluid rounded-3 mx-auto" style="max-width: 100%; height: auto; display: block;" />
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
