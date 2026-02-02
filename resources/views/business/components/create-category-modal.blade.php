<!-- Modal -->
<div class="modal fade" id="create-category-modal" tabindex="-1" role="dialog" aria-labelledby="create-category" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form class="form create-category-form" role="form" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add your business Category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label class="label" for="category">
                                    Services
                                </label>
                                <select class="form-control category" id="category" name="category" data-url="{{ route('admin.category.getCategorySubCategory') }}" style="width:100% !important;">
                                    <option value="">select a service</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ in_array($category->id,$selectedCategory) ? 'disabled' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <p class="text text-warning category-error" id="category-error"></p>
                            </div>
                        </div>
                        {{-- <div class="col-sm-12">
                            <div class="form-group">
                                <label class="label" for="sub_category">
                                     Services Offering <small class="text text-warning"><i class="fa fa-exclamation-circle" aria-hidden="true"></i>Click to select</small>
                                </label>
                                <select class="custom-select2 form-control form-control sub_category" id="sub_category"  name="sub_category[]" multiple="multiple" style="width:100% !important;">
                                </select>
                                @include('layouts.loaders.loader-sm')
                            </div>
                        </div> --}}
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-outline-primary btnSaveCategory" data-url="{{ route('business.storeBusinessCategory',$uuid)  }}">Save</button>
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </form>
    </div>
</div>