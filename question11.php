<!DOCTYPE html>
<html>
<head>
    <title>BCA Content Using AJAX</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }
        #content {
            border: 1px solid #333;
            padding: 15px;
            margin-top: 10px;
        }
    </style>

    <script>
        function loadContent() {
            var xhr = new XMLHttpRequest();

            xhr.open("GET", "bca.txt", true);

            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    document.getElementById("content").innerHTML = xhr.responseText;
                }
            };

            xhr.send();
        }
    </script>
</head>

<body>

<h2>BCA Information</h2>

<button onclick="loadContent()">Load BCA Description</button>

<div id="content">
    Content will appear here...
</div>

</body>
</html>
