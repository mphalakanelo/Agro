<!-- Modal -->
<div class="modal fade" id="update-details-modal" tabindex="-1" role="dialog" aria-labelledby="update-details-modal" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <form data-url=" {{ route('admin.government_services.updateDetails', (isset($service->id) ? $service->id : '') ) }}" method="POST" class="update-details-form" id="update-details-form">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Service</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input class="form-control name" type="text" name="name" id="name" value="{{ (isset($service->name) ? $service->name : '') }}">
                                <div class="text text-warning business-name-error " id="business-name-error"></div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-outline-primary btnUpdateDetails">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>