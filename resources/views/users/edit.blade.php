<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form action="{{ route('users.update',$user->id) }}" method="post">
        @csrf
        @method('PUT')
    <input type="text" name="name" id="name" value="{{ old('name',$user->name) }}">
    @error('name')
    <div style="color:red">{{ $message }}</div>
    @enderror
    <input type="email" name="email" id="email" value="{{ old('email',$user->email) }}">
    @error('email')
    <div style="color:red">{{ $message }}</div>
    @enderror
    <input type="text" name="phone" id="phone" value="{{ old('phone',$user->phone) }}">
    @error('phone')
    <div style="color:red">{{ $message }}</div>
    @enderror
    <input type="text" name="gender" id="gender" value="{{ old('gender',$user->gender) }}">
    @error('gender')
    <div style="color:red">{{ $message }}</div>
    @enderror
    <button type="submit">Update</button>

@if($errors->any())
<div>
<ul>
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif
</form>
</body>
</html>