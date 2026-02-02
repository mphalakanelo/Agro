 {{--Start Rating--}}

 @for ($i = 0; $i < 5; $i++) 
    @if (floor($averageRating) - $i>= 1)
        {{--Full Start--}}
        <i id="fa-star" class="fa fa fa-star text-primary"></i>
    @elseif (floor($averageRating) - $i > 0)
        {{--Half Start--}}
        <i id="fa-star" class="fa fa-xs fa-star text-gray-200 mr-4">
    @else
         {{--Empty Start--}}
         <i id="fa-star" class="far fa-star text-gray-200"> </i>
    @endif
@endfor

{{--End Rating--}}