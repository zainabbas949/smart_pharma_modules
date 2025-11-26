<h2>Search Medicine</h2>
<form method='post' action='/medicine/search'>@csrf<input name='query'><button>Search</button></form>
@if(isset($med)) @foreach($med as $m)<p>{{ $m->name }}</p>@endforeach @endif