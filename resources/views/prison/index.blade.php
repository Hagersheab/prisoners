<table border="1" cellpadding="5" callspacing="0">
    <thead>
        <tr>
            <th>name</th>
            <th>region</th>
          
</tr>
</thead>
</table>ُ
<tbody>
@foreach($prisons as $prison)
<tr>
    <td>{{$prison->name}}</td>
    <td>{{$prison->region}}</td>
    <td>
        <form action="/prisons/{{$prison->id}}" method="post" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button style="display:inline-block;">  delete</button>
</from>
</td>
</tr>
@endforeach
</tbody>
</table>