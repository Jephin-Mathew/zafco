<x-app-layout>
    <div class="car"></div>
    <div class="card mb-4">
        <div class="card-header"><strong>Sub Products</strong>
            <a href="{{ route('admin.sub-products.create') }}" class="btn btn-sm btn-primary">
                Create
            </a>	
        </div>
        <div class="card-body">
            <div class="example">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Parent Product</th>
                            <th scope="col">Title 1</th>
                            {{-- <th scope="col">Title 2</th> --}}
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subProducts as $subProduct)
                        <tr>
                            <td>{{ $subProduct->id }}</td>
                            <td>{{ $subProduct->product->title ?? 'N/A' }}</td> <!-- Parent Product Title -->
                            <td>{{ $subProduct->title_1 ?? 'N/A' }}</td> <!-- Sub-product Title 1 -->
                            {{-- <td>{{ $subProduct->title_2 ?? 'N/A' }}</td> <!-- Sub-product Title 2 --> --}}
                            <td>
                                <a href="{{ route('admin.sub-products.edit', $subProduct->id) }}" class="btn btn-primary">Edit</a>
                                {{-- <form action="{{ route('admin.sub-products.destroy', $subProduct->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form> --}}
                                <form action="{{ route('admin.sub-products.destroy', $subProduct->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                                
                            </td>
                        </tr>
                        @endforeach
                        
                    </tbody>
                </table>
                {{ $subProducts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>