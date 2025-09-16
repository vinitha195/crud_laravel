@include('include.header')
<div class="container">
    <div class="row">
        <div class="col-4 card">
    <form method="post" action="{{url('/updatedata/'.$data->id);}}">
            @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
             @endif
        @csrf
    <input type="hidden" name="txtId" value="{{$data->id}}">
    <div class="form-group mb-3">
    <label>Name</label>
    <input type="text" name="txtName" class="form-control" value="{{$data->name}}">
    </div>
    <div class="form-group mb-3">
    <label>Email</label>
    <input type="text" name="txtEmail" class="form-control" value="{{$data->email}}">
    </div>
    <div class="form-group mb-3">
    <label>Mobile</label>
    <input type="text" name="txtMobile" class="form-control" value="{{$data->mobile}}">
    </div>
    <input type="submit" class="btn btn-dark w-100" value="Enter">
    </form>
</div>

       
        
    </div>

</div>


