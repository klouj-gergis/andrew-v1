<x-layout>
    <h1>Your idea:</h1>
    <p>{{$idea->description}} </p>
    <a href="/ideas/{{ $idea->id }}/edit">edit</a>
</x-layout>