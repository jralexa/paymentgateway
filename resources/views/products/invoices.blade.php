<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-gray-100">
                Your Invoices
            </h2>

            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                @forelse ($invoices as $invoice)
                    <div class="py-2 border-b border-gray-300 dark:border-gray-600 flex justify-between items-center">
                        <div>
                            <p class="font-semibold">{{ $invoice->id }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                {{ $invoice->date()->toFormattedDateString() }}
                            </p>
                            <p class="text-sm">
                                Total: {{ $invoice->total() }}
                            </p>
                        </div>

                        <a href="{{ $invoice->hosted_invoice_url }}" target="_blank"
                            target="_blank"
                            class="text-indigo-600 hover:underline"
                        >
                            Download PDF
                        </a>
                    </div>

                @empty
                    <p class="text-gray-500 dark:text-gray-400">
                        No invoices found.
                    </p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
