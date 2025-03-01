<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .video-container {
            text-align: center;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .subtitle {
            margin-top: 50px;
            font-size: 1.5rem;
            padding: 0 15px;
        }

        .responsive-iframe {
            width: 100%;
            aspect-ratio: 16/9;
            margin-top: 20px;
        }

        /* For larger screens */
        @media screen and (min-width: 1200px) {
            .responsive-iframe {
                height: 600px;
            }
        }

        /* For tablets and below */
        @media screen and (max-width: 1199px) {
            .subtitle {
                font-size: 1.25rem;
            }
        }

        /* For mobile devices */
        @media screen and (max-width: 767px) {
            .subtitle {
                font-size: 1.1rem;
                margin-top: 30px;
            }
        }
    </style>
</head>
<body>
    <x-website-layout>
        <div class="video-container">
            <h3 class="subtitle wow fadeInDown">Watch the webshop tutorial below to log in and place orders</h3>
            <iframe 
                class="responsive-iframe"
                src="https://www.youtube.com/embed/hVbQz2KEQbk?si=WScatFcaWFhrh5VQ" 
                title="Test" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen>
            </iframe>
        </div>
    </x-website-layout>
</body>
</html>