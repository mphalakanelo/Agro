<!-- Modal -->
<div class="modal fade" id="create-ministry-modal" tabindex="-1" role="dialog" aria-labelledby="create-ministry-modal" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <form action="{{ route('admin.government_services.store') }}" method="POST" class="basic-information-form" id="basic-information-form">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add a Government Ministry</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input class="form-control name" type="text" name="name" id="name" placeholder="Tirilo Cleaning">
                                <div class="text text-warning business-name-error " id="business-name-error"></div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="_editor form-control description" name="description" id="description" cols="3"></textarea>
                                <div class="text text-warning business-description-error form-control-feedback" id="business-description-error"></div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-outline-primary btnSubmitCreateMinistry">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>