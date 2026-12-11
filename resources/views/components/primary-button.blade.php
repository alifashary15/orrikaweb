<button {{ $attributes->merge(['type' => 'submit', 'class' => 'o-btn']) }}>
    {{ $slot }}
</button>
