<?php

namespace App\Http\Controllers;

use App\Mail\LowStockAlertMail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ProductController extends Controller
{
    public const LOW_STOCK_THRESHOLD = 5;

    public function index(Request $request)
    {
        $products = Product::latest()->get();

        if ($request->wantsJson()) {
            return response()->json($products);
        }

        $savedProductIds = auth()->check()
            ? auth()->user()->savedTreats()->pluck('products.id')->toArray()
            : [];

        return view('pages.products', compact('products', 'savedProductIds'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return response()->json($product);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'category'       => 'required|string|in:cupcakes,cookies,nutriballs',
            'price'          => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'status'         => 'required|string|in:Approved,Testing,Pending',
            'tagline'        => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'calories'       => 'required|integer|min:0',
            'dietary_fiber'  => 'required|numeric|min:0',
            'rs2_starch'     => 'required|numeric|min:0',
            'protein'        => 'nullable|numeric|min:0',
            'sugars'         => 'nullable|numeric|min:0',
            'serving_size'   => 'nullable|string|max:100',
            'ingredients'    => 'nullable|string',
            'allergens'      => 'nullable|string',
            'image_file'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_url'      => 'nullable|string',
        ]);

        $imagePath = $request->input('image_url') ?: '/assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp';

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $filename);
            $imagePath = '/uploads/products/' . $filename;
        }

        $product = Product::create([
            'name'           => ucwords(strtolower($validated['name'])),
            'category'       => $validated['category'],
            'price'          => $validated['price'],
            'stock_quantity' => (int) $validated['stock_quantity'],
            'status'         => $validated['status'] ?? 'Approved',
            'tagline'        => $validated['tagline'] ?? null,
            'description'    => $validated['description'] ?? null,
            'calories'       => $validated['calories'],
            'dietary_fiber'  => $validated['dietary_fiber'],
            'rs2_starch'     => $validated['rs2_starch'],
            'protein'        => $validated['protein'] ?? 0,
            'sugars'         => $validated['sugars'] ?? 0,
            'serving_size'   => $validated['serving_size'] ?? null,
            'ingredients'    => $validated['ingredients'] ?? null,
            'allergens'      => $validated['allergens'] ?? null,
            'image'          => $imagePath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product published successfully!',
            'product' => $product
        ]);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $previousStock = (int) $product->stock_quantity;
        $previousLevel = LowStockAlertMail::resolveAlertLevel($previousStock);

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'category'       => 'required|string|in:cupcakes,cookies,nutriballs',
            'price'          => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'status'         => 'required|string|in:Approved,Testing,Pending',
            'tagline'        => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'calories'       => 'required|integer|min:0',
            'dietary_fiber'  => 'required|numeric|min:0',
            'rs2_starch'     => 'required|numeric|min:0',
            'protein'        => 'nullable|numeric|min:0',
            'sugars'         => 'nullable|numeric|min:0',
            'serving_size'   => 'nullable|string|max:100',
            'ingredients'    => 'nullable|string',
            'allergens'      => 'nullable|string',
            'image_file'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_url'      => 'nullable|string',
        ]);

        $imagePath = $product->image;

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $filename);
            $imagePath = '/uploads/products/' . $filename;
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->input('image_url');
        }

        $newStock = (int) $validated['stock_quantity'];

        $product->update([
            'name'           => ucwords(strtolower($validated['name'])),
            'category'       => $validated['category'],
            'price'          => $validated['price'],
            'stock_quantity' => $newStock,
            'status'         => $validated['status'] ?? 'Approved',
            'tagline'        => $validated['tagline'] ?? null,
            'description'    => $validated['description'] ?? null,
            'calories'       => $validated['calories'],
            'dietary_fiber'  => $validated['dietary_fiber'],
            'rs2_starch'     => $validated['rs2_starch'],
            'protein'        => $validated['protein'] ?? 0,
            'sugars'         => $validated['sugars'] ?? 0,
            'serving_size'   => $validated['serving_size'] ?? null,
            'ingredients'    => $validated['ingredients'] ?? null,
            'allergens'      => $validated['allergens'] ?? null,
            'image'          => $imagePath,
        ]);

        $newLevel = LowStockAlertMail::resolveAlertLevel($newStock);
        if ($newStock < $previousStock && $newLevel !== null && $newLevel !== $previousLevel) {
            $this->sendLowStockAlertEmail($product);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully!',
            'product' => $product
        ]);
    }

    protected function sendLowStockAlertEmail(Product $product): void
    {
        try {
            $configured = trim((string) config('mail.admin_order_email', env('ADMIN_ORDER_EMAIL', '')));
            $recipients = $configured !== ''
                ? array_map('trim', explode(',', $configured))
                : User::where('role', 'admin')->whereNotNull('email')->pluck('email')->all();

            $validRecipients = array_values(array_unique(array_filter(
                $recipients,
                fn($email) => filter_var($email, FILTER_VALIDATE_EMAIL)
            )));

            if (empty($validRecipients)) {
                return;
            }

            Mail::to($validRecipients)->send(new LowStockAlertMail($product));
        } catch (\Throwable $e) {
            Log::warning('Failed to send stock alert email on product update: ' . $e->getMessage(), [
                'product_id'     => $product->id,
                'stock_quantity' => $product->stock_quantity,
            ]);
        }
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product removed successfully!'
        ]);
    }

    /**
     * Public Nutrition Specifications Page
     */
    public function nutrition()
    {
        $products = Product::where('status', 'Approved')->orWhereNull('status')->get();
        if ($products->isEmpty()) {
            $products = Product::all();
        }
        return view('pages.nutrition', compact('products'));
    }

    /**
     * Get Authenticated User's Saved Treats
     */
    public function savedTreats(Request $request)
    {
        $savedTreats = $request->user()
            ->savedTreats()
            ->latest('saved_treats.created_at')
            ->get();

        return response()->json([
            'success'      => true,
            'count'        => $savedTreats->count(),
            'saved_ids'    => $savedTreats->pluck('id'),
            'saved_treats' => $this->formatSavedTreats($savedTreats),
        ]);
    }

    /**
     * Toggle Save / Unsave a Product for the Authenticated User
     */
    public function toggleSave(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $user = $request->user();

        $alreadySaved = $user->savedTreats()
            ->where('product_id', $product->id)
            ->exists();

        if ($alreadySaved) {
            $user->savedTreats()->detach($product->id);
            $saved = false;
        } else {
            $user->savedTreats()->syncWithoutDetaching([$product->id]);
            $saved = true;
        }

        $savedTreats = $user->savedTreats()
            ->latest('saved_treats.created_at')
            ->get();

        return response()->json([
            'success'      => true,
            'saved'        => $saved,
            'message'      => $saved
                ? "{$product->name} saved to your treats!"
                : "{$product->name} removed from saved treats.",
            'count'        => $savedTreats->count(),
            'saved_ids'    => $savedTreats->pluck('id'),
            'saved_treats' => $this->formatSavedTreats($savedTreats),
        ]);
    }

    private function formatSavedTreats($treats)
    {
        return $treats->map(fn($p) => [
            'id'            => $p->id,
            'name'          => $p->name,
            'price'         => (float) $p->price,
            'dietary_fiber' => $p->dietary_fiber,
            'calories'      => $p->calories,
            'image'         => asset($p->image),
            'nutrition_url' => route('nutrition') . '?product=' . urlencode($p->name),
        ])->values();
    }
}
