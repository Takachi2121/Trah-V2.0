<link rel="stylesheet" href="{{ asset('css/main/type.css') }}">
<section id="type">
    <div class="container mb-5">
        <div class="row d-flex justify-content-center gap-2">
            @php
                $reasons = [
                    [
                        'icon' => 'Home.png',
                        'title' => 'Properti',
                        'description' => 'Langkah Pertama menuju ruang yang penuh makna.',
                        'direct' => 'https://nab.trah.co.id/'
                    ],
                    [
                        'icon' => 'CraneTower.png',
                        'title' => 'Kontruksi',
                        'description' => 'Fondasi kokoh dari setiap visi yang ingin diwujudkan.',
                        'direct' => '',
                    ],
                    [
                        'icon' => 'City.png',
                        'title' => 'Interior',
                        'description' => 'Seni menghadirkan kepribadian dalam setiap sudut ruang.',
                        'direct' => 'https://rumahgue.id/'
                    ]
                ];
            @endphp

            @foreach($reasons as $index => $reason)
                <div class="type-width rounded-4" data-aos="zoom-in" data-aos-delay="{{ $index * 300 }}" data-aos-once="true">
                    <div class="card kartu-type bg-transparent">
                        <div class="card-header text-center">
                            <div class="img-card">
                                <img src="{{ asset('img/vector/' . $reason['icon']) }}" alt="{{ $reason['title'] }} Icon">
                            </div>
                        </div>
                        <div class="card-body text-start ps-0 pe-0">
                            <h4 class="card-title text-white ps-3">{{ $reason['title'] }}</h4>
                            <p class="text-white-50 fw-light ps-3">{{ $reason['description'] }}</p>
                            <a {{  $reason['direct'] ? 'href=' . $reason['direct'] . '' : '' }} target="{{ $reason['direct'] ? '_blank' : '' }}" class="lihat-button ms-3">
                                Lihat Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
