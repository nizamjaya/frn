@props(['name'])

@if(view()->exists("components.icons.$name"))
    <x-dynamic-component :component="'icons.'.$name" {{ $attributes }} />
@else
    <span {{ $attributes->merge(['class' => 'text-red-500']) }} title="Icon '{{ $name }}' not found">?</span>
@endif
