<!-- Modal -->
<div class="modal fade" id="search-modal" tabindex="-1" role="dialog" aria-labelledby="search-modal" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="search-bar mt-5 p-2 p-lg-1 pl-lg-4">
      <form action="{{ route('search.index') }}" method="GET" class="_form" id="_form">
        <div class="row">
          <div class="col-lg-6 form-group">
            <div id="search-typeahead" data-url="{{ route('searchAutoCompleteData') }}">
              <input class="form-control border-0 shadow-0 autocomplete" type="text" name="name" placeholder="What are you searching for?">
            </div>
          </div>
          <div class="col-lg-4 form-group">
            <div id="location-typeahead" data-url="{{ route('locationAutoCompleteData') }}">
              {{-- <label class="label-absolute" for="location"><i class="fa fa-crosshairs"></i><span class="sr-only">City</span></label> --}}
              <input class="form-control border-0 shadow-0 locations" type="text" name="locations" placeholder="Location" id="locations">
            </div>
          </div>
          <div class="col-lg-2">
            <button class="btn btn-primary btn-block rounded-xl h-100" type="submit">Search </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>