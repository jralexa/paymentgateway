<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Cashier\Exceptions\IncompletePayment;

class ProductController extends Controller
{
   
    private array $products = [
        1 => ['id' => 1, 'name' => 'Product A', 'price' => 1000],
        2 => ['id' => 2, 'name' => 'Product B', 'price' => 2000],
        3 => ['id' => 3, 'name' => 'Product C', 'price' => 3000],
    ];

    /**
     * Helper to fetch a product by ID.
     */
    private function getProduct(int $id): array
    {
        if (!isset($this->products[$id])) {
            abort(404, 'Product not found');
        }

        return $this->products[$id];
    }

    /**
     * Display product list.
     */
    public function index()
    {
        return view('products.index', [
            'products' => $this->products
        ]);
    }

    /**
     * Show the checkout page.
     */
    public function show(Request $request, int $id)
    {
        $product = $this->getProduct($id);

        $intent = $request->user()->createSetupIntent([
            'automatic_payment_methods' => [
                'enabled' => true,
                'allow_redirects' => 'never',
            ],
        ]);

        return view('products.checkout', compact('product', 'intent', 'id'));
    }

    /**
     * Process the Stripe charge.
     */
 public function process(Request $request, int $id)
    {
        $user = $request->user();
        $product = $this->getProduct($id);

        $paymentMethod = $request->input('payment_method');

        try {
            // 1. Ensure Stripe customer exists
            $user->createOrGetStripeCustomer();

            // 2. Attach the PaymentMethod and set it as default
            $user->updateDefaultPaymentMethod($paymentMethod);

            // 3. Create and charge an invoice (no payment_method param!)
            $user->invoiceFor($product['name'], $product['price']);

        } catch (IncompletePayment $exception) {
            return redirect()->route('cashier.payment', [
                $exception->payment->id,
                'redirect' => route('products.index')
            ]);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('products.index')
            ->with('success', "Invoice created and payment completed for {$product['name']}");
    }


}
