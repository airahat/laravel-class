@extends("../../layouts/master")
@section("title", "Students List")
@section("content")

<div class="container">
<h1>Students</h1>
<div class="row g-3">

    @foreach ($students as $data )
        <div class="col">
            <a href="/student/{{ $data["id"] }}" class="text-decoration-none">
                <div class="card">
                    <div class="card-body">
                        <span class="badge bg-dark">{{ $data["id"] }}</span>
                        <h4>{{ $data["name"] }}</h4>

                    </div>



                </div>


            </a>

        </div>
    
    
    
    
    @endforeach
    
    
</div>

</div>

@endsection