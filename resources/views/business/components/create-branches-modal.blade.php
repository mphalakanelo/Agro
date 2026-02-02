<!-- Modal -->
<div class="modal fade bs-example-modal-lg" id="create-branches-modal" tabindex="-1" role="dialog" aria-labelledby="create-branches" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form class="form" action="{{ route('business.branch.store',$uuid) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Branch Information</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label class="label" for="location">
                                    Location
                                </label>
                                <select class="custom-select2 form-control form-control location" id="location" name="location" style="width:100% !important;">
                                    <option value="">Select One</option>
                                    @foreach($locations as $location)
                                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="label" for="street_name">
                                    Street Name/ Ward Name
                                </label>
                                <input type="text" name="street_name" id="street_name" class="form-control">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="label" for="plot_number">
                                    Plot Number
                                </label>
                                <input type="text" name="plot_number" id="plot_number" class="form-control">

                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="label" for="building_name">
                                    Building Name
                                </label>
                                <input type="text" name="building_name" id="building_name" class="form-control">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="label" for="office_number">
                                    Office Number
                                </label>
                                <input type="text" name="office_number" id="office_number" class="form-control">
                            </div>
                        </div>
                    </div>
                    <br>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-outline-primary">Save</button>
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </form>
    </div>
</div>