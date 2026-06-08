<x-layout>
    <form method="POST" action="/ideas  ">
        @csrf
        <div class="col-span-full">
            <label for="description" class="block text-xl font-meduim text-white">Your Idea</label>
            <div class="mt-2">
                <textarea id="description" name="description" rows="3" class="block w-full rounded-md bg-white/5 p-3"></textarea>
            </div>
            <p class="mt-3 text-sm/6 text-gray-400">Have an idea?...</p>
        </div>
        
  <div class="mt-6 flex items-center justify-end gap-x-6">
    <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Save</button>
  </div>
    </form>
    @if($ideas->count())
        <div class="mt-6 h-fit">
    <h2 class="text-2xl font-bold mt-6">Your Ideas</h2>
    <ul class="my-4 space-y-2">
        @foreach ($ideas as $idea)
            <li class="bg-gray-800 p-4 rounded-md">{{ $idea->description }}</li>
        @endforeach
    </ul>
        <a href="/delete-ideas" class="rounded-md bg-red-600 px-3 py-2">Delete all</a>
    </div>
    @endif
</x-layout>