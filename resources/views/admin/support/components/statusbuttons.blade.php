@if ($resolution->case_status_id == 2 )
<button class="btn btn-dark" id="resolveBtn" value="{{ route('user-support.resolve', $resolution->id) }}" role="button">
    Reopen Case
</button>
@else
<button class="btn btn-success" id="resolveBtn" value="{{ route('user-support.resolve', $resolution->id) }}" role="button">
    Resolve Case
</button>
@endif