<!DOCTYPE html>

<h1>Users Home Page</h1>

<a href="{{ route('users.create') }}">Add Users</a>
@foreach ($users as $user )
<p>
{{ $user->name }} - {{ $user->email }} - {{ $user->phone }} - {{$user->gender}}

<a href="{{ route('users.edit',$user->id) }}">edit</a>

<form action="{{ route('users.delete',$user->id) }}" method="post">
    @csrf
    @method('delete')
    <button type="submit">Delete User</button>

</form>

</p>

@endforeach

</html>