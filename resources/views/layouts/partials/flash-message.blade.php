@if ($message = Session::get('success'))
<div class="alert alert-success alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong><span class="text text-success"><i class="icon-copy fa fa-check-circle" aria-hidden="true"></i></span> {{ $message }}</strong>
</div>
@endif

@if ($message = Session::get('error'))
<div class="alert alert-danger alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong><span class="text text-danger"><i class="icon-copy fa fa-minus-circle" aria-hidden="true"></i></span>{{ $message }}</strong>

</div>
@endif

@if ($message = Session::get('warning'))
<div class="alert alert-warning alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong><span class="text text-warning"><i class="icon-copy fa fa-exclamation-circle" aria-hidden="true"></i></span> {{ $message }}</strong>
</div>
@endif

@if ($message = Session::get('info'))
<div class="alert alert-info alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong><span class="text text-info"><i class="icon-copy fa fa-info-circle" aria-hidden="true"></i></span> {{ $message }}</strong>

</div>
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <button type="button" class="close" data-dismiss="alert">×</button>
    Please check the form below for errors
</div>
@endif