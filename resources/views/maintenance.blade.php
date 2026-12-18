<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.google-tag')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Under Maintenance - Handicraft Nepal NP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        h1 { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#FDFBF7] h-screen flex flex-col justify-center items-center text-center px-4">
    <div class="max-w-md">
        <h1 class="text-4xl md:text-5xl font-bold text-[#2E594A] mb-4">We'll be back soon</h1>
        <p class="text-truffle-extra-dark mb-8">
            Our store is currently undergoing scheduled maintenance to improve your experience. 
            We apologize for the inconvenience and appreciate your patience.
        </p>
        <div class="w-16 h-1 bg-[#D4AF37] mx-auto"></div>
        <p class="mt-8 text-sm text-truffle-extra-dark/70">&copy; {{ date('Y') }} Handicraft Nepal</p>
    </div>
</body>
</html>
