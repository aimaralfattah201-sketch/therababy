<h1>Admins</h1>
<a href="{{ url('/dashboard') }}">Back to Dashboard</a>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<ul>
    @foreach($admins as $admin)
        <li>
            {{ $admin->name }} ({{ $admin->email }})
            <a href="{{ route('admin.edit', $admin->id) }}">Edit</a>
            <form action="{{ route('admin.destroy', $admin->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </li>
    @endforeach
</ul>
