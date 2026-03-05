<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>World Map Popup</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap');

        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 100001;
            overflow: hidden;
        }

        .popup-content {
            position: relative;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            width: 90%;
            height: 90%;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        svg {
            width: 100%;
            height: 100%;
        }

        body.no-scroll {
            overflow: hidden;
        }

        .location-marker:hover {
            cursor: pointer;
            opacity: 0.8;
        }

        .heading1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 50px;
            font-weight: 700;
            fill: #000080;
            text-anchor: middle;
            dominant-baseline: middle;
            letter-spacing: 1px;
        }

        .heading2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 46px;
            font-weight: 700;
            fill: #000080;
            text-anchor: middle;
            dominant-baseline: middle;
            letter-spacing: 0.5px;
        }

        .location-list {
            display: none; 
            list-style: none;
            padding: 0;
            margin: 20px 0;
            text-align: center;
        }

        .location-list li {
            margin: 20px 0;
        }

        .location-link {
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
            font-weight: 600;
            color: #000080;
            text-decoration: none;
            padding: 10px 20px;
            border: 2px solid #000080;
            border-radius: 20px;
            transition: background 0.3s, color 0.3s;
        }

        .location-label {
            filter: drop-shadow(1px 2px 3px rgba(0,0,0,0.2));
        }

        .location-text {
            fill: #000080;
            font-weight: 600;
        }

        .location-link:hover {
            background: #000080;
            color: white;
        }

        .location-text {
        fill: #000080;
        font-weight: 600;
        font-size: 18px; 
    }


        @media (max-width: 768px) {
    .location-list {
        display: block; 
    }

    

    .popup-content {
        height: auto; 
        padding: 20px;
        overflow-y: auto; 
    }

    svg {
        width: 170%;
        height: auto; 
    }

    text.heading1 {
        font-size: 80px !important; 
    }

    text.heading2 {
        font-size: 40px !important;
        display: none;   
    }
    .location-link {
        display: inline-block;
        width: 200px;
        text-align: center;
    }
    .location-marker {
        pointer-events: none; 
    }
    .location-text{
        display: none;
    }
    .location-label rect,
        .location-label text {
            display: none;
        }
        .popup-content {
    margin-top: 5px; /* Add margin to push content down */
    padding-top: 5px; /* Optional: Adjust padding if needed */
    }

    svg {
        margin-top: 40px; 
    }  
    
    
}
@media (max-width: 768px) {
     html, body { overflow-x: hidden; }
    .location-list-wrapper {
        max-height: 250px;  /* Adjust height as needed */
        overflow-y: auto;
        margin-top: 10px;
        padding-right: 8px; /* space for scrollbar */
    }

    /* Optional: smooth scrolling + custom scrollbar */
    .location-list-wrapper::-webkit-scrollbar {
        width: 6px;
    }

    .location-list-wrapper::-webkit-scrollbar-thumb {
        background-color: #000080;
        border-radius: 4px;
    }

    .location-list-wrapper::-webkit-scrollbar-track {
        background-color: #f1f1f1;
    }
}

    </style>
</head>
<body>
    <div id="world-map-popup" class="popup-overlay">
        <div class="popup-content">
            
            
            {{-- <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2000 1000" preserveAspectRatio="xMidYMid meet"> --}}

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2000 1000" preserveAspectRatio="xMidYMid meet">

                <!-- World Map Background -->
                <image href="{{ asset('images/world-map-banner_1.svg') }}" x="0" y="0" width="2000" height="1000"></image>

                <!-- Headings -->
                <text x="950" y="150" class="heading1">WELCOME TO ZAFCO</text>
                <text x="950" y="200" class="heading2">Please select your region</text>

                <!-- North America -->
                <g class="location-label" transform="translate(390, 450)">
                    <rect x="-40" y="-20" width="160" height="30" rx="15" fill="white"/>
                    <text x="40" y="-5" font-family="Montserrat" font-size="14" class="location-text" text-anchor="middle" dy=".3em">North America</text>
                    <image class="location-marker" href="{{ asset('images/location-icon.svg') }}" x="120" y="-45" width="60" height="80" data-url="https://www.zafcointernational.com/"/>
                </g>

                <!-- South America -->
                <g class="location-label" transform="translate(750, 770)">
                    <rect x="50" y="10" width="160" height="30" rx="15" fill="white"/>
                    <text x="130" y="25" font-family="Montserrat" font-size="14" class="location-text" text-anchor="middle" dy=".3em">South America</text>
                    <image class="location-marker" href="{{ asset('images/location-icon.svg') }}" x="-10" y="-30" width="60" height="80" data-url="https://www.zafcointernational.com/"/>
                </g>

                <!-- Middle East -->
                <g class="location-label" transform="translate(1040, 580)">
                    <rect x="-65" y="20" width="160" height="30" rx="15" fill="white"/>
                    <text x="10" y="35" font-family="Montserrat" font-size="14" class="location-text" text-anchor="middle" dy=".3em">Middle East</text>
                    <image class="location-marker" href="{{ asset('images/location-icon.svg') }}" x="90" y="-25" width="60" height="80" data-url="https://zafco.com/"/>
                </g>

                <!-- Europe -->
<g class="location-label" transform="translate(980, 420)">
    <rect x="-80" y="-5" width="120" height="30" rx="15" fill="white"/>
    <text x="-20" y="10" font-family="Montserrat" font-size="14" class="location-text" text-anchor="middle" dy=".3em">Europe</text>
    <image class="location-marker" href="{{ asset('images/location-icon.svg') }}" 
           x="40" y="-45" width="60" height="80" data-url="#"/>
</g>


                <!-- Africa -->
                <g class="location-label" transform="translate(1050, 700)">
                    <rect x="60" y="-10" width="110" height="30" rx="15" fill="white"/>
                    <text x="115" y="5" font-family="Montserrat" font-size="14" class="location-text" text-anchor="middle" dy=".3em">Africa</text>
                    <image class="location-marker" href="{{ asset('images/location-icon.svg') }}" x="-5" y="-35" width="60" height="80" data-url="https://zafco.com/"/>
                </g>

                <!-- Asia Pacific -->
                <g class="location-label" transform="translate(1300, 660)">
                    <rect x="45" y="-10" width="160" height="30" rx="15" fill="white"/>
                    <text x="125" y="5" font-family="Montserrat" font-size="14" class="location-text" text-anchor="middle" dy=".3em">Asia Pacific</text>
                    <image class="location-marker" href="{{ asset('images/location-icon.svg') }}" x="-15" y="-45" width="60" height="80" data-url="https://zafco.com/"/>
                </g>

                <!-- Oceania -->
                <g class="location-label" transform="translate(1435, 810)">
                    <rect x="50" y="20" width="120" height="30" rx="15" fill="white"/>
                    <text x="110" y="35" font-family="Montserrat" font-size="14" class="location-text" text-anchor="middle" dy=".3em">Oceania</text>
                    <image class="location-marker" href="{{ asset('images/location-icon.svg') }}" x="-10" y="-20" width="60" height="80" data-url="https://zafco.com/"/>
                </g>
            </svg>
<div class="location-list-wrapper">
    <ul class="location-list">
        <text style="color: #000080">Please select your region</text>
        <li><a href="https://www.zafcointernational.com/" class="location-link">North America</a></li>
        <li><a href="https://www.zafcointernational.com/" class="location-link">South America</a></li>
        <li><a href="https://zafco.com/" class="location-link">Middle East</a></li>
        <li><a href="https://zafco.com/" class="location-link">Africa</a></li>
        <li><a href="https://zafco.com/" class="location-link">Asia Pacific</a></li>
        <li><a href="https://zafco.com/" class="location-link">Oceania</a></li>
        <li><a href="https://zafco.com/" class="location-link">Europe</a></li>
    </ul>
</div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
    const popup = document.getElementById('world-map-popup');
    const body = document.body;

    popup.style.display = 'flex';
    body.classList.add('no-scroll');

    const markers = document.querySelectorAll('.location-marker');
    markers.forEach((marker) => {
        marker.addEventListener('click', function () {
            const url = marker.getAttribute('data-url');
            window.location.href = url;
        });
    });
        });
    </script>
</body>
</html>
