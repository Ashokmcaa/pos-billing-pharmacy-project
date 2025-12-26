@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Bill List</h2>

        <a href="{{ route('bills.create') }}" class="btn btn-primary mb-3">+ Add New Bill</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Bill No</th>
                    <th>Date</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bills as $bill)
                    <tr>
                        <td>{{ $bill->bill_no }}</td>
                        <td>{{ $bill->date }}</td>
                        <td>{{ $bill->total }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No Bills Found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
