<x-app-layout>
    <div class="card mb-4">
        <div class="card-header"><strong>Banner Buttons</strong>
            <a href="{{ route('admin.banner_button.create') }}" class="btn btn-sm btn-primary">Create</a>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Text 1</th>
                        <th>Link 1</th>
                        <th>Text 2</th>
                        <th>Link 2</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($buttons as $key => $button)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $button->title }}</td>
                            <td>{{ $button->link }}</td>
                            <td>{{ $button->title_2 }}</td>
                            <td>{{ $button->link_2 }}</td>
                            <td>
                                <a class="btn btn-primary" href="{{ route('admin.banner_button.edit', $button->id) }}">Edit</a>
                                <form action="{{ route('admin.banner_button.destroy', $button->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">No record found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>