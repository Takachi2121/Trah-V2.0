@extends('layouts.main')

@section('content')

<link rel="stylesheet" href="{{ asset('css/main/home.css') }}">
<section id="home" class="position-relative">
    <!-- Video sebagai background -->
    <video autoplay muted loop playsinline class="background-video">
        <source src="{{ asset('video/background.mp4') }}" type="video/mp4" />
    </video>

    {{-- <div class="overlay"></div> --}}

    <!-- Konten Teks -->
    <div class="container content-wrapper p-0">
        <div class="row justify-content-center text-center text-wrapper m-5">
            <div class="col-sm-12 col-md-12 mt-lg-5">
                <h1 class="text-white fw-semibold pb-2 headline-animated">
                    Kami Mengembangkan Inovasi<br>
                    <span class="fade-static">Untuk</span>
                    <span class="point-text rotating-text-wrapper">
                        <span class="rotating-text">Keluarga</span>
                    </span>
                    <span class="fade-static">Anda.</span>
                </h1>
                <p class="text-center text-white-50 fs-5 fw-light">Properti dengan desain menawan ini menawarkan <span class="point-text"> hunian mewah</span> yang pastinya<br>akan memikat siapa pun, bahkan <span class="point-text">pembeli paling selektif</span> sekalipun.</p>
                <p class="text-center text-white-50 fs-5 fw-light">(Pada saat itu saya sedang membantu <span class="point-text"> Trah Propertindo</span> untuk membuatkan sebuah website <span class="point-text">Company Profile)</span>.</p>
                <p class="text-center text-white-50 fs-5 fw-light">(Nomor yang tertera adalah nomor seseorang yang saya bantu.)</p>
                <div class="cta-wrapper mt-1">
                    <a href="https://api.whatsapp.com/send?phone=62895359048761&text=Halo%20kak,%20saya%20mau%20tanya..." target="_blank" class="text-white text-decoration-none align-items-center build-now fs-5 mt-5">
                        Hubungi Kami <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <a href="https://api.whatsapp.com/send?phone=62895359048761&text=Halo%20kak,%20saya%20mau%20tanya..." target="_blank" class="whatsapp-icon text-decoration-none d-none d-md-flex align-items-center">
        <img src="{{ asset('img/vector/whatsapp.png') }}">
        <span class="whatsapp-text ms-2">Chat Sekarang</span>
    </a>

    @include('page.about')

    @include('page.type')

    @include('page.gallery')

    {{-- @include('page.reason') --}}

    @include('page.service')

    @include('page.contact')

    @include('components.footer')
</section>

@endsection
