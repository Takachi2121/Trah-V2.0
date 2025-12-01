<link rel="stylesheet" href="{{ asset('css/main/galery.css') }}">

@php
    $count = count($galeri);
@endphp

<section id="gallery">
    <div class="container py-4 mb-5 gallery-back {{ 'gallery-count-' . count($galeri) }}">
        <h3 class="text-white text-center fw-light"><span class="point-text">Galeri</span> Kami</h3>
        <div class="gallery-grid py-4">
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

            @foreach($galeri as $index => $item)
                <div class="gallery-item {{ $galleryItems[$index]['class'] }}" data-aos="zoom-in" data-aos-delay="{{ $index * 150 }}" data-aos-once="true">
                    <img src="{{ asset('img/data/Galeri/Trah/' . $item->gambar) }}">
                    <div class="overlay"></div>
                    <div class="text-content">
                        <h4 class="point-text">{{ Str::limit($item->judul, 30, '...') }}</h4>
                        <p class="text-white m-0">{{ Str::limit($item->deskripsi, 50, '...') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

