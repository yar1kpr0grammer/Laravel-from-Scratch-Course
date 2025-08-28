<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$title ?? 'default title'}}</title>
    @vite('resources/css/app.css')
</head>
<body>
    <x-header title="Workopia"/>
    <x-navbar>
        <x-nav-link url="/" :active="request()->is('/')" activeClass="font-semibold">Home</x-nav-link>
        <x-nav-link url="/jobs" :active="request()->is('jobs')" activeClass="font-semibold">Jobs</x-nav-link>
        <x-nav-link url="/jobs/create" :active="request()->is('jobs/create')" activeClass="font-semibold">Create Job</x-nav-link>
    </x-navbar>
    <x-hero/>
    <main>
        {{$slot}}
    </main>
</body>
</html>