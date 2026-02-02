$(function() {
    "use strict";

    var locationUrl = $('#location-typeahead').data('url');
    var autoCompleteUrl = $('#search-typeahead').data('url');


    async function getLocations() {
        const response = await fetch(locationUrl)
            .then(response => { return response.json(); })
            .then(data => { return data; })
            .catch(error => {
                console.error('There has been a problem with your fetch operation:', error);
            });
        return response;
    }

    async function searchAutoComplete() {
        const response = await fetch(autoCompleteUrl)
            .then(response => { return response.json(); })
            .then(data => { return data; })
            .catch(error => {
                console.error('There has been a problem with your fetch operation:', error);
            });
        return response;
    }

    var substringMatcher = function(strs) {
        return function findMatches(q, cb) {
            var matches, substringRegex;

            // an array that will be populated with substring matches
            matches = [];

            // regex used to determine if a string contains the substring `q`
            var substrRegex = new RegExp(q, 'i');

            // iterate through the pool of strings and for any string that
            // contains the substring `q`, add it to the `matches` array
            $.each(strs, function(i, str) {
                if (substrRegex.test(str)) {
                    matches.push(str.toLowerCase());
                }
            });

            cb(matches);
        };
    };

    function activateSearchTypeAheadLocation(data) {

        $('#location-typeahead .locations').typeahead({
            hint: true,
            highlight: true,
            minLength: 1
        }, {
            name: 'locations',
            source: substringMatcher(data)
        });

    }

    function activateSearchTypeAhead(data) {

        $('#search-typeahead .autocomplete').typeahead({
            hint: true,
            highlight: true,
            minLength: 2
        }, {
            name: 'autocomplete',
            source: substringMatcher(data)
        });
    }

    setTimeout(() => {

        getLocations().then(res => {

            if (Array.isArray(res)) {
                activateSearchTypeAheadLocation(res);
            }
        }).catch(err => {
            //TODO
        });

        searchAutoComplete().then(res => {

            if (Array.isArray(res)) {
                activateSearchTypeAhead(res);
            }
        }).catch(err => {
            //TODO
        });

    }, 100);


});