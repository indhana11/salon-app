@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-200 focus:border-pink-500 focus:ring-pink-300 rounded-md shadow-sm bg-white']) }}>
