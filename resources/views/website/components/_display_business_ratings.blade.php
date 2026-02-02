<h3 class="mb-4">Business Reviews </h3>
@if ($reviews != null)
@foreach ($reviews as $data)
<div class="media d-block d-sm-flex review">
    <div class="user-logo" style="background : url('{{ isset($data->logo_url) ? Storage::disk('s3')->url($data->logo_url) : asset('template/vendors/images/img1.jpg') }}'); background-size: cover;
        background-position: center;
        background-repeat: no-repeat;"></div>
    <div class="text-md-center mr-4 mr-xl-5">
        {{-- <h6>Posted On</h6> --}}

        {{--<div class="text-md-center mr-4 mr-xl-5"><img class="d-block avatar avatar-xl p-2 mb-2" src="https://d19m59y37dris4.cloudfront.net/directory/1-6-1/img/avatar/avatar-8.jpg" alt="Padmé Amidala"></div>--}}
        <div class="media-body">
            <h5 class="name-text">
                {{ $data->first_name }}
            </h5>
            <div class="mb-2">
                @include('website.components._star_ratings',['averageRating' => $data->rating])

                <span class="text-uppercase text-muted text-sm">| {{ $data->created_at->diffForHumans() }}</span>
                </h5>
            </div>
            <p class="review-text">{{ucfirst($data->text)}} Lorem ipsum dolor sit amet consectetur adipisicing elit. Tenetur, maiores recusandae. Dolore ipsum aperiam ullam dolores officiis ratione sed, eligendi inventore sunt libero laboriosam quasi! Iusto repellat aperiam magnam quae?</p>


        </div>
    </div>
</div>
@endforeach
@else
    <p>This Company has not been reviewed yet.</p>
@endif