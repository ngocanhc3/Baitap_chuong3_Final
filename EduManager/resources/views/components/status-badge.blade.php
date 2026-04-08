@props(['status'])

<span {{ $attributes->merge(['class' => 'badge bg-' . ($status === 'published' ? 'success' : 'secondary')]) }}>
    {{ $status === 'published' ? 'Đã xuất bản' : 'Nháp' }}
</span>
