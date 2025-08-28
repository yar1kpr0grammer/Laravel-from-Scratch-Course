<x-layout>
    <ul>
        @forelse ($jobs as $job)
            <li>
                <a href="{{route('jobs.show', $job->id)}}">
                    {{$loop->index}} - {{$job['title']}}
                </a>
            </li>
        @empty
            <h2>No jobs avalible</h2>
        @endforelse  
    </ul>
</x-layout>