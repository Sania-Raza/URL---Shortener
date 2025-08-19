<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shorty URL</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap">
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Shorty URL</h1>
        <p class="subtitle">Quickly and easily shorten your long URLs.</p>
        <form id="shortenForm">
            <input type="text" id="long_url" placeholder="Enter your long URL here" required>
            <button type="submit">
                <i class="fas fa-link"></i> Shorten URL
            </button>
        </form>
        <div id="result" class="result"></div>
    </div>

    <!-- Feature Section -->
    <div class="features-section">
        <div class="feature-card">
            <div class="icon-container">
                <i class="fas fa-thumbs-up"></i>
            </div>
            <h3>Easy</h3>
            <p>Shorty URL is easy and fast, enter the long link to get your shortened link.</p>
        </div>
        <div class="feature-card">
            <div class="icon-container">
                <i class="fas fa-link-slash"></i>
            </div>
            <h3>Shortened</h3>
            <p>Use any link, no matter what size, Shorty URL always shortens.</p>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const form = document.getElementById("shortenForm");
            const resultDiv = document.getElementById("result");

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
                    // Check if the URL is valid, basic check
                    if (data.startsWith('http')) {
                        resultDiv.innerHTML = `
                            <div class="short-url-card">
                                <strong>Short URL:</strong>
                                <a href="${data}" target="_blank">${data}</a>
                                <button onclick="copyToClipboard('${data}')" class="copy-btn">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>`;
                    } else {
                        resultDiv.innerHTML = `<p class="error-message">Error: ${data}</p>`;
                    }
                })
                .catch(err => {
                    resultDiv.innerHTML = `<p class="error-message">Error: ${err}</p>`;
                });
            });

            // Function to copy the short URL to clipboard
            window.copyToClipboard = function(text) {
                const tempInput = document.createElement("input");
                tempInput.value = text;
                document.body.appendChild(tempInput);
                tempInput.select();
                try {
                    document.execCommand('copy');
                    resultDiv.insertAdjacentHTML('beforeend', '<p class="success-message">Copied!</p>');
                } catch (err) {
                    console.error('Failed to copy text: ', err);
                }
                document.body.removeChild(tempInput);
            };
        });
    </script>
</body>
</html>
