@foreach($categories as $category)
<li class="list-group-item list-group-item-action border-0 li-pivot-category-{{ $category->pivot->id }}" id="li-pivot-category-{{ $category->pivot->id }}">
    <button type="button" class="btn btn-outline-danger float-right btn-sm btn-rounded btnRemoveBusinessCategory" data-pivot-category="{{ base64_encode($category->pivot->id) }}" data-category="{{ base64_encode($category->id) }}" data-url="{{ route('business.deleteBusinessCategory',$uuid) }}"><i class="fa fa-trash" aria-hidden="true"></i></button>
    <h6>{{ strtoupper($category->name) }}</h6>

</li>
<br>
@endforeach