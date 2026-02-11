<!-- <h1>Prisoners</h1>
<ul>
-->

@extends('layouts.app')
@section('title','قائمة سجين')
@section('content')
    <table border="1" cellpadding="5" callspacing="0">
        <thead>
            <tr>
                <th>Frist name</th>
                <th>Last name</th>
                <th> Action </th>
</tr>
</thead>
</table>ُ
<tbody>
    @foreach($prisoners as $prisoner)
    <tr>
        <td>{{$prisoner->frist_name}}</td>
        <td>{{$prisoner->last_name}}</td>
        <td>
            <form action="/prisoners/{{$prisoner->id}}" method="post" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button style="display:inline-block;">  delete</button>
</from>
</td>
</tr>
@endforeach
</tbody>
</table>

@endsection
