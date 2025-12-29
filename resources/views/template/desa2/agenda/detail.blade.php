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
              <div class="card shadow border-0 p-3 justify-content-center" data-aos="fade-up">
                         <h3 class="fw-bold p-3 text-center">Layanan</h3>
                        @foreach (query()->index('layanan') as $row)
                            <div class="card border mb-3 shadow-sm justify-content-center" data-aos="fade-up" style="height: 60px">
                            <div class="card-body border-0 d-flex align-items-center gap-3">
                                <!-- Icon -->
                                <a href="{{ $row->link }}" class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:45px;height:45px;">
                                    <i class="bi bi-file-text fs-5"></i>
                                </a>

                                <a href="{{ $row->link }}" class="mb-0 text-info hover-text">
                                    {{ $row->title }}
                                </a>
                            </div>
                        </div>
                        @endforeach
                         <a href="{{ $row->url }}" class="btn btn-info text-white shadow-sm" data-aos="fade-up">Lihat Detail</a>
                    </div>
                    <div class="mt-2">
                        <div class="card border-0 shadow p-3 justify-content-center">
                            <h3 class="fw-bold p-3 text-center">Agenda</h3>
                            @foreach (query()->index('agenda') as $row)
                                <div class="card-border mb-3 mt-2 d-flex align-items-center gap-3">
                                    <a href="{{ $row->link }}" class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:45px;height:45px;">
                                    <i class="bi bi-calendar2-event"></i>
                                </a>
                                <a href="{{ $row->link }}" class="mb-0 text-dark shadow:hover">
                                    {{ $row->title }}
                                </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
        </div>


    </div>
</div>
