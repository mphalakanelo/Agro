@foreach ($dataStore as $key => $data)
<li class="list-group-item list-group-item-action rounded p-2 mt-2 mb-2 business" data-url="{{ route('showBusinessPage',$data->uuid) }}">
    <div class="col-lg-12">
        <div class="row">
            {{-- <div class="col-lg-3" style="background : url('{{ isset($data->logo_url) ? Storage::disk('s3')->url($data->logo_url) : asset('template/vendors/images/img1.jpg') }}'); background-size: cover;
            background-position: center;
            background-repeat: no-repeat;">
        </div> --}}
        <div class="col-lg-12">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12">
                    <h5>
                        <a class="text text-dark" href="{{ route('showBusinessPage',$data->uuid) }}">{{ ucfirst($data->name)  }}</a>
                        <span class="text text-success"><i class="fa fa-check-circle" aria-hidden="true"></i></span>

                        @isset($data->contacts->primary_email)
                        <i class="icon-copy dw dw-email-2"></i>
                        @endisset
                        @isset($data->contacts->primary_cellphone)
                        <i class="icon-copy dw dw-phone-call"></i>
                        @endisset
                        @isset($data->socialMedia->website)
                        <i class="icon-copy dw dw-worldwide-1"></i>
                        @endisset
                        @isset($data->socialMedia->twitter_url)
                        <i class="fab fa-twitter"></i>
                        @endisset
                        @isset($data->socialMedia->instagram_url)
                        <i class="fab fa-instagram"></i>
                        @endisset
                        @isset($data->socialMedia->linkedin_urls)
                        <i class="fa fa-linkedin-square"></i>
                        @endisset

                        @if($data->businessIsOpen())
                        <p><span class="text text-sm text-success"><i class="fa fa-clock-o" aria-hidden="true"></i> Open</span></p>
                        @else
                        <p><span class="text text-sm text-danger"><i class="fa fa-clock-o" aria-hidden="true"></i> Closed</span></p>
                        @endif
                        <p class="flex-shrink-1 mb-0 card-stars text-xs ">
                            @include('website.components._star_ratings',['averageRating' => $data->averageRating()])
                        </p>

                        @foreach($data->branches as $key => $branch)
                        <p class="text-sm">{{ isset($branch->plot_number) ? ucfirst($branch->plot_number) : '' }} {{ isset($branch->street_name) ? ucfirst($branch->street_name) : '' }} <span class="font-weight-bold"> {{ isset($branch->location_id) ? ucfirst($branch->location->name) : '' }} Botswana</span></p>
                        @endforeach

                    </h5>

                    <p class="text text-sm text-dark">{!! str_limit($data->description, 200) !!}<a href="{{ route('showBusinessPage',$data['uuid']) }}">Read More</a></p>
                    {{--
                        <p>
                            <ul class="list-inline p-1">

                                <li>
                                    @if(count($data->categories) > 0)
                                        @foreach($data->categories as $category)
                                                <span class="badge bg-dark rounded text text-light p-1 m-1">{{ ucfirst($category->name) }}</span>
                                        @endforeach
                                    @endif
                                </li>
                            </ul>
                        </p>
                    --}}
                </div>
            </div>
        </div>
    </div>
</li>

@endforeach