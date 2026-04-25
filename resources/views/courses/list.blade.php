<p>Affichage de la lise des cours</p>
@foreach($courses as $course)


    <li>{{ $course }}</li>


@endforeach


{{-- @for ($i = 0; $i < count($courses); $i)
    {{ $courses[$i] }}

@endfor --}}
