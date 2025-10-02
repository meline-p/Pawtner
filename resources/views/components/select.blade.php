@props([
    'disabled' => false,
    'options' => [],
    'selected' => null,
    'messages' => null,
])

<div class="flex flex-col space-y-1">
    <select @disabled($disabled)
        {{ $attributes->merge([
            'class' => 'border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300
                                focus:border-indigo-500 dark:focus:border-indigo-600
                                focus:ring-indigo-500 dark:focus:ring-indigo-600
                                rounded-md shadow-sm',
        ]) }}>
        @foreach ($options as $value => $label)
            <option value="{{ $value }}" @selected($value == $selected)>
                {{ $label }}
            </option>
        @endforeach
    </select>

    @if ($messages)
        <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
            @foreach ((array) $messages as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif
</div>
