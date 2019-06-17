/**
 * VS Map Object.
 * @type {Object}
 */
var $vsMap = {
    map: null,
    markerLabels: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
    currentLocation: {
        latitude: 0,
        longitude: 0
    },
    /**
     * Simple way to rendering Google map on website.
     * @param  {json} $data {
     *                      {string} apiKey     (optional)  : Google Map API key.
     *                      {string} container  (required)  : Jquery selector.
     *                      {float}  latitude   (required)  : Map latitude.
     *                      {float}  longitude  (required)  : Map longitude.
     *                      {string} title      (optional)  : Title of info window.
     *                      {string} address    (optional)  : Address of info window.
     *                      {string} geoType    (optional)  : geoType of info window, 'location' or 'address'
     *                      }
     */
    gmapRender: function($data) {
        // Basic checking
        if (!$vs.isDefined($data) || !$vs.isDefined($data.container) || !$vs.isDefined($data.latitude) || !$vs.isDefined($data.longitude)) {
            console.log('Not enough data to load Google Map. ' + 'The following json data are mandatory to pass to function: '
                + '\n{'
                + '\n\t(string)\tcontainer\t:Name of HTML element to render Google Map.'
                + '\n\t(float)\t\tlatitude\t:The latitude coordinate.'
                + '\n\t(float)\t\tlongitude\t:The logintude coordinate.'
                + '\n}');
        }
        // Loading Google Map script
        // Default Viet Solution's API Key
        if (!$vs.isDefined($data.apiKey)) $data.apiKey = 'AIzaSyBJUaQ1TMD51WpfWrl3-lM3O3hfYIQyigM';
        var $googleMapScriptURL = 'https://maps.googleapis.com/maps/api/js?sensor=false&key=' + $data.apiKey;

        if ($vs.isDefined($data.libraries)) {
            $googleMapScriptURL += '&libraries=' + $data.libraries;
        }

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
            $($data.container).each(function() {
                var $map = new google.maps.Map($(this).get(0), $myOptions);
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
            });
        }).fail(function(jqxhr, settings, exception) {
            console.log('Loading Google Map script fail!');
        });
    },
    autoComplete: function($inputElementId, $options) {
        var $element = document.getElementById($inputElementId);
        var $autoComplete = new google.maps.places.Autocomplete($element, $options);

        return $autoComplete;
    },
    setMarkers: function($positions) {
        $.each($positions, function(index, position) {
            var $dataMarker = {
                label: $vsMap.markerLabels[index%$vsMap.markerLabels.length]
            };

            if($vsSystem.isDefined(position.showInfoWindow)) $dataMarker.showInfoWindow = position.showInfoWindow;
            else $dataMarker.showInfoWindow = false;

            if($vsSystem.isDefined(position.title)) $dataMarker.title = position.title;
            if($vsSystem.isDefined(position.address)) $dataMarker.address = position.address;

            $vsMap.setMarker(position, $dataMarker);
        });
    },
    setMarker: function($position, $options = {}) {
        var $dataMarker = {
            position: $position,
            map: $vsMap.map
        };

        if($vsSystem.isDefined($options.label)) $dataMarker.label = $options.label;
        if($vsSystem.isDefined($options.title)) $dataMarker.title = $options.title;
        if($vsSystem.isDefined($options.showInfoWindow)) $dataMarker.showInfoWindow = $options.showInfoWindow;
        else $dataMarker.showInfoWindow = false;

        var $marker = new google.maps.Marker($dataMarker);

        if($vsSystem.isDefined($options.title)) {
            if(!$vsSystem.isDefined($options.address)) $options.address = '';

            var $infowindow = new google.maps.InfoWindow({
                content: '<p id="map-title"><b>' + $options.title + '</b></p><p>'+ $options.address +'</p>',
                size: new google.maps.Size(150, 50)
            });

            if($options.showInfoWindow) {
                $infowindow.open($vsMap.map, $marker);
            } else {
                $marker.addListener('mouseover', function() {
                    $infowindow.open($vsMap.map, this);
                });

                // assuming you also want to hide the infowindow when user mouses-out
                $marker.addListener('mouseout', function() {
                    $infowindow.close();
                });
            }
        }
    },
    initMap: function($selector, $options) {
        $vsMap.map = new google.maps.Map(document.getElementById($selector.attr('id')), {
            zoom: $options.zoom,
            center: $options.centerPosition
        });

        if(typeof $options.markers != 'undefined') $vsMap.setMarkers($options.markers);
    },
    getDistance: function(startPosition, endPosition) {
        return google.maps.geometry.spherical.computeDistanceBetween(
            new google.maps.LatLng(startPosition.latitude, startPosition.longitude),
            new google.maps.LatLng(endPosition.latitude, endPosition.longitude)
        );
    },
    createLocation: function($latitude, $longitude) {
        return new google.maps.LatLng({ lat: $latitude, lng: $longitude });
    },
    route: function($departure, $destination, $map) {
        var $directionService = new google.maps.DirectionsService;
        var $directionDisplay = new google.maps.DirectionsRenderer;

		$directionService.route(
			{
				origin: $departure,
				destination: $destination,
				travelMode: 'DRIVING'
			},
			function(response, status) {
				if (status === 'OK') {
					$directionDisplay.setMap($map);
					$directionDisplay.setDirections(response);
				} else {
					alert('Directions request failed due to ' + status);
				}
			}
		);
    },
    getLatLngByAddress: function($address, $callback) {
        var $geocoder = new google.maps.Geocoder();
        $geocoder.geocode({'address': $address}, function(results, status) {
            if (status === 'OK') {
                $callback(results[0].geometry.location);
                return;
            }
            console.log('Geocode was not successful for the following reason: ' + status);
        });
    },
    getPositionByAddress: function(address, callback) {
        var geocoder = new google.maps.Geocoder();
        geocoder.geocode({'address': address}, function(results, status) {
            if (status === 'OK') {
                var $position = {
                    latitude: results[0].geometry.location.lat(),
                    longitude: results[0].geometry.location.lng()
                }

                callback($position);
                return;
            }
            console.log('Geocode was not successful for the following reason: ' + status);
        });
    },
    getCurrentLocation: function() {
        // check for Geolocation support
        if (!navigator.geolocation) {
           console.log('Geolocation is not supported for this Browser/OS.');
           return false;
        }

        var geoSuccess = function(position) {
            $vsMap.currentLocation.latitude = position.coords.latitude;
            $vsMap.currentLocation.longitude = position.coords.longitude;
        };

        navigator.geolocation.getCurrentPosition(geoSuccess);
    }
};
