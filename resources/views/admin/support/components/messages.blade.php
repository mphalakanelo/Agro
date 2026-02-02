<div class="row">
    @foreach ($messages as $message)
    <div class="col-sm-12">
        <h6>{{ isset($message->sender->profile->firstname) ? $message->sender->profile->firstname : 'user'}}</h6>
        <div class="card card-box mb-30 p-3">
            <div class="form-group">
                <p class="card-text">{{$message->content}}</p>
                <small class="text-muted text-xs">{{$message->created_at}}</small>
            </div>
        </div>
    </div>
    @endforeach
</div>