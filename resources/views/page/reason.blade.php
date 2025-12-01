<link rel="stylesheet" href="{{ asset('css/main/reason.css') }}">

<section id="reason">
    <div class="container py-4 my-5 reason-back">
        <h3 class="text-white text-center fw-light">Kenapa Harus<span class="point-text"> Memilih Kita?</span></h3>
        <div class="row d-flex justify-content-center gap-2 py-4">
            @php
                $reasons = [
                    [
                        'icon' => 'Maps.png',
                        'title' => 'Akses yang mudah',
                        'description' => 'Hunian baru yang nyaman dan tenang, dengan akses mudah ke jalan tol dan pusat kota.'
                    ],
                    [
                        'icon' => 'Tree.png',
                        'title' => 'Kawasan Hijau',
                        'description' => 'Hidup nyaman di lingkungan hijau yang dirancang lengkap dengan fasilitas modern.'
                    ],
                    [
                        'icon' => 'Building.png',
                        'title' => 'Desain Visioner',
                        'description' => 'Hasil kolaborasi arsitek berpengalaman untuk menciptakan hunian modern yang nyaman dan maksimal.'
                    ]
                ];
            @endphp

            @foreach($reasons as $index => $reason)
                <div class="kartu-width d-flex flex-wrap rounded-4" data-aos="zoom-in" data-aos-delay="{{ $index * 300 }}" data-aos-once="true">
                    <div class="card kartu-reason bg-transparent">
                        <div class="card-header text-center">
                            <div class="img-card">
                                <img src="{{ asset('img/vector/' . $reason['icon']) }}" alt="{{ $reason['title'] }} Icon">
                            </div>
                        </div>
                        <div class="card-body text-start p-0 ps-3">
                            <h4 class="card-title text-white">{{ $reason['title'] }}</h4>
                            <p class="text-white-50 fw-light">{{ $reason['description'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

