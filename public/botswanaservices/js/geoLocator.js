$(() => {
    "use strict";

    function geoFindMe() {

        const status = '';

        function success(position) {

            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;

            coordinates.latitude = latitude;
            coordinates.longitude = longitude;

            return coordinates;
        }

        function error() {
            status = 'Unable to retrieve your location';
        }

        if (!navigator.geolocation) {
            //status = 'Geolocation is not supported by your browser';
        } else {
            //status = 'Locating…';
            return navigator.geolocation.getCurrentPosition(success, error);
        }

    }

    function geoCodeLatLng(currentCoordinates = {}) {
        const latlng = {
            lat: parseFloat(currentCoordinates.latitude),
            lng: parseFloat(currentCoordinates.longitude),
        };
        geocoder.geocode({ location: latlng }, (results, status) => {
            if (status === "OK") {
                if (results[0]) {
                    geoCodePlaceId(results[0].place_id);

                } else {
                    //TODO
                }
            } else {
                //TODO
            }
        });

    }

    var useMyLocationSearch = async(address) => {

        let searchParams = new URLSearchParams(window.location.search);
        if (searchParams.has('name')) {


            let param = $('.autocomplete.tt-input').typeahead('val');
            const moduleSpecifier = '../js/searchAPI.js';
            await
            import (moduleSpecifier).then((module) => {
                module.search(submitURL, param, address);
            });
        } else {
            $('.btnSearch').text('Search');
        }
    }

    // This function is called when the user clicks the UI button requesting
    // a geocode of a place ID.
    function geoCodePlaceId(placeID) {
        const placeId = placeID;
        geocoder.geocode({ placeId: placeId }, (results, status) => {
            if (status === "OK") {
                if (results[0]) {
                    //TODO
                    useMyLocationSearch(results[0].formatted_address);
                } else {
                    //TODO
                }
            } else {
                //TODO
            }
        });
    }



    locationSwitchElement.onchange = () => {
        //console.log(locationSwitchElement.checked);
        if (locationSwitchElement.checked) {
            geoFindMe();
            setTimeout(() => {
                geoCodeLatLng(coordinates);
            }, 100);
        }
    };






});