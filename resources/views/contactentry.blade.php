@include('include.header')
<div class="container">
    <div class="row">
        <div class="col-4 card mt-3">
    <form method="post" action="{{url('insertdata');}}" >
            @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
             @endif
        @csrf
        <h4 align="center">Contact Entry</h4>
    <div class="form-group mb-3">
    <label>Name</label>
    <input type="text" name="txtName" class="form-control">
    </div>
    <div class="form-group mb-3">
    <label>Email</label>
    <input type="text" name="txtEmail" class="form-control" >
    </div>
    <div class="form-group mb-3">
    <label>Mobile</label>
    <input type="text" name="txtMobile" class="form-control" >
    </div>
    <input type="submit" class="btn btn-dark w-100" value="Enter">
    </form>
</div>

     @include('contacts')  
        
    </div>

</div>


