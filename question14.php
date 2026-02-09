<?php
// Handle AJAX request
if (isset($_GET['ajax'])) {

    // Simulated database
    $cities = [
        "Nepal" => ["Kathmandu", "Pokhara", "Lalitpur", "Biratnagar"],
        "India" => ["Delhi", "Mumbai", "Chennai", "Kolkata"],
        "USA"   => ["New York", "Los Angeles", "Chicago", "Houston"]
    ];

    $country = $_GET['country'] ?? '';

    if (array_key_exists($country, $cities)) {
        foreach ($cities[$country] as $city) {
            echo "<option value='$city'>$city</option>";
        }
    }
    exit; // stop further execution for AJAX
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Country City Dropdown - AJAX</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }
        select {
            padding: 6px;
            margin: 10px 0;
            width: 200px;
        }
    </style>

    <script>
        function loadCities() {
            var country = document.getElementById("country").value;
            var citySelect = document.getElementById("city");

            if (country === "") {
                citySelect.innerHTML = "<option value=''>Select City</option>";
                return;
            }

            var xhr = new XMLHttpRequest();
            xhr.open("GET", "?ajax=true&country=" + encodeURIComponent(country), true);

            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    citySelect.innerHTML = "<option value=''>Select City</option>" + xhr.responseText;
                }
            };

            xhr.send();
        }
    </script>
</head>

<body>

<h2>Country & City Selection</h2>

Country:
<br>
<select id="country" onchange="loadCities()">
    <option value="">Select Country</option>
    <option value="Nepal">Nepal</option>
    <option value="India">India</option>
    <option value="USA">USA</option>
</select>

<br>

City:
<br>
<select id="city">
    <option value="">Select City</option>
</select>

</body>
</html>
