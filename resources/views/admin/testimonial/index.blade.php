<x-app-layout>
    <div class="card mb-4">
        <div class="card-header">
            <strong>Testimonials</strong>
            <a href="{{ route('admin.testimonial.create') }}" class="btn btn-sm btn-primary">
                Create
            </a>
        </div>
        <div class="card-body">
            <div class="example">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Position</th>
                            <th scope="col">Image</th>
                            <th scope="col">Logo</th>
                            <th scope="col">Published</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($testimonial as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->position }}</td>
                                <td>
                                    @if($item->image)
                                        <img src='{{ url("/uploads") }}/{{ $item->image }}' width="150px" height="150px">
                                    @else
                                        <span>No image</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->logo)
                                        <img src='{{ url("/uploads") }}/{{ $item->logo }}' width="100px" height="100px">
                                    @else
                                        <span>No logo</span>
                                    @endif
                                </td>
                                <td>{{ $item->status ? "Yes" : "No" }}</td>
                                <td>
                                    <a class="btn btn-primary" href="{{ route('admin.testimonial.edit', $item->id) }}">Edit</a>
                                    <a class="btn btn-danger" href="{{ route('admin.testimonial.destroy', $item->id) }}">Delete</i></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">No record found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
