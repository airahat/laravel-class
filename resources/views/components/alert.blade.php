<div class="alert alert-dismissible alert-{{ $type?? "primary" }}" role="alert"> 
    {{ $slot }}
    <button type="button" class="btn btn-close" data-bs-dismiss="alert"></button>
</div>