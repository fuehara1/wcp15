@if (session('error'))
    <div class="alert alert-danger alert-dismissable">
        {{ session('error') }}
    </div>
@endif