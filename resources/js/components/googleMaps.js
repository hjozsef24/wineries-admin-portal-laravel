import $ from "jquery";

const unknownAddressMessage = "Ismeretlen cím";
const invalidCoordinatesMessage =
    "Hibás koordináták! Formátum: 47.496989, 19.053431";

const initMap = () => {
    const googleMap = $(".js-google-map");
    const initialCoordinates = googleMap.attr("data-initial-coordinates");
    const addressInput = $(".js-address-input");
    const coordinatesInput = $(".js-coordinates-input");

    const defaultCenter = { lat: 47.4979, lng: 19.0402 };
    const map = new google.maps.Map(googleMap[0], {
        zoom: 12,
        center: defaultCenter,
        disableDoubleClickZoom: true,
    });

    const geocoder = new google.maps.Geocoder();
    let marker = new google.maps.Marker({
        position: defaultCenter,
        map: map,
    });

    if (initialCoordinates.length > 0) {
        const [lat, lng] = initialCoordinates.split(",").map(Number);

        const position = { lat, lng };
        marker.setPosition(position);
        map.setCenter(position);
        map.setZoom(14);

        coordinatesInput.val(`${lat.toFixed(6)}, ${lng.toFixed(6)}`);

        if (window.initialAddress) {
            addressInput.val(window.initialAddress);
        } else {
            geocoder.geocode({ location: position }, (results, status) => {
                if (status === "OK" && results[0]) {
                    addressInput.val(results[0].formatted_address);
                }
            });
        }
    }

    map.addListener("dblclick", (e) => {
        const lat = e.latLng.lat();
        const lng = e.latLng.lng();

        marker.setPosition(e.latLng);

        coordinatesInput.val(`${lat.toFixed(6)}, ${lng.toFixed(6)}`);

        geocoder.geocode({ location: e.latLng }, (results, status) => {
            if (status === "OK" && results[0]) {
                addressInput.val(results[0].formatted_address);
            } else {
                addressInput.val(unknownAddressMessage);
            }
        });
    });

    addressInput.on("change", function () {
        const address = $(this).val();
        if (!address) return;

        geocoder.geocode({ address: address }, (results, status) => {
            if (status === "OK" && results[0]) {
                const location = results[0].geometry.location;

                marker.setPosition(location);
                map.setCenter(location);
                map.setZoom(14);

                coordinatesInput.val(
                    `${location.lat().toFixed(6)}, ${location.lng().toFixed(6)}`
                );

                $(this).val(results[0].formatted_address);
            } else {
                alert(unknownAddressMessage);
            }
        });
    });

    coordinatesInput.on("change", function () {
        const val = $(this).val();
        const parts = val.split(",").map((v) => parseFloat(v.trim()));

        if (parts.length === 2 && !isNaN(parts[0]) && !isNaN(parts[1])) {
            const position = { lat: parts[0], lng: parts[1] };

            marker.setPosition(position);
            map.setCenter(position);
            map.setZoom(14);

            geocoder.geocode({ location: position }, (results, status) => {
                if (status === "OK" && results[0]) {
                    addressInput.val(results[0].formatted_address);
                } else {
                    addressInput.val(unknownAddressMessage);
                }
            });
        } else {
            alert(invalidCoordinatesMessage);
        }
    });

    addressInput.add(coordinatesInput).on("keydown", function (e) {
        if (e.key === "Enter") {
            e.preventDefault();
            $(this).trigger("change");
        }
    });
};

initMap();
