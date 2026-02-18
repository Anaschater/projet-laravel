<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>

<h1>Nos Articles :</h1>
@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif
<a href="{{ route('add') }}">
    <button> Ajouter</button>
</a>
<ul>
    @foreach ($articles as $article)
        <li>
            <a href="{{$article->id}}">
                {{$article->title}}
            </a>
            <a href="{{ route('edit', $article->id) }}">
                <button> Modifier</button>
            </a>
            <a href="{{ route('supprimer', $article->id) }}">
                <button onclick="return confirm('Es-tu sûr de vouloir supprimer cet article ?')"> Supprimer</button>
            </a>
        </li>
    @endforeach
</ul>

</body>
</html>
