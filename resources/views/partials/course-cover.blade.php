@php($capa = $curso->coverUrl())
@if ($capa)
    <div class="cover has-img" style="background-image:url('{{ $capa }}')">
        <span class="cover-tag">{{ $curso->category }}</span>
    </div>
@else
    <div class="cover">{{ $curso->category }}</div>
@endif
