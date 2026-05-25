<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-danger btn-icon btn-delete-icon']) }}>
    {{ $slot }}
</button>
