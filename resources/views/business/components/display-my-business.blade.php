@foreach ($businesses as $business)
<div class="col-md-4 col-sm-12 mb-30">
    <div class="card card-box">
        <img class="card-img-top" style="width:auto; height:200px;" src="{{ isset($business->logo_url) ? Storage::disk('s3')->url($business->logo_url) : asset('template/vendors/images/img1.jpg') }}" alt="Card image cap">

        <div class="card-body">
            <h5 class="card-title">{{ $business->name  }} </h5>
            <p class="card-text">{!! str_limit($business->description, 50) !!} </p>

            <p class="card-text">
                <small class="text-muted">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                </small>
            </p>
            <p class="card-text">Postal Address
                @if(is_string($business->postalAddress->box_name))
                <span class="text text-success"><i class="icon-copy dw dw-tick"></i></span>
                @else
                <span class="text text-warning"><i rel="tooltip" title="Key active" class="icon-copy dw dw-warning"></i></span>
                @endif
            </p>
            <p class="card-text"> Social Media
                @if(is_string($business->socialMedia->facebook_url))
                <span class="text text-success"><i class="icon-copy dw dw-tick"></i></span>
                @else
                <span class="text text-warning"><i rel="tooltip" title="Key active" class="icon-copy dw dw-warning"></i></span>
                @endif
            </p>

            <p class="card-text"> Categories
                @if(isset($business->categories->user_id))
                <span class="text text-success"><i class="icon-copy dw dw-tick"></i></span>
                @else
                <span class="text text-warning"><i rel="tooltip" title="Key active" class="icon-copy dw dw-warning"></i></span>
                @endif
            </p>

            <p class="card-text"> Contacts
                @if(is_string($business->contacts->primary_email) || is_string($business->contacts->primary_cellphone))
                <span class="text text-success"><i class="icon-copy dw dw-tick"></i></span>
                @else
                <span class="text text-warning"><i rel="tooltip" title="Key active" class="icon-copy dw dw-warning"></i></span>
                @endif
            </p>

            <p class="card-text"> Operating Hours
                @if(!empty($business->operatingHours->toArray()))
                <span class="text text-success"><i class="icon-copy dw dw-tick"></i></span>
                @else
                <span class="text text-warning"><i rel="tooltip" title="Key active" class="icon-copy dw dw-warning"></i></span>
                @endif
            </p>

            <p class="card-text"><small class="text-muted">Created {{ $business->updated_at->diffForHumans() }}</small></p>
        </div>
        <div class="card-footer">
            <button type="button" class="btn btn-rounded btn-outline-danger btnDeleteBusiness" data-url="{{ route('business.deleteBusiness', base64_encode($business->id)) }}"><i class="fa fa-trash" aria-hidden="true"></i></button>
            <a class="btn btn-rounded btn-outline-success" href="{{ route('business.profile',$business->uuid) }}" rel="noopener noreferrer"><i class="fa fa-pencil" aria-hidden="true"></i></a>
        </div>
    </div>
</div>

@endforeach