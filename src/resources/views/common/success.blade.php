@if (session('status'))
    <div class="alert alert-success alert-dismissable">
        {{ session('status') }}
    </div>
@endif
