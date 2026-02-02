/* $(()=>{ */
//"use strict";

// var coordinates = geoFindMe();
var country = 'Botswana';
var currentLocation = null;
var searchLoader = $('.searching-loader');
var btnSearch = $('.btnSearch');

var replaceURL = (name = '', location = '') => {


    if (location == '' || location == null) {
        let stateobj = { name: name };
        //TODO
        var urlString = "search?name=" + name;
        window.history.replaceState(stateobj, '', urlString);
    } else {
        let stateobj = { name: name, location: location };
        //TODO
        var urlString = "search?name=" + name + "?location=" + location;
        window.history.replaceState(stateobj, '', urlString);
    }

}

function displayPlacesSearchResults(collection = Array) {
    try {

        if (Array.isArray(collection)) {
            var output = '';
            $.each(collection, function(key, value) {
                var viewPLaceURLName = appVariables.viewPLaceURL;
                //var viewPlaceURL = viewPLaceURLName.replace(':placeName',value.name);
                var viewPlaceURL = "https://www.google.com/search?q=" + value.name;
                output += '<li class="list-group-item list-group-item-action rounded p-2 mt-2 mb-2 business">';
                /*output += '<div class="col-lg-3" style="background : url("https://development.botswanaservices.co.bw/template/vendors/images/img1.jpg"); background-size: cover;background-position: center;background-repeat: no-repeat;"></div>';*/
                output += '<div class="col-lg-12">';
                output += '<div class="row">';
                output += '<div class="col-sm-12 col-md-12 col-lg-12">';
                output += '<h5>';
                output += '<a class="text text-dark" target="_blank" href="' + viewPlaceURL + '">' + value.name + '</a>';
                output += '</a>';
                output += '<span class="text text-success"><i class="fa fa-check-circle" aria-hidden="true"></i></span>';
                output += '<p class="flex-shrink-1 mb-0 card-stars text-xs ">'
                for (let index = 0; index < 5; index++) {
                    if (Math.floor(value.rating) - index >= 1) {
                        output += '<i id="fa-star" class="fa fa fa-star text-primary"></i>';
                    } else if (Math.floor(value.rating) - index > 0) {
                        output += '<i id="fa-star" class="fa fa-xs fa-star text-gray-200 mr-4">';
                    } else {
                        output += '<i id="fa-star" class="far fa-star text-gray-200"> </i>';
                    }
                }
                output += '</p>'
                if (value.opening_hours) {
                    if (value.opening_hours.isOpen) {
                        output += '<p class="text text-sm text-success"><i class="fa fa-clock-o" aria-hidden="true"></i> Open</p>';
                    } else {
                        output += '<p class="text text-sm text-danger"><i class="fa fa-clock-o" aria-hidden="true"></i> Closed</p>';
                    }
                }
                output += '<p class="text-sm">' + value.formatted_address + '</p>';
                output += '</h5>';
                output += '</div';
                output += '</div>'
                output += '</div>';
                output += '</li>';

            });
            $('#resultsSuggestion').text('Here are some results you maybe interested in.');
            $('#placesOutput').html(output);
        }


    } catch (error) {
        console.error(error)
    }


    //return output;
}



var getPlaces = (name = '') => {

    var request = {
        query: name + ' ' + country,
        fields: ["name", "rating", "formatted_address", "opening_hours", "geometry"],
    };
    let service = new google.maps.places.PlacesService($('#placesOutput').get(0));

    var data = service.textSearch(request, (results, status) => {
        if (status === google.maps.places.PlacesServiceStatus.OK && results) {
            displayPlacesSearchResults(results);
            searchLoader.hide();
        } else {
            searchLoader.hide();
        }
    });

}

async function search(url = '', name = '', location = '') {
    try {
        var searchOutput = $('#htmlOutput');
        var resultTextOutput = $('.resultTextOutput');

        var searchParams = {
            name: name,
            location: location
        };
        replaceURL(name, location);
        await $.get(url, searchParams)
            .done((response, textStatus, xhr) => {
                //TODO
                searchOutput.empty();
                resultTextOutput.html(response.resultTextOutput)
                searchOutput.append(response.htmlOutput);
                btnSearch.text('Search');
                getPlaces(name);
                //scroll here
                $('html, body').animate({
                    scrollTop: $("#toscroll").offset().top
                }, 1000)
            })
            .fail((err) => {
                $('.searching-loader').hide();
                btnSearch.text('Search');
                //TODO
            });

    } catch (err) {
        //TODO
    }


}

$('._form').on('submit', (event) => {
    event.preventDefault();
    var name = $('.autocomplete.tt-input').typeahead('val');
    var location = $('.locations.tt-input').typeahead('val');
    //TODO
    $('.searching-loader').show();
    btnSearch.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
    search(submitURL, name, location);
});

$('.li-category-search').each(function(index, element) {
    //TODO
    let btn = this;
    //TODO
    $(btn).on('click', (e) => {
        //TODO
        var name = $(btn).data('name');
        //TODO
        $('.autocomplete.tt-input').typeahead('val', name);
        $('.searching-loader').show();
        btnSearch.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
        search(submitURL, name);
    });

});

function onloadSearch(url = '') {
    let searchParams = new URLSearchParams(window.location.search);
    if (searchParams.has('name')) {
        let param = searchParams.get('name')
        if (searchParams.has('location')) {
            let paramLocation = searchParams.get('location')
                //TODO
            search(url, param, paramLocation);
        } else {
            search(url, param);
        }
    } else {
        btnSearch.text('Search');
    }
}


onloadSearch(submitURL);

export { search, currentLocation };

/* }); */