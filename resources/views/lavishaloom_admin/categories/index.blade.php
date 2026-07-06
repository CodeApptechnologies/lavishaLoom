@extends('lavishaloom_admin.layouts.app')

@section('content')

<style>
    .card-box {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .page-title { font-weight: 600; }

    .btn-add {
        background: #000;
        color: #fff;
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
    }

    .btn-trash {
        background: #6c757d;
        color: #fff;
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
    }

    .table-modern th {
        background: #f8f9fa;
        font-weight: 600;
    }

    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .active-badge { background: #d4edda; color: #155724; }
    .inactive-badge { background: #f8d7da; color: #721c24; }

    .category-thumb {
        width: 55px;
        height: 55px;
        object-fit: cover;
        border-radius: 8px;
    }

    .bulk-bar { display: none; margin-bottom: 10px; }

    .sub-category {
        padding-left: 20px;
        font-size: 14px;
        color: #555;
    }

    .main-category {
        font-weight: 600;
    }
</style>

<div class="card-box">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title">Category Management</h4>

        <div class="d-flex gap-2">
            <a href="{{ route('lavishaloom_admin.categories.trash') }}"
               class="btn-trash">Trash</a>

            <a href="{{ route('lavishaloom_admin.categories.create') }}"
               class="btn-add">+ Add Category</a>
        </div>
    </div>

    {{-- Search --}}
    <form method="GET" action="{{ route('lavishaloom_admin.categories.index') }}" class="mb-3">
        <div class="d-flex gap-2">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search category or HSN..."
                   class="form-control"
                   style="width:250px;">

            <button type="submit" class="btn btn-dark btn-sm">Search</button>

            @if(request('search'))
                <a href="{{ route('lavishaloom_admin.categories.index') }}"
                   class="btn btn-secondary btn-sm">Reset</a>
            @endif
        </div>
    </form>

    <form id="bulkForm" method="POST" action="{{ route('lavishaloom_admin.categories.bulkDelete') }}">
        @csrf

        <div class="bulk-bar" id="bulkBar">
            <button type="submit" class="btn btn-danger btn-sm">
                Delete Selected
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-modern">
                <thead>
                    <tr>
                        <th width="40">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th width="60">ID</th>
                        <th width="80">Image</th>
                        <th>Name</th>
                        <th width="150">Parent</th>
                        <th width="110">HSN Code</th>
                        <th width="100">Products</th>
                        <th width="100">GST %</th>
                        <th width="120">Status</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($categories as $category)
                        <tr>
                            <td>
                                <input type="checkbox"
                                       name="ids[]"
                                       value="{{ $category->id }}"
                                       class="rowCheckbox">
                            </td>

                            <td>{{ $category->id }}</td>

                            <td>
                                <img src="{{ $category->image_url }}"
                                     class="category-thumb">
                            </td>

                            {{-- Name with hierarchy styling --}}
                            <td>
                                @if($category->parent_id)
                                    <span class="sub-category">
                                        ↳ {{ $category->name }}
                                    </span>
                                @else
                                    <span class="main-category">
                                        {{ $category->name }}
                                    </span>
                                @endif
                            </td>

                            {{-- Parent Column --}}
                            <td>
                                {{ $category->parent->name ?? '-' }}
                            </td>

                            <td>{{ $category->hsn_code ?? '-' }}</td>

                            <td>
                                <span class="badge bg-info">
                                    {{ $category->products_count }}
                                </span>
                            </td>

                            <td>{{ $category->gst_percentage }}%</td>

                            {{-- AJAX Toggle --}}
                            <td>
                                <span class="status-badge toggleStatus"
                                      data-id="{{ $category->id }}"
                                      style="cursor:pointer;">
                                    @if($category->status)
                                        <span class="active-badge status-badge">Active</span>
                                    @else
                                        <span class="inactive-badge status-badge">Inactive</span>
                                    @endif
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('lavishaloom_admin.categories.edit', $category->id) }}"
                                   class="btn btn-sm btn-primary">Edit</a>

                                <form action="{{ route('lavishaloom_admin.categories.destroy', $category->id) }}"
                                      method="POST"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Are you sure?')"
                                            class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="10" class="text-center">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </form>

    <div class="mt-3">
        {{ $categories->links() }}
    </div>

</div>

{{-- JS SAME AS YOUR OLD LOGIC --}}
<script>
document.getElementById('selectAll').addEventListener('change', function() {
    document.querySelectorAll('.rowCheckbox').forEach(cb => {
        cb.checked = this.checked;
    });
    toggleBulkBar();
});

document.querySelectorAll('.rowCheckbox').forEach(cb => {
    cb.addEventListener('change', toggleBulkBar);
});

function toggleBulkBar() {
    let checked = document.querySelectorAll('.rowCheckbox:checked').length;
    document.getElementById('bulkBar').style.display =
        checked > 0 ? 'block' : 'none';
}

document.querySelectorAll('.toggleStatus').forEach(item => {
    item.addEventListener('click', function() {

        let id = this.dataset.id;

        fetch(`/lavishaloom-admin/categories/${id}/toggle-status`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status) {
                this.innerHTML =
                    '<span class="active-badge status-badge">Active</span>';
            } else {
                this.innerHTML =
                    '<span class="inactive-badge status-badge">Inactive</span>';
            }
        });

    });
});
</script>

@endsection