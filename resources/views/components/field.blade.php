@props(['label', 'name', 'type' => 'text', 'value' => null, 'options' => null, 'hint' => null])
@php $id = 'f_'.str_replace(['[', ']', '.'], '_', $name); $old = old($name, $value); @endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="label">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" {{ $attributes->except('class')->merge(['rows' => 4])->class(['input', 'border-danger' => $errors->has($name)]) }}>{{ $old }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" {{ $attributes->except('class')->class(['input', 'border-danger' => $errors->has($name)]) }}>
            @foreach ($options as $val => $text)
                <option value="{{ $val }}" @selected((string) $old === (string) $val)>{{ $text }}</option>
            @endforeach
        </select>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : $old }}" {{ $attributes->except('class')->class(['input', 'border-danger' => $errors->has($name)]) }}>
    @endif
    @error($name)<p class="mt-1.5 text-xs text-danger">{{ $message }}</p>@enderror
    @if ($hint && ! $errors->has($name))<p class="mt-1.5 text-xs text-muted">{{ $hint }}</p>@endif
</div>
