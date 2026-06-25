@props([
'title' => '',
'subtitle' => ''
])

<div class="header-user">
    <div class="container">
        <h2>{{ $title }}</h2>
        <p class="lead mb-0">{{ $subtitle }}</p>
    </div>
</div>