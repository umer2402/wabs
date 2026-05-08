@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" data-auto-dismiss>
        {{ session('success') }}
        <button class="btn-close" data-bs-dismiss="alert" type="button"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" data-auto-dismiss>
        {{ session('error') }}
        <button class="btn-close" data-bs-dismiss="alert" type="button"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger shadow-sm">
        <div class="fw-semibold mb-2">Please fix the following:</div>
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
