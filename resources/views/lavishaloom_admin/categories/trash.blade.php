@extends('lavishaloom_admin.layouts.app')

@section('content')

<style>
    .card-box {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .page-title {
        font-weight: 600;
        margin-bottom: 20px;
    }

    .btn-back {
        background: #000;
        color: #fff;
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
    }

    .category-thumb {
        width: 55px;
        height: 55px;
        object-fit: cover;
        border-radius: 8px;
    }

    .action-wrapper {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .btn-restore {
        background: #28a745;
        color: #fff;
        padding: 5px 12px;
        border-radius: 6px;
        border: none;
        font-size: 13px;
    }

    .btn-force {
        background: #dc3545;
        color: #fff;
        padding: 5px 12px;
        border-radius: 6px;
        border: none;
        font-size: 13px;
    }
</style>

<div class="card-box">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title">Deleted Categories</h4>

        <a href="{{ route('lavishaloom_admin.categories.index') }}"
           class="btn-back">
            Back
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th width="60">ID</th>
                    <th width="80">Image</th>
                    <th>Name</th>
                    <th width="120">Products</th>
                    <th width="120">GST %</th>
                    <th width="200">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($categories as $category)

                    <tr>
                        <td>{{ $category->id }}</td>

                        {{-- Image --}}
                        <td>
                            @if($category->image)
                                <img src="{{ $category->image_url }}"
                                     class="category-thumb">
                            @else
                                <img src="{{ asset('images/default-category.png') }}"
                                     class="category-thumb">
                            @endif
                        </td>

                        <td>
                            <strong>{{ $category->name }}</strong>
                        </td>

                        {{-- Products Count --}}
                        <td>
                            <span class="badge bg-info">
                                {{ $category->products_count }}
                            </span>
                        </td>

                        <td>{{ $category->gst_percentage }}%</td>

                        <td>
                            <div class="action-wrapper">

                                {{-- Restore --}}
                                <form action="{{ route('lavishaloom_admin.categories.restore', $category->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn-restore">
                                        Restore
                                    </button>
                                </form>

                                {{-- Permanent Delete --}}
                                <form action="{{ route('lavishaloom_admin.categories.forceDelete', $category->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Permanently delete this category?')"
                                            class="btn-force">
                                        Delete Permanently
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            No deleted categories found.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>
    </div>

</div>

@endsection