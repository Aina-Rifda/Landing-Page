@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-stone-300 focus:border-emerald-700 focus:ring-emerald-700 rounded-xl shadow-sm text-stone-900']) }}>
