<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <link rel="icon" type="image/webp" href="https://ibu-assets.bicol-u.edu.ph/assets/img/branding/seal/Bicol_University.webp">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">

        <title>ARISE | Albay Digital Tourism Resource Repository</title>

        @vite(['resources/js/app.js'])
        @inertiaHead
    </head>
    <body class="bg-cool-white">
        @inertia
    </body>
</html>