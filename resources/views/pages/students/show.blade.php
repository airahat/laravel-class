@extends("../../layouts/master")
@section("title", "Students Details")
@section("content")

<div class="container">
<h1>Student Data</h1>
<div class="row g-3">

    <div class="col">
        <div class="card">
            <div class="card-body">
                <h4>Id:{{ $student["id"] }} </h4>
                <h4>Name:{{ $student["name"] }} </h4>
                <h4>Email:{{ $student["email"] }} </h4>
                <h4>Department:{{ $student["department"] }} </h4>

            </div>
    
    
</div>

</div>

@endsection