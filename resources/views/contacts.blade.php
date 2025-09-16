<div class="col-8">
    <!--Pasted-->
    <h4 align="center">Contact List</h4>
    <table class="table">   
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Mobile</th>
      <th scope="col">Operation</th>
    </tr>
  </thead>
  <tbody>
    @foreach($data as $item)
    <tr>
      <th scope="row">{{$loop->iteration}}</th>
      <td>{{$item->name}}</td>
      <td>{{$item->email}}</td>
      <td>{{$item->mobile}}</td>
      <td><a href="{{url('deletedata/'.$item->id)}}">Delete</a>/<a href="{{url('editdata/'.$item->id)}}">Edit</a></td>
    </tr>
    @endforeach
  </tbody>
</table>
    <!--Pasted-->
</div>