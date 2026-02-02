$(function() {
    "use strict";

    const textAutoCompleteUrl = $('#search-bar').data('url');

    async function autoCompleteText() {
        const response = await fetch(textAutoCompleteUrl)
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

    function activateSearchBarTypeAhead(data) {

        $('#search-bar .textAutoComplete').typeahead({
            hint: true,
            highlight: true,
            minLength: 2
        }, {
            name: 'name',
            source: substringMatcher(data)
        });
    }

    setTimeout(() => {
        autoCompleteText().then(res => {
            if (Array.isArray(res)) {
                activateSearchBarTypeAhead(res);
            }
        }).catch(err => {
            //TODO
        });
    }, 100);


});