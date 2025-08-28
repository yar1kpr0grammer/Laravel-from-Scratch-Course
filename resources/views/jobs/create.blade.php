<x-layout>
    <h1>Create new job</h1>
    <form action="/jobs" method="POST">
        @csrf <!-- Отключение защиты от XSS иначе 419 ошибка-->
        <input 
            type="text" 
            name="title" 
            placeholder="title" 
            value="{{old('title')}}" 
        />
        @error('title')
            <div class="text-red-500 mt-2 tesx-sm">{{$message}}</div>
        @enderror

        <input 
            type="text" 
            name="description" 
            placeholder="description" 
            value="{{old('description')}}" 
        />
        @error('description')
            <div class="text-red-500 mt-2 tesx-sm">{{$message}}</div>
        @enderror
        <button type="submit">Submit</button>
    </form>
</x-layout>