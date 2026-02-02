<div class="row">
    @foreach ($notifications as $notification)
    <div class="col-sm-12">
        <h6>{{ isset($notification->sender->profile->firstname) ? $notification->sender->profile->firstname : 'user'}}</h6>
        <div class="card card-box mb-30 p-3">
            <div class="form-group">
                <p class="card-text">{{$notification->content}}</p>
                <small class="text-muted text-xs">{{$notification->created_at}}</small>
            </div>
        </div>
    </div>
    @endforeach
</div>