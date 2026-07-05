@php
$fruits = ['Apple', 'Banana', 'Cherry', 'Date', 'Elderberry'];
@endphp

<script>
    const fruits = @json($fruits);
    console.log(fruits);
</script>