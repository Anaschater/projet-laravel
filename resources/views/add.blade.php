
<h2>Ajouter un article</h2>

<form action="{{ route('store') }}" method="POST">
@csrf

<label>Titre</label><br>
<input type="text" name="title"><br><br>

<label>Contenu</label><br>
<textarea name="content"></textarea><br><br>
    <label>type partage</label><br>
    <select name="typePartage">
        <option value="public">public</option>
        <option value="private">private</option>
    </select><br>
<button type="submit">Enregistrer</button>
</form>
