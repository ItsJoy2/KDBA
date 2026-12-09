
@php
    $record = $record ?? null;
@endphp

<div class="row g-3">
    @foreach ($resource['fields'] as $field)
        @php
            $name = $field['name'];
            $type = $field['type'] ?? 'text';
            $label = $field['label'] ?? \Illuminate\Support\Str::headline($name);
            $value = old($name, data_get($record, $name));
            $required = $field['required'] ?? false;
            $errorKey = $field['error_key'] ?? $name;
        @endphp

        <div class="{{ $field['wrapper'] ?? 'col-md-6' }}">
            @if ($type !== 'checkbox')
                <label for="{{ $name }}" class="form-label">
                    {{ $label }}

                    @if ($required)
                        <span class="text-danger">*</span>
                    @endif
                </label>
            @endif

            @switch($type)
                @case('textarea')
                    <textarea
                        name="{{ $name }}"
                        id="{{ $name }}"
                        rows="{{ $field['rows'] ?? 4 }}"
                        class="form-control @error($errorKey) is-invalid @enderror"
                        @required($required)
                    >{{ $value }}</textarea>
                    @break

                @case('select')
                    <select
                        name="{{ $name }}"
                        id="{{ $name }}"
                        class="form-select @error($errorKey) is-invalid @enderror"
                        @required($required)
                    >
                        <option value="">Select {{ strtolower($label) }}</option>

                        @foreach (($field['options'] ?? []) as $optionValue => $optionLabel)
                            <option value="{{ $optionValue }}"
                                @selected((string) $value === (string) $optionValue)>
                                {{ $optionLabel }}
                            </option>
                        @endforeach
                    </select>
                    @break

                @case('checkbox')
                    <div class="form-check mt-2">
                        <input
                            type="hidden"
                            name="{{ $name }}"
                            value="0">

                        <input
                            type="checkbox"
                            name="{{ $name }}"
                            id="{{ $name }}"
                            value="1"
                            class="form-check-input @error($errorKey) is-invalid @enderror"
                            @checked((bool) $value)
                        >

                        <label class="form-check-label" for="{{ $name }}">
                            {{ $label }}
                        </label>
                    </div>
                    @break

                @case('file')
                    <input
                        type="file"
                        name="{{ $name }}"
                        id="{{ $name }}"
                        class="form-control @error($errorKey) is-invalid @enderror"
                        accept="{{ $field['accept'] ?? 'image/*' }}"
                        @required($required && !$record)
                    >

                    @if ($record && $value)
                        <div class="mt-2">
                            <a href="{{ asset('storage/' . $value) }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                View current file
                            </a>
                        </div>
                    @endif
                    @break

                @default
                    <input
                        type="{{ $type }}"
                        name="{{ $name }}"
                        id="{{ $name }}"
                        value="{{ $value }}"
                        class="form-control @error($errorKey) is-invalid @enderror"
                        @required($required)
                        @if (isset($field['step'])) step="{{ $field['step'] }}" @endif
                        @if (isset($field['min'])) min="{{ $field['min'] }}" @endif
                        @if (isset($field['max'])) max="{{ $field['max'] }}" @endif
                    >
            @endswitch

            @error($errorKey)
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror

            @if (!empty($field['help']))
                <small class="form-text text-muted">
                    {{ $field['help'] }}
                </small>
            @endif
        </div>
    @endforeach
</div>
