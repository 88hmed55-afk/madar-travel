@props([
    'name' => '',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'options' => [],
    'required' => false,
    'help' => null,
    'placeholder' => null,
    'rows' => 4,
    'accept' => null,
    'step' => null,
    'min' => null,
    'max' => null,
])

@php
    $fieldId = 'field-'.str_replace(['[', ']', '.'], '-', $name);
    $fieldValue = old($name, $value);
    $hasError = ($errors ?? null)?->has($name) ?? false;
    $extraClass = (string) $attributes->get('class', '');
    $controlClass = trim('input '.$extraClass.($hasError ? ' input-error' : ''));
@endphp

<div class="{{ $type === 'checkbox' ? 'flex items-start gap-3' : '' }}">
    @if ($type !== 'checkbox')
        @if ($label)
            <label class="control-label" for="{{ $fieldId }}">
                {{ $label }} @if ($required)<span class="text-accent font-bold" aria-hidden="true">*</span>@endif
            </label>
        @endif
    @endif

    @switch($type)
        @case('textarea')
            <textarea id="{{ $fieldId }}" name="{{ $name }}" rows="{{ $rows }}"
                      @if ($required) required @endif
                      @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                      class="{{ $controlClass }}">{{ $fieldValue }}</textarea>
            @break

        @case('select')
            <select id="{{ $fieldId }}" name="{{ $name }}"
                    @if ($required) required @endif
                    class="{{ $controlClass }}">
                <option value="">{{ __('messages.admin.form.select') }}</option>
                @foreach ($options as $optionKey => $option)
                    @php
                        if (is_object($option)) {
                            $optionValue = $option->id ?? $option->value ?? $option->code ?? $optionKey;
                            $optionLabel = $option->name ?? $option->title ?? $option->label ?? $optionValue;
                        } elseif (is_array($option)) {
                            $optionValue = $option['value'] ?? $optionKey;
                            $optionLabel = $option['label'] ?? $optionValue;
                        } elseif (is_int($optionKey) || is_numeric($optionKey)) {
                            $optionValue = $option;
                            $optionLabel = $option;
                        } else {
                            $optionValue = $optionKey;
                            $optionLabel = $option;
                        }
                    @endphp
                    <option value="{{ $optionValue }}" @selected((string) $fieldValue === (string) $optionValue)>{{ $optionLabel }}</option>
                @endforeach
            </select>
            @break

        @case('checkbox')
            <input type="hidden" name="{{ $name }}" value="0">
            <input id="{{ $fieldId }}" type="checkbox" name="{{ $name }}" value="1"
                   @if ($required) required @endif
                   @checked((bool) $fieldValue)
                   class="mt-1 size-4 rounded border-border-card text-accent focus:ring-accent/20">
            @if ($label)
                <label for="{{ $fieldId }}" class="text-sm font-medium text-body cursor-pointer">{{ $label }}</label>
            @endif
            @break

        @case('file')
            <input id="{{ $fieldId }}" type="file" name="{{ $name }}"
                   @if ($required) required @endif
                   @if ($accept) accept="{{ $accept }}" @endif
                   class="block w-full text-sm text-muted file:me-4 file:border-0 file:rounded-md file:bg-accent/15 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-accent hover:file:bg-accent/25">
            @break

        @case('date')
            <input id="{{ $fieldId }}" type="date" name="{{ $name }}" value="{{ $fieldValue }}"
                   @if ($required) required @endif
                   @if ($min) min="{{ $min }}" @endif
                   @if ($max) max="{{ $max }}" @endif
                   class="{{ $controlClass }}">
            @break

        @case('number')
            <input id="{{ $fieldId }}" type="number" name="{{ $name }}" value="{{ $fieldValue }}"
                   @if ($required) required @endif
                   @if ($step) step="{{ $step }}" @endif
                   @if ($min !== null) min="{{ $min }}" @endif
                   @if ($max !== null) max="{{ $max }}" @endif
                   class="{{ $controlClass }}">
            @break

        @default
            <input id="{{ $fieldId }}" type="{{ $type }}" name="{{ $name }}" value="{{ $fieldValue }}"
                   @if ($required) required @endif
                   @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                   autocomplete="{{ $type === 'email' ? 'email' : ($type === 'tel' ? 'tel' : 'off') }}"
                   class="{{ $controlClass }}">
    @endswitch

    @if ($help)
        <p class="help-text">{{ $help }}</p>
    @endif
    @error($name)
        <p class="field-error" role="alert">{{ $message }}</p>
    @enderror
</div>
