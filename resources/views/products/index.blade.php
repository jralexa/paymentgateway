<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-gray-100">
                Products Available
            </h1>
             @if(session('success'))
                    <div class="mb-4 text-sm text-green-600">
                        {{ session('success') }}
                    </div>
                @endif
            <div class="space-y-6">
                @foreach ($products as $product)
                    <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg flex items-center justify-between hover:shadow-xl transition">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                                {{ $product['name'] }}
                            </h2>
                            <p class="mt-1 text-2xl font-extrabold text-indigo-600 dark:text-indigo-400">
                                ${{ number_format($product['price'] / 100, 2) }}
                            </p>
                        </div>

                        <a href="{{ route('show', $product['id']) }}" class="flex-shrink-0">
                            <button
                                class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition">
                                Buy Now
                            </button>
                        </a>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>
