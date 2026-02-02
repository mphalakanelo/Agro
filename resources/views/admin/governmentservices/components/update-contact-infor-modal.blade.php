<!-- Modal -->
<div class="modal fade" id="update-contact-infor-modal" tabindex="-1" role="dialog" aria-labelledby="update-contact-infor-modal" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <form data-url="{{route('admin.government_services.updateContactInfor', (isset($service->governmentserviceContactInformation->id) ? $service->governmentserviceContactInformation->id : '') ) }} " method="POST" class="update-contact-infor-form" id="update-contact-infor-form">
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
                                <label for="telephone">Telephone</label>
                                <input class="form-control" type="text" id="telephone" name="telephone" value="{{$service->governmentserviceContactInformation->telephone}}">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="mail">Mail</label>
                                <input class="form-control" type="text" id="mail" name="mail" value="{{$service->governmentserviceContactInformation->mail}}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="postal_address">Postal Address</label>
                                <input class="form-control" type="text" id="postal_address" name="postal_address" value="{{$service->governmentserviceContactInformation->postal_address}}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-outline-primary btnUpdateContact">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>