@extends('layouts.app')
@section('content')
<head><script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        #map {
			height: 30px;
			width: 30px;
		}
    </style>
</head>
    <div class="container" style="margin-top: 200px, height: 100px">
    <div class="container form-container" style="margin-top: 200px">

        <h2 class="text-center">College Form</h2>
        <form id="Collegeform" method="POST" action="{{ route('college.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" class="form-control"  name="name" placeholder="Enter Name" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" name="email" placeholder="Enter Email" required>
            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <input type="tel" class="form-control" name="address" placeholder="Enter Address" required>
            </div>
            <div class="form-group">
                <div class="a">

                    <h3>
                        Search The Location And Get Longitude and Latitude
                    </h3>
                        <input type="text" class="form-control" id="addressInput"
                            placeholder="Enter The Location">

                        <button type="button"
                            class="btn btn-outline-primary text-center w-100 mt-3 "
                            id="geocodeButton">Search</button>

                            <br>
                            <div id="coordinates"></div>
                    </div>
                    <div class="form-group row mt-3">
                        <label class="col-lg-3 col-form-label">Latitude</label>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" name="latitude" required
                                placeholder="Enter Latitude">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-3 col-form-label">Longitude</label>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" name="longitude" required
                                placeholder="Enter Longitude">
                        </div>
                    </div>
                    <div class="form-group row" style="display: none;">
                    <div class="col-xl-2">
                        <div class="abc">
                        <div id="map"></div>
                        </div>
                    </div>
            </div>
            {{-- <div class="form-group">

            </div> --}}
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" class="form-control" name="password" placeholder="Enter Password" required>
            </div>
            <div class="form-group">
                <label for="contact">Contact</label>
                <input type="contact" class="form-control" name="contact" placeholder="Enter Contact" required>
            </div>
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea class="form-control" name="description" rows="3" placeholder="Enter Description" required></textarea>
            </div>
            <div class="form-group">
                <label for="logo">Logo:</label>
                <input type="file" class="form-control-file" name="logo">
            </div>
            <div class="form-group gallery-container">
                <label for="gallery">Gallery:</label>
                <input type="file" class="form-control-file gallery-input" name="gallery[]">
                <button type="button" class="remove-gallery">Remove</button>
            </div>
            <button type="button" class="add-gallery">Add More</button>
            <br/>
            <button type="submit">Submit</button>

            @include('partials.errors')
        </form>
        <script>
            $(document).ready(function() {
                // Add More button click event
                $(".add-gallery").click(function() {
                    // Clone the gallery input element
                    var clonedInput = $(".gallery-container:first input.gallery-input").eq(0).clone();

                    // Clear the value of the cloned input
                    clonedInput.val("");

                    // Create a Remove button
                    var removeButton = '<button type="button" class="remove-gallery">Remove</button>';

                    // Create a new div to hold the cloned input and Remove button
                    var newContainer = $('<div class="form-group gallery-container"></div>');

                    // Append the cloned input and Remove button to the new container
                    newContainer.append(clonedInput, removeButton);

                    // Append the new container to the form
                    $(".gallery-container:last").after(newContainer);
                });

                // Remove button click event (delegated)
                $(document).on("click", ".remove-gallery", function() {
                    // Remove the container that holds the input and Remove button
                    $(this).closest(".gallery-container").remove();
                });
            });
        </script>
        <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

        <script>
            // Initialize the map
            var map = L.map('map').setView([27.708317, 85.320582], 13);
            // Default view at [0, 0] with zoom level 13

            // Add a tile layer (you can choose a different tile layer)
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Initialize a marker with a default location (0, 0)
            var marker = L.marker([0, 0], {
                draggable: true // Make the marker draggable
            }).addTo(map);

            // Function to update the marker's position and display coordinates
            function updateMarkerPosition(latlng) {
                marker.setLatLng(latlng);
                document.getElementById('coordinates').innerHTML = 'Latitude: ' + latlng.lat.toFixed(6) + '   Longitude: ' + latlng.lng.toFixed(6);
            }

            // Function to geocode an address and update the map and marker
            // ...

            // Function to geocode an address and update the map and marker
            function geocodeAddress(address) {
                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.length > 0) {
                            var result = data[0];
                            var lat = parseFloat(result.lat);
                            var lon = parseFloat(result.lon);
                            var latlng = L.latLng(lat, lon);
                            map.setView(latlng, 13); // Set the map view to the geocoded coordinates
                            updateMarkerPosition(latlng); // Update the marker's position and display coordinates

                            // Send the coordinates to the PHP script using AJAX
                            sendCoordinatesToPHP(lat, lon);
                        } else {
                            alert('Address not found.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            }




            // Get references to the input field and geocode button
            var addressInput = document.getElementById('addressInput');
            var geocodeButton = document.getElementById('geocodeButton');

            // Add a click event listener to the geocode button
            geocodeButton.addEventListener('click', function () {
                var address = addressInput.value;
                if (address) {
                    geocodeAddress(address);
                } else {
                    alert('Please enter an address.');
                }

            });

            // Listen for marker drag events and update the displayed coordinates
            marker.on('drag', function (event) {
                updateMarkerPosition(event.target.getLatLng());
            });

            </script>

    </div>
@endsection
