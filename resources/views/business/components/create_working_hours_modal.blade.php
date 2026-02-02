<!-- Modal -->
<div class="modal fade bs-example-modal-lg" id="create-working-hours-modal" tabindex="-1" role="dialog" aria-labelledby="create-working-hours-branches" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form class="form" action="{{ route('business.storeWorkingHours',$uuid) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Working Hours Information</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <br>
                    <div class="row">
                        @foreach ($daysOfTheWeek as $day)
                        <div class="col-md-6">
                            <div class="form-group form-check mb-6 ">
                                <div class="row align-items-center form-check-readonly">
                                    <div class="col-3">
                                        <input type="checkbox" name="{{  strtolower($day->name) }}" class="form-check-input day-check" id="{{ strtolower($day->name) }}" checked="">
                                        <label class="form-check-label" for="{{ strtolower($day->name) }}">{{ $day->name }}</label>
                                    </div>
                                    <div class="col-3 pr-0">
                                        <input type="text" value="08:00" name="{{ strtolower($day->name) }}_opening_hours" id="opening-hours-{{  strtolower($day->name) }}" class="form-control form-control-sm time-picker">
                                    </div>
                                    <div class="col-1 text-center px-0">-</div>
                                    <div class="col-3 pl-0">
                                        <input type="text" value="17:00" name="{{ strtolower($day->name) }}_closing_hours" id="closing-hours-{{ strtolower($day->name) }}" class="form-control form-control-sm time-picker">
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-outline-primary">Save</button>
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </form>
    </div>
</div>