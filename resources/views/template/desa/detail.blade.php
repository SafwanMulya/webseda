<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card mt-4">
                <img src="{{ $detail->thumbnail }}" alt="">
                <div class="card-body">
                    <h5 class="card-title"> <a href="{{ $detail->link }}"> {{ $detail->title }}</a></h5>
                    <p class="card-text">
                    {!! $detail->content !!}
                    </p>
                </div>
        </div>
    </div>
</div>
</div>
