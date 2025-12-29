<div class="container">
    <div class="row">
        @foreach ($index as $row )

        <div class="col-lg-4">
            <div class="card mt-4">
                <img src="{{ $row->thumbnail }}" alt="">
                <div class="card-body">
                    <h5 class="card-title"> <a href="{{ $row->link }}"> {{ $row->title }}</a></h5>
                    <p class="card-text">
                    {{ $row->short_content }}
                    </p>
                </div>
        </div>
    </div>
        @endforeach

</div>
</div>
