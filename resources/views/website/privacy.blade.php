<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy</title>
    <style>
        body {
    margin: 0;
    font-family: 'Arial', sans-serif;
}

.content-container {
    max-width: 1000px; /* Adjust the maximum width as needed */
    margin: 0 auto; /* Center the container horizontally */
    padding: 10px; /* Add padding for space on both sides */
}

.large-description {
    line-height: 1.6; /* Set the line height for better readability */
}

/* Optional: Add media query for responsiveness */
@media only screen and (max-width: 768px) {
    .content-container {
        padding: 10px; /* Adjust padding for smaller screens */
    }
}
    </style>
</head>
<body>



<section class="inner-banner banner-no-image">
        <div class="banner-caption">
          
            <p class="wow fadeInUp" >
            <div class="content-container">
    <p class="large-description">
    {!! $data->description !!}
    </p>
</div>
           
            </p>
        </div>
    </section>

</body>
</html>