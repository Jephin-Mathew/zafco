{{-- 
 <x-app-layout>
    <div class="card mb-4">
        <div class="card-header">
            <strong>Wallpapers</strong>
            <a href="{{ route('admin.wallpaper.create') }}" class="btn btn-sm btn-primary">Create</a>
            <a href="{{ route('wallpapers.index') }}" class="btn btn-sm btn-primary">Gallery</a>
        </div>
        <div class="card-body">
            <div class="example">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title</th>
                            <th scope="col">Image</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($wallpaper as $key => $wallpaper)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $wallpaper->title }}</td>
                                <td>
                                    <img src="{{ url('/images') }}/{{ $wallpaper->image }}" width="150px" height="150px">
                                </td>
                                <td>
                                    <!-- Share Button -->
                                    <button class="btn btn-info" onclick="copyImageUrl('{{ url('/images') }}/{{ $wallpaper->image }}')">Share</button>

                                    <!-- Edit Button -->
                                    <a class="btn btn-primary" href="{{ route('admin.wallpaper.edit', $wallpaper->id) }}">Edit</a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.wallpaper.destroy', $wallpaper->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No record found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    function copyImageUrl(url) {
        navigator.clipboard.writeText(url);
        alert('Image URL copied to clipboard!');
    }
</script> --}}


<x-app-layout>
    <div class="card mb-4">
        <div class="card-header">
            <strong>Wallpapers</strong>
            <a href="{{ route('admin.wallpaper.create') }}" class="btn btn-sm btn-primary">Create</a>
            <a href="{{ route('wallpapers.index') }}" class="btn btn-sm btn-primary">Gallery</a>
        </div>
        <div class="card-body">
            <div class="example">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title</th>
                            <th scope="col">Image</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($wallpaper as $key => $wallpaper)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $wallpaper->title }}</td>
                                <td>
                                    <img src="{{ url('/images') }}/{{ $wallpaper->image }}" width="150px" height="150px">
                                </td>
                                <td>
                                    <!-- Share Button -->
                                    <button class="btn btn-info" onclick="copyImageUrl('{{ url('/images') }}/{{ $wallpaper->image }}')">Share</button>

                                    <!-- Edit Button -->
                                    <a class="btn btn-primary" href="{{ route('admin.wallpaper.edit', $wallpaper->id) }}">Edit</a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.wallpaper.destroy', $wallpaper->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No record found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div aria-live="polite" aria-atomic="true" class="position-fixed" style="top: 10rem; right: 1rem; z-index: 1050; color:#4CBB17">
        <div id="copyToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-body">
                Image URL copied to clipboard!
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    function copyImageUrl(url) {
        navigator.clipboard.writeText(url).then(function() {
            showToast();
        }, function(err) {
            console.error('Async: Could not copy text: ', err);
        });
    }

    function showToast() {
        const toastElement = document.getElementById('copyToast');
        const toast = new bootstrap.Toast(toastElement, { delay: 500 });
        toast.show();
    }
</script>

<!-- Bootstrap JS and Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
