<div class="container">
    <div class="row mt-4">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $detail->title }}</li>
                </ol>
            </nav>
            <div class="container section-title" data-aos="fade-up">
                <span class="description-title">{{ $detail->title }}</span>
                <h2>{{ $detail->title }}</h2>
            </div>
            <span class="">{{ $detail->created }}</span>
            @if ($detail->media)
                <img src="{{ $detail->thumbnail }}" class="img-thumbnail w-100 my-2">
            @endif
            <div class="content">
                {!! $detail->content !!}
                <br><br>
                Bagikan ke:</br>

                {{ $detail->share_to }}
            </div>
        </div>
        <div class="col-lg-4">
            {{ get_element('sidebar') }}
        </div>

    </div>
</div>
