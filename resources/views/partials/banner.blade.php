<section class="shop-banner py-5" style="background-color: #0282f9;">
    <div class="container">
        <div class="row justify-content-center align-items-center g-4">

            @php
                $links = [
                    ['text' => 'Digital Comics', 'img' => 'buy-comics-digital-comics.png'],
                    ['text' => 'DC Merchandise', 'img' => 'buy-comics-merchandise.png'],
                    ['text' => 'Subscription', 'img' => 'buy-comics-subscriptions.png'],
                    ['text' => 'Comic Shop Locator', 'img' => 'buy-comics-shop-locator.png'],
                    ['text' => 'DC Power Visa', 'img' => 'buy-dc-power-visa.svg'],
                ];
            @endphp

            @foreach ($links as $link)
                <div class="col-auto d-flex align-items-center">
                    <div class="item d-flex align-items-center">
                        <img src="{{ Vite::asset('resources/img/' . $link['img']) }}" alt="{{ $link['text'] }}"
                            style="width: 50px; height: 55px; object-fit: contain;" class="img-fluid">

                        <a href="#" class="text-white text-uppercase text-decoration-none ms-3"
                            style="font-size: 0.85rem; letter-spacing: -0.5px;">
                            {{ $link['text'] }}
                        </a>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>
