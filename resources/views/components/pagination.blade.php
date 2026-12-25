@props(['data'])
@if (is_object($data) && method_exists($data, 'links'))
    <div class="mt-3">{{ $data->withQueryString()->links() }}</div>
@endif
