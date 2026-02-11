<h1>Create Prison</h1>
<form action="/prisons" method="post">
    @csrf
    <input type="text" name="name" placeholder="name">
    <input type="text" name="region" placeholder="region">
    <input type="text" name="Number_region" placeholder="Number_region">
    <input type="text" name="Number_of_prisoner" placeholder="Number_of_prisoner">

    <input type="submit" value="Create">
    
</form>