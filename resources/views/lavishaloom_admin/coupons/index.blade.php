@extends('lavishaloom_admin.layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Coupons</h4>

        <a href="{{ route('lavishaloom_admin.coupons.create') }}"
           class="btn btn-primary">
            Add Coupon
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Active</th>
                        <th>Show on Home</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($coupons as $coupon)

                        <tr>
                            <td>{{ $coupon->id }}</td>
                            <td>{{ $coupon->title }}</td>

                            <td>
                                @if($coupon->image)
                                    <img src="{{ asset('storage/'.$coupon->image) }}"
                                         width="120">
                                @endif
                            </td>

                            <td>
                                {{ $coupon->is_active ? 'Yes' : 'No' }}
                            </td>

                            <td>
                                {{ $coupon->show_on_home ? 'Yes' : 'No' }}
                            </td>

                            <td>
                                <a href="{{ route('lavishaloom_admin.coupons.edit', $coupon->id) }}"
                                   class="btn btn-sm btn-warning">
                                   Edit
                                </a>

                                <form action="{{ route('lavishaloom_admin.coupons.destroy', $coupon->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                No coupons found.
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $coupons->links() }}
            </div>

        </div>
    </div>

</div>

@endsection