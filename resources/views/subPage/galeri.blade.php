@extends('layouts.main')

@section('content')
<link rel="stylesheet" href="{{ asset('css/gallery.css') }}">

<section id="gallery" class="position-relative">
    <!-- Video sebagai background -->
    <video autoplay muted loop playsinline class="background-video">
        <source src="{{ asset('video/background.mp4') }}" type="video/mp4" />
    </video>

    <div class="row">
        <div class="col-md-12">
            <h3 class="text-white text-center fw-light">
                <span class="point-text">Galeri</span> Kami
            </h3>
        </div>
    </div>

    <div class="container py-4 mb-5 gallery-back">
        @php
            $galleryItems = [
                ['class' => 'img-a'],
                ['class' => 'img-b'],
                ['class' => 'img-c'],
                ['class' => 'img-d'],
                ['class' => 'img-e'],
                ['class' => 'img-f'],
                ['class' => 'img-g'],
            ];
        @endphp

        @foreach($data as $index => $item)
            @php
                $fullDesc = $item->deskripsi;
            @endphp

            <div class="gallery-item"
                data-aos="zoom-in"
                data-aos-delay="{{ $index * 150 }}"
                data-aos-once="true"
                data-title="{{ $item->judul }}"
                data-desc="{{ $fullDesc }}">

                <img src="{{ asset('img/data/Galeri/Trah/' . $item->gambar) }}" loading="lazy" class="object-fit-cover">
                <div class="overlay"></div>
                <div class="text-content">
                    <h4 class="point-text">{{ Str::limit($item->judul, 30, '...') }}</h4>
                    <p class="text-white m-0">{{ Str::limit($fullDesc, 30, '...') }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Popup Preview -->
    <div class="image-popup" id="imagePopup">
        <div class="popup-content">
            <span class="popup-close">&times;</span>
            <img src="" alt="Preview Image" class="object-fit-contain">
            <div class="popup-details">
                <h4 class="popup-title"></h4>
                <p class="popup-desc"></p>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const items = document.querySelectorAll('.gallery-item');
    const popup = document.getElementById('imagePopup');
    const popupImg = popup.querySelector('img');
    const popupTitle = popup.querySelector('.popup-title');
    const popupDesc = popup.querySelector('.popup-desc');
    const popupClose = popup.querySelector('.popup-close');

    items.forEach(item => {
        item.addEventListener('click', () => {
            popupImg.src = item.querySelector('img').getAttribute('src');
            popupTitle.innerText = item.dataset.title;
            popupDesc.innerText = item.dataset.desc;
            popup.classList.add('active');
        });
    });

    popupClose.addEventListener('click', () => popup.classList.remove('active'));
    popup.addEventListener('click', (e) => {
        if (e.target === popup) popup.classList.remove('active');
    });
});
</script>
@endsection
