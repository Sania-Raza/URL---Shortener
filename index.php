<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>URL Shortener</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <div class="container">
        <h2>URL Shortener</h2>
        <form id="shortenForm">
            <input type="text" id="long_url" placeholder="Enter your long URL here" required>
            <button type="submit">Shorten URL</button>
        </form>
        <div id="result"></div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const form = document.getElementById("shortenForm");

            form.addEventListener("submit", function (e) {
                e.preventDefault();

                const longUrl = document.getElementById("long_url").value;

                fetch("shorten.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: "long_url=" + encodeURIComponent(longUrl)
                })
                .then(res => res.text())
                .then(data => {
                    document.getElementById("result").innerHTML =
                        `<p style="color:rgb(119, 4, 71);"><strong>Short URL:</strong> <a href="${data}" target="_blank">${data}</a></p>`;
                })
                .catch(err => {
                    document.getElementById("result").innerHTML = `<p style="color:red;">Error: ${err}</p>`;
                });
            });
        });
    </script>
</body>
</html>
