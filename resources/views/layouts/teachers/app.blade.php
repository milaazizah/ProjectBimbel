<!DOCTYPE html>
<html lang="id">

<head>
    @include('layouts.teachers.bootstrap')

    @include('layouts.teachers.css')

    <title>Dashboard Guru</title>
</head>

<body>
    @include('layouts.teachers.sidebar')
    
    {{-- ====================== WRAPPER KONTEN ========================= --}}
    <div class="content">
        @yield('content')
    </div>
    @include('layouts.teachers.js')

</body>
</html>
