<!DOCTYPE html>
<html>
<head>
    <title>Display BCA Content Using AJAX</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }
        #output {
            border: 1px solid #000;
            padding: 15px;
            margin-top: 10px;
        }
    </style>

    <script>
        function loadBCAContent() {
            var xhr = new XMLHttpRequest();

            xhr.open("GET", "bca.txt", true);

            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    document.getElementById("output").innerHTML = xhr.responseText;
                }
            };

            xhr.send();
        }
    </script>
</head>

<body>

<h2>BCA Description</h2>

<button onclick="loadBCAContent()">Load Content</button>

<div id="output">
    Content will be displayed here...
</div>

</body>
</html>
