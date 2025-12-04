<x-app-layout>
    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6 lg:p-8">
                <h2 class="text-2xl font-bold mb-2 text-gray-900 dark:text-gray-100">
                    Checkout: {{ $product['name'] }}
                </h2>
                <p class="text-4xl font-extrabold mb-8 text-indigo-600 dark:text-indigo-400">
                    Price: ${{ number_format($product['price'] / 100, 2) }}
                </p>

                <hr class="mb-6 border-gray-200 dark:border-gray-700">

                @if(session('error'))
                    <div class="mb-4 text-sm text-red-600">
                        {{ session('error') }}
                    </div>
                @endif

                <form id="card-form" action="{{ route('process', $id) }}" method="POST">
                    @csrf

                    <label for="card-element"
                           class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">
                        Credit or Debit Card
                    </label>

                    <div id="card-element"
                         class="p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700">
                    </div>

                    <div id="card-errors" class="mt-2 text-sm text-red-500"></div>

                    <input type="hidden" name="payment_method" id="payment_method">

                    <div class="mt-6">
                        <button id="card-button"
                                class="w-full justify-center px-4 py-3 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition">
                            Pay Now
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Stripe --}}
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const stripe = Stripe("{{ config('cashier.key') }}");

        const elements = stripe.elements({
            appearance: {
                theme: '{{ request()->cookie('theme', 'light') === 'dark' ? 'night' : 'stripe' }}',
                variables: {
                    colorPrimary: '#4f46e5',
                },
            },
        });

        const card = elements.create('card', {
            style: {
                base: {
                    '::placeholder': {
                        color: '{{ request()->cookie('theme', 'light') === 'dark' ? '#9ca3af' : '#6b7280' }}',
                    },
                },
            }
        });

        card.mount('#card-element');

        const form = document.getElementById('card-form');
        const errorEl = document.getElementById('card-errors');

        let processing = false;

        form.addEventListener('submit', async (e) => {
            if (processing) {
                // second submit: let it go to the server
                return;
            }

            e.preventDefault();
            processing = true;
            errorEl.textContent = '';

            const {setupIntent, error} = await stripe.confirmCardSetup(
                "{{ $intent->client_secret }}",
                {
                    payment_method: {
                        card: card,
                    }
                }
            );

            if (error) {
                errorEl.textContent = error.message;
                processing = false;
                return;
            }

            // send payment_method id to Laravel
            document.getElementById('payment_method').value = setupIntent.payment_method;

            // now do a normal form submit (no infinite loop because of `processing` flag)
            form.submit();
        });
    </script>
</x-app-layout>
