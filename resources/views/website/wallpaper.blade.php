{{-- <x-website-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Wallpapers') }}
        </h2>
    </x-slot>

    <section class="py-4">
        <div class="container">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                @forelse ($wallpapers as $wallpaper)
                    <div class="col">
                        <div class="card shadow-sm">
                            <a href="{{ url('/images/' . $wallpaper->image) }}" target="_blank">
                                <img src="{{ url('/images/' . $wallpaper->image) }}" class="card-img-top" alt="{{ $wallpaper->title }}">
                            </a>
                            <div class="card-body">
                                <h5 class="card-title">{{ $wallpaper->title }}</h5>
                                <a href="{{ route('wallpapers.download', $wallpaper->id) }}" class="btn btn-primary btn-sm" download>Download</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center">No wallpapers found.</p>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $wallpapers->links('pagination::bootstrap-4') }} <!-- Specify Bootstrap 4 pagination view -->
            </div>
        </div>
    </section>
</x-website-layout> --}}


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallpapers</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-light py-3">
        <div class="container">
            <h2 class="font-weight-bold text-gray-800">
                Wallpapers
            </h2>
        </div>
    </header>

    <section class="py-4">
        <div class="container">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
                @forelse ($wallpapers as $wallpaper)
                    <div class="col mb-4">
                        <div class="card shadow-sm">
                            <a href="{{ url('/images/' . $wallpaper->image) }}" target="_blank">
                                <img src="{{ url('/images/' . $wallpaper->image) }}" class="card-img-top" alt="{{ $wallpaper->title }}">
                            </a>
                            <div class="card-body">
                                <h5 class="card-title">{{ $wallpaper->title }}</h5>
                                <a href="{{ route('wallpapers.download', $wallpaper->id) }}" class="btn btn-link btn-sm">Download</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center col-12">No wallpapers found.</p>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $wallpapers->links('pagination::bootstrap-4') }} <!-- Specify Bootstrap 4 pagination view -->
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

