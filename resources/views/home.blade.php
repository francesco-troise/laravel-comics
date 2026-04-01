@extends('layouts.default')

@section('jumbotron')
    @include('partials.jumbotron')
@endsection

@section('comics')
    <section class="comics-section bg-dark py-5">
        <div class="container position-relative">

            <div class="current-series-badge bg-primary text-white px-4 py-2 fw-bold text-uppercase position-absolute"
                style="top: -75px; left: 0; z-index: 10;">
                Current Series
            </div>

            <div class="row g-4">

                @php $comics = config('comics'); @endphp

                @foreach ($comics as $comic)
                    <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                        <div class="comic-card h-100">

                            <div class="img-wrapper mb-3" style="aspect-ratio: 1/1; overflow: hidden;">
                                <img src="{{ $comic['thumb'] }}" alt="{{ $comic['series'] }}" class="img-fluid w-100 h-100"
                                    style="object-fit: cover; object-position: top;">
                            </div>


                            <h6 class="text-white text-uppercase small" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                {{ $comic['series'] }}
                            </h6>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <button class="btn btn-primary rounded-0 px-5 fw-bold text-uppercase" style="font-size: 0.8rem;">
                    Load More
                </button>
            </div>
        </div>
    </section>
@endsection
