<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form action="{{ route('users.add') }}" method="post">
        @csrf
        @method('post')
    <input type="text" name="name" id="name" placeholder="name" value="{{ old('name') }}">
    @error('name')
    <div style="color:red;">{{ $message }}</div>
    @enderror
    <input type="email" name="email" id="email" placeholder="email" value="{{ old('email') }}">
    @error('email')
    <div style="color:red;">{{ $message }}</div>
    @enderror
    <input type="text" name="phone" id="phone" placeholder="phone" value="{{ old('phone') }}">
    @error('phone')
    <div style="color:red;">{{ $message }}</div>
    @enderror
    <input type="text" name="gender" id="gender" placeholder="gender" value="{{ old('gender') }}">
    @error('gender')
    <div style="color:red;">{{ $message }}</div>
    @enderror
    <input type="submit" value="add user">
    @if($errors->any())
    <div>
        <ul>
            @foreach($errors->all() as $error)
            <li>
                {{ $error }}
            </li>
            @endforeach
        </ul>
    </div>
    @endif

</form>
</body>
</html>