@extends('layouts.app')
@section('content')
    <div class="container">
        <h2>Create Bill</h2>
        <form action="{{ route('bills.store') }}" method="POST">
            @csrf
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody id="bill-items">
                    <tr>
                        <td>
                            {{-- <select name="products[0][id]" class="form-control">
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} - {{ $product->selling_price }}
                                    </option>
                                @endforeach
                            </select> --}}
                            <select name="products[0][id]" class="form-control">
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} - {{ $product->selling_price }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="number" name="products[0][quantity]" class="form-control" value="1"
                                min="1"></td>
                        <td><span class="price">0</span></td>
                        <td><span class="total">0</span></td>
                    </tr>
                </tbody>
            </table>
            <input type="number" name="discount" placeholder="Discount" class="form-control my-2">
            <button type="submit" class="btn btn-primary">Generate Bill</button>
        </form>
    </div>
@endsection
