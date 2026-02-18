
<h2>modifier un article</h2>

<form action="{{ route('save',$article->id)}}" method="POST">
    @csrf

    <label>Titre</label><br>
    <input type="text" name="title" value="{{$article->title}}"><br><br>

    <label>Contenu</label><br>
    <input name="content"  value="{{$article->content}}"><br><br>
    <label>type partage</label><br>
    <select name="typePartage">
        <option value="public" @selected($article->typePartage=="public")>public</option>
        <option value="private"  @selected($article->typePartage=="private")>private</option>
    </select><br>
    <button type="submit">Enregistrer</button>
</form>
