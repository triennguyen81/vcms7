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
            }
            else {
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
