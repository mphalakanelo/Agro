<!-- Modal -->
<div class="modal fade" id="update-address-modal" tabindex="-1" role="dialog" aria-labelledby="update-address-modal" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <form data-url="{{ route('admin.government_services.updateAddress', (isset($service->governmentServiceAddress->id) ? $service->governmentServiceAddress->id : '') ) }}" method="POST" class="update-address-form" id="update-address-form">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Minister</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="plot_number">Plot Number</label>
                                <input class="form-control" type="text" id="plot_number" name="plot_number" value="{{$service->governmentServiceAddress->plot_number}}">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="location_id">Location</label>
                                <input class="form-control" type="text" id="location_id" name="location_id" value="{{$service->governmentServiceAddress->location_id}}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="building_name">Building Name</label>
                                <input class="form-control" type="text" id="building_name" name="building_name" value="{{$service->governmentServiceAddress->building_name}}">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="office_number">Office Number</label>
                                <input class="form-control" type="text" id="office_number" name="office_number" value="{{$service->governmentServiceAddress->office_number}}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-outline-primary btnUpdateAddress">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>