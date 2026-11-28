@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif
@if($errors->any() && !isset($hideErrorSummary))
    <div class="alert alert-error">Please check the highlighted fields and try again.</div>
@endif
