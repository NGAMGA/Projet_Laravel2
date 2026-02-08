<h1>Create a Todo</h1>
<form action="{{ route('todo.store') }}" method="post">
    @include('todo.form')
</form>