<link rel="stylesheet" href="{{ asset('css/main/service.css') }}">

<section id="service">
    <div class="container my-5 py-4 service-back">
        <h3 class="text-white text-center fw-light">
            <span class="point-text">Layanan</span> Kami
        </h3>

        <div class="row mx-2 mt-4 gap-4 justify-content-center">
            @php
                $services = [
                    [
                        'icon' => 'Property.png',
                        'title' => 'Jual Beli Properti',
                        'description' => 'Proses jual beli properti cepat, aman dan terpercaya.'
                    ],
                    [
                        'icon' => 'hammer.png',
                        'title' => 'Jasa Konstruksi',
                        'description' => 'Bangun rumah, ruko, hingga gedung dengan hasil kokoh dan tepat waktu.'
                    ],
                    [
                        'icon' => 'recycle.png',
                        'title' => 'Jasa Renovasi',
                        'description' => 'Renovasi rumah atau bangunan lama jadi baru, rapi, dan fungsional.'
                    ],
                    [
                        'icon' => 'cube.png',
                        'title' => 'Jasa Desain Interior',
                        'description' => 'Desain ruang yang estetis, nyaman dan mencerminkan gaya Anda.'
                    ],
                    [
                        'icon' => 'exterior.png',
                        'title' => 'Jasa Desain Exterior',
                        'description' => 'Tampilan luar bangunan jadi lebih menarik dan berkarakter.'
                    ],
                    [
                        'icon' => 'call.png',
                        'title' => 'Konsultasi Properti',
                        'description' => 'Solusi tepat untuk investasi dan pengelolaan properti Anda.'
                    ],
                ];
            @endphp

            @foreach ($services as $index => $service)
                <div class="col-md-12 d-flex align-items-center rounded-4 p-3 service-card bg-transparent" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}" data-aos-once="true">
                    <div class="img-point flex-shrink-0">
                        <img src="{{ asset('img/vector/' . $service['icon']) }}" alt="Icon" class="img-fluid" style="width: 60px;">
                    </div>
                    <div class="ps-3">
                        <h4 class="text-white text-start ">{!! $service['title'] !!}</h4>
                        <p class="text-white-50 text-start fw-light mb-0">{{ $service['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
