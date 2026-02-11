<h1>Edit Prisoner</h1>

@if ($errors->any())
  <div style="color:red">
    <ul>
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="/prisons/{{ $prison->id }}">
  @csrf
  @method('PUT')

  <input  name="name" value="{{ old('name', $prison->name) }}"><br>
    <input  name="region" value="{{ old('region', $prison->region) }}"><br>
    <input  name="Number_region" value="{{ old('Number_region', $prison->Number_region) }}"><br>
    <input  name="Number_of_prisoner" value="{{ old('Number_of_prisoner', $prison->Number_of_prisoner) }}"><br>

  <button>Update</button>
</form>