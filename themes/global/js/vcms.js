/**
 * Global VCMS Javascript framework.
 * This file need to use together with jquery.
 * @since 7.4.0
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 */

/**
 * Checking if JQuery is loaded and declare some global functions using Jquery.
 */
window.onload = function() {
    if (!window.jQuery) {
        console.log("Jquery is not included. Please include it before using this script to have full VCMS' Javasript functions.");
    }
    else {
        /**
         * Jquery global action
         */
        $('.back a').click(function(e) {
            window.history.back();
            e.preventDefault();
        });
    }
}
/**
 * VCMS Object.
 * @type {Object}
 */
var $vs = {
    AdminPanel: function() {
        // Checking if variable is defined
        if (typeof $baseURL == 'undefined' || typeof $path == 'undefined' || typeof $langCode == 'undefined') {
            console.log("$baseURL, $path or $langCode variable is not defined, please specify it to load Admin Panel");
            return false;
        }
        // Loading admin panel
        var $adminPanelURL = $baseURL + 'publicbar?path=' + $path + '&code=' + $langCode;
        $.get($adminPanelURL).done(function(data) {
            if (data.status == true) $('body').append(data.html);
            else console.log(data.message);
        }).fail(function(jqXHR, textStatus) {
            console.log(textStatus);
        });
    },
    /**
     * Check if a variable is defined
     * @param  mixed $variable
     * @return boolean
     */
    isDefined: function($variable) {
        return typeof $variable !== 'undefined';
    },
    GoogleMap: function($data) {
        // Basic checking
        if (!$vs.isDefined($data) || !$vs.isDefined($data.containerId) || !$vs.isDefined($data.latitude) || !$vs.isDefined($data.longitude)) {
            console.log('Not enough data to load Google Map. ' + 'The following json data are mandatory to pass to function: ' + '\n{' + '\n\t(string)\tcontainer\t:Name of HTML element to render Google Map.' + '\n\t(float)\t\tlatitude\t:The latitude coordinate.' + '\n\t(float)\t\tcontainer\t:The logintude coordinate.' + '\n}');
        }
        // Loading Google Map script
        // Default Viet Solution's API Key
        if (!$vs.isDefined($data.apiKey)) $data.apiKey = 'AIzaSyBJUaQ1TMD51WpfWrl3-lM3O3hfYIQyigM';
        var $googleMapScriptURL = 'https://maps.googleapis.com/maps/api/js?key=' + $data.apiKey;
        $.getScript($googleMapScriptURL).done(function(script, textStatus) {
            var $geoCoder = new google.maps.Geocoder();
            var $latlng = new google.maps.LatLng($data.latitude, $data.longitude);
            var $myOptions = {
                zoom: 16,
                center: $latlng,
                mapTypeControl: true,
                mapTypeControlOptions: {
                    style: google.maps.MapTypeControlStyle.DROPDOWN_MENU
                },
                navigationControl: true,
                mapTypeId: google.maps.MapTypeId.ROADMAP
            };
            var $map = new google.maps.Map(document.getElementById($data.containerId), $myOptions);
            if ($geoCoder && $vs.isDefined($data.geoCodeType)) {
                var $geoCodeOptions = {};
                if ($data.geoCodeType == 'location') $geoCodeOptions.location = $latlng;
                else $geoCodeOptions.address = $data.address;
                $geoCoder.geocode($geoCodeOptions, function(results, status) {
                    if (status == google.maps.GeocoderStatus.OK) {
                        if (status != google.maps.GeocoderStatus.ZERO_RESULTS) {
                            $map.setCenter(results[0].geometry.location);
                            var $infowindow = new google.maps.InfoWindow({
                                content: '<p id="map-title">' + $data.title + '</p><b>' + $data.address + '</b>',
                                size: new google.maps.Size(150, 50)
                            });
                            var $marker = new google.maps.Marker({
                                position: results[0].geometry.location,
                                map: $map,
                                title: $data.title
                            });
                            $infowindow.open($map, $marker);
                        } else {
                            console.log('No results found!');
                        }
                    } else {
                        console.log('Geocode was not successful for the following reason: ' + status);
                    }
                });
            }
        }).fail(function(jqxhr, settings, exception) {
            console.log('Loading Google Map script fail!');
        });
    }
}
