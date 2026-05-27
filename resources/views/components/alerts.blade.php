@if (session('success'))
    <div class="kmp-alert kmp-alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="kmp-alert kmp-alert-danger">{{ session('error') }}</div>
@endif

@if ($errors->any())
    <div class="kmp-alert kmp-alert-danger">
        <strong>Please fix the following:</strong>
        <ul class="kmp-list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
