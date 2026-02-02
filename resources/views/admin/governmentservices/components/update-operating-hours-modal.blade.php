<!-- Modal -->
<div class="modal fade" id="update-operating-hours-modal" tabindex="-1" role="dialog" aria-labelledby="update-operating-hours-modal" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form data-url="{{route('admin.government_services.updateOperatingHours', (isset($service->id) ? $service->id : '') ) }}" method="POST" class="update-operating-hours-form" id="update-operating-hours-form">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Operating Hours</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        @foreach ($service->governmentServiceOperatingHours as $operatingHour)
                        <div class="col-md-6">
                            <div class="form-group form-check mb-6 ">
                                <div class="row align-items-center form-check-readonly">
                                    @if ($operatingHour->opening_hour == $operatingHour->closing_hour)

                                    <div class="col-3">
                                        <input type="checkbox" name="{{  strtolower($operatingHour->openDay->name) }}" class="form-check-input day-check" id="{{ strtolower($operatingHour->openDay->name) }}">
                                        <label class="form-check-label" for="{{ strtolower($operatingHour->openDay->name) }}">{{ $operatingHour->openDay->name }}</label>
                                    </div>
                                    <div class="col-3 pr-0">
                                        <input type="text" placeholder="08:00" name="{{ strtolower($operatingHour->openDay->name) }}_opening_hours" id="{{  strtolower($operatingHour->openDay->name) }}_opening_hours" class="form-control form-control-sm time-picker">
                                    </div>
                                    <div class="col-1 text-center px-0">-</div>
                                    <div class="col-3 pl-0">
                                        <input type="text" placeholder="17:00" name="{{ strtolower($operatingHour->openDay->name) }}_closing_hours" id="{{ strtolower($operatingHour->openDay->name) }}_closing_hours" class="form-control form-control-sm time-picker">
                                    </div>
                                    @else
                                    <div class="col-3">
                                        <input type="checkbox" name="{{  strtolower($operatingHour->openDay->name) }}" class="form-check-input day-check" id="{{ strtolower($operatingHour->openDay->name) }}">
                                        <label class="form-check-label" for="{{ strtolower($operatingHour->openDay->name) }}">{{ $operatingHour->openDay->name }}</label>
                                    </div>
                                    <div class="col-3 pr-0">
                                        <input type="text" value="08:00" name="{{ strtolower($operatingHour->openDay->name) }}_opening_hours" id="{{  strtolower($operatingHour->openDay->name) }}_opening_hours" class="form-control form-control-sm time-picker">
                                    </div>
                                    <div class="col-1 text-center px-0">-</div>
                                    <div class="col-3 pl-0">
                                        <input type="text" value="17:00" name="{{ strtolower($operatingHour->openDay->name) }}_closing_hours" id="{{ strtolower($operatingHour->openDay->name) }}_closing_hours" class="form-control form-control-sm time-picker">
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-outline-primary btnUpdateOperatingHours">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>