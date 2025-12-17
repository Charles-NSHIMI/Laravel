@extends('layouts.app')
 
@section('content')

<div class="content content-wrapper">
  <h2 class="card-header">LISTE DES PRODUITS ENREGISTRES</h2>
  <div class="card-body">
        
@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>{{ $message }}</strong>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a class="btn btn-success btn-sm" href="{{ route('products.create') }}"> <i class="fa fa-plus"></i> Create New Product</a>
        </div>
<div class="table-responsive">
        <table class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th width="80px">No</th>
                    <th>Name</th>
                    <th>Details</th>
                    <th width="250px">Action</th>
                </tr>
            </thead>

            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ ++$i }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->detail }}</td>
                    <td>
                        <a zclass="btn btn-info btn-sm" href="{{ route('products.show',$product->id) }}"><i class="fa-solid fa-list"></i> Show</a>
                        <a class="btn btn-primary btn-sm" href="{{ route('products.edit',$product->id) }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                        <a class="btn btn-danger btn-sm" href="/destroy/{{$product->id}}" onclick="return confirm('Are you sure to delete?');"><i class="fa-solid fa-trash"></i> Delete</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Pas de produits enregistré.</td>
                </tr>
            @endforelse
            </tbody>

        </table>
  </div>    
        {!! $products->links() !!}

  </div>
</div>  
@endsection