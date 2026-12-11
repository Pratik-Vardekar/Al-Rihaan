<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class CartService
{
    public const SESSION_KEY = 'guest_cart';
    public const COOKIE_KEY = 'al_rihan_guest_cart';

    public function getCartCount(): int
    {
        if (Auth::check()) {
            return (int) Cart::where('user_id', Auth::id())->whereHas('product')->count();
        }

        $guestCart = $this->getGuestCart();
        if (empty($guestCart)) {
            return 0;
        }

        return count($guestCart);
    }

    public function getCartProductIds(): array
    {
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id())
                ->whereHas('product')
                ->pluck('product_id')
                ->map(fn($id) => (int) $id)
                ->unique()
                ->values()
                ->all();
        }

        $guestCart = $this->getGuestCart();
        $pIds = [];
        foreach (array_keys($guestCart) as $k) {
            $pId = (int) explode('_', (string) $k)[0];
            if ($pId > 0) {
                $pIds[] = $pId;
            }
        }

        return array_values(array_unique($pIds));
    }

    public function isInCart(int $productId, ?int $variantId = null, ?string $size = null): bool
    {
        if (Auth::check()) {
            $q = Cart::where('user_id', Auth::id())->where('product_id', $productId);
            if ($variantId) {
                $q->where('variant_id', $variantId);
            }
            return $q->exists();
        }

        $guestCart = $this->getGuestCart();
        $targetKey = $this->buildGuestKey($productId, $variantId, $size);
        if (isset($guestCart[$targetKey])) {
            return true;
        }

        if (!$variantId && !$size) {
            foreach (array_keys($guestCart) as $k) {
                $pId = (int) explode('_', (string) $k)[0];
                if ($pId === $productId) {
                    return true;
                }
            }
        }

        return false;
    }

    public function getGuestCart(): array
    {
        if (session()->has(self::SESSION_KEY)) {
            $cart = session(self::SESSION_KEY, []);
            return is_array($cart) ? $cart : [];
        }

        $cookieVal = request()->cookie(self::COOKIE_KEY) ?: request()->cookie(self::SESSION_KEY);
        if ($cookieVal) {
            $decoded = is_string($cookieVal) ? json_decode($cookieVal, true) : (array) $cookieVal;
            if (is_array($decoded) && !empty($decoded)) {
                session([self::SESSION_KEY => $decoded]);
                return $decoded;
            }
        }

        session([self::SESSION_KEY => []]);
        return [];
    }

    public function saveGuestCart(array $cart): void
    {
        session([self::SESSION_KEY => $cart]);
        session()->save();

        try {
            if (empty($cart)) {
                Cookie::queue(cookie()->forget(self::COOKIE_KEY, '/'));
            } else {
                Cookie::queue(cookie()->make(self::COOKIE_KEY, json_encode($cart), 60 * 24 * 30, '/'));
            }
        } catch (\Throwable $e) {
            // Ignore if cookie queue unavailable
        }
    }

    public function clearGuestCart(): void
    {
        session([self::SESSION_KEY => []]);
        session()->save();

        try {
            Cookie::queue(cookie()->forget(self::COOKIE_KEY, '/'));
        } catch (\Throwable $e) {
            // Ignore
        }
    }

    public function buildGuestKey(int $productId, ?int $variantId = null, ?string $size = null): string
    {
        $key = (string) $productId;
        if ($variantId) {
            $key .= '_' . $variantId;
        }
        if ($size) {
            $key .= '_' . trim($size);
        }
        return $key;
    }

    protected function resolveFallbackVariant(Product $product, Collection $variants, ?string $size): ?ProductVariant
    {
        $activeVariants = $variants->filter(fn($v) => !isset($v->status) || (int) $v->status === 1)->values();
        if ($activeVariants->isEmpty()) {
            return null;
        }

        if ($size !== null && $size !== '') {
            $matched = $activeVariants->first(function ($v) use ($size) {
                return $v->variantAttributes->contains(function ($va) use ($size) {
                    return strcasecmp((string) optional($va->attributeValue)->value, $size) === 0
                        || strcasecmp((string) optional($va->attributeValue)->name, $size) === 0;
                }) || strcasecmp((string) $v->sku, $size) === 0;
            });

            if ($matched) {
                return $matched;
            }
        }

        $baseProductPrice = max((float) ($product->selling_price ?? 0), (float) ($product->price ?? 0));
        if ($baseProductPrice <= 0) {
            return $activeVariants->first(fn($v) => (int) ($v->quantity ?? 0) > 0) ?: $activeVariants->first();
        }

        return null;
    }

    public function addItem(
        int $productId,
        int $qty = 1,
        ?int $variantId = null,
        ?string $size = null
    ): ?int {
        $product = Product::findOrFail($productId);

        // If no variantId is provided, match explicit size or fall back only if product has no base price
        $baseProductPrice = max((float) ($product->selling_price ?? 0), (float) ($product->price ?? 0));
        if (!$variantId && ($size || $baseProductPrice <= 0)) {
            $activeVariants = $product->variants()
                ->where(function ($q) {
                    $q->where('status', 1)->orWhereNull('status');
                })
                ->with(['variantAttributes.attributeValue'])
                ->orderBy('price')
                ->get();

            $matchedVariant = $this->resolveFallbackVariant($product, $activeVariants, $size);
            if ($matchedVariant) {
                $variantId = $matchedVariant->id;
                if (!$size) {
                    $attr = $matchedVariant->variantAttributes->first();
                    $size = $attr ? optional($attr->attributeValue)->value : ($matchedVariant->sku ?: null);
                }
            }
        }

        $availableStock = (int) ($product->quantity ?? 0);
        if ($variantId) {
            $variant = ProductVariant::find($variantId);
            if ($variant && isset($variant->quantity) && (int) $variant->quantity > 0) {
                $availableStock = (int) $variant->quantity;
            } elseif ($product->variants()->exists()) {
                $vSum = (int) $product->variants()->sum('quantity');
                if ($vSum > 0) {
                    $availableStock = $vSum;
                }
            }
        } elseif ($product->variants()->exists()) {
            $vSum = (int) $product->variants()->sum('quantity');
            if ($vSum > 0) {
                $availableStock = $vSum;
            }
        }

        // Active catalog fallback: if stock is not strictly tracked (0 or null), allow adding active products
        if ($availableStock <= 0 && ($product->status == 1 || $product->inStock())) {
            $availableStock = 99;
        }

        if ($availableStock <= 0) {
            return null;
        }

        $qty = max(1, min($availableStock, $qty));

        if (Auth::check()) {
            // Find if item already exists for this exact product + variant + size
            $query = Cart::where('user_id', Auth::id())
                ->where('product_id', $productId);

            if ($variantId) {
                $query->where('variant_id', $variantId);
            } elseif ($size) {
                $query->where('size', $size);
            } else {
                $query->whereNull('variant_id');
            }

            $cartItem = $query->first();

            if ($cartItem) {
                $newQty = min($availableStock, (int) $cartItem->quantity + $qty);
                $cartItem->update([
                    'quantity' => $newQty,
                    'variant_id' => $variantId ?: $cartItem->variant_id,
                    'size' => $size ?: $cartItem->size,
                ]);
            } else {
                Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $productId,
                    'variant_id' => $variantId,
                    'size' => $size,
                    'quantity' => $qty,
                ]);
            }

            return $this->getCartCount();
        }

        $guestCart = $this->getGuestCart();
        $targetKey = $this->buildGuestKey($productId, $variantId, $size);

        // Check if matching key already exists for this product & variant
        $existingMatchKey = null;
        if (isset($guestCart[$targetKey])) {
            $existingMatchKey = $targetKey;
        } else {
            foreach (array_keys($guestCart) as $k) {
                $kParts = explode('_', (string) $k);
                $kPId = (int) ($kParts[0] ?? 0);
                $kVId = isset($kParts[1]) && is_numeric($kParts[1]) ? (int) $kParts[1] : null;

                if ($kPId === $productId) {
                    if ($variantId && $kVId === $variantId) {
                        $existingMatchKey = $k;
                        break;
                    } elseif (!$variantId && !$kVId) {
                        $existingMatchKey = $k;
                        break;
                    }
                }
            }
        }

        if ($existingMatchKey !== null) {
            $oldQty = is_array($guestCart[$existingMatchKey]) ? ($guestCart[$existingMatchKey]['quantity'] ?? 1) : (int) $guestCart[$existingMatchKey];
            $newQty = min($availableStock, $oldQty + $qty);

            if ($existingMatchKey !== $targetKey) {
                unset($guestCart[$existingMatchKey]);
            }
            $guestCart[$targetKey] = $newQty;
        } else {
            $guestCart[$targetKey] = $qty;
        }

        $this->saveGuestCart($guestCart);

        return $this->getCartCount();
    }

    public function getCartItems(): Collection
    {
        if (Auth::check()) {
            $items = Cart::with([
                'product.gstSetting',
                'product.brand',
                'product.variants.variantAttributes.attributeValue',
                'variant.variantAttributes.attribute',
                'variant.variantAttributes.attributeValue',
            ])
                ->where('user_id', Auth::id())
                ->whereHas('product')
                ->latest()
                ->get();

            // Resolve variant relation when item has a size or product has no base price
            foreach ($items as $item) {
                if (!$item->variant && $item->product && $item->product->variants->isNotEmpty()) {
                    $matched = $this->resolveFallbackVariant($item->product, $item->product->variants, $item->size);
                    if ($matched) {
                        $item->setRelation('variant', $matched);
                        $item->variant_id = $matched->id;
                        if (empty($item->size)) {
                            $attr = $matched->variantAttributes ? $matched->variantAttributes->first() : null;
                            $item->size = $attr ? optional($attr->attributeValue)->value : ($matched->sku ?: null);
                        }
                    }
                }
            }

            // Deduplicate accidental identical rows (same product_id, same variant_id, same size)
            $grouped = $items->groupBy(function ($item) {
                return $item->product_id . '_' . ($item->variant_id ?? '') . '_' . ($item->size ?? '');
            });

            if ($grouped->contains(fn($group) => $group->count() > 1)) {
                $dedupedItems = collect();
                foreach ($grouped as $groupKey => $group) {
                    if ($group->count() === 1) {
                        $dedupedItems->push($group->first());
                    } else {
                        $primary = $group->first();
                        $totalQty = min(10, $group->sum('quantity'));
                        $primary->update(['quantity' => $totalQty]);

                        foreach ($group as $dup) {
                            if ($dup->id !== $primary->id) {
                                $dup->delete();
                            }
                        }
                        $dedupedItems->push($primary);
                    }
                }
                return $dedupedItems->values();
            }

            return $items;
        }

        $guestCart = $this->getGuestCart();
        if (empty($guestCart)) {
            return collect();
        }

        $parsedEntries = [];

        foreach ($guestCart as $key => $val) {
            $parts = explode('_', (string) $key);
            $pId = (int) ($parts[0] ?? 0);
            if ($pId <= 0) continue;

            $vId = null;
            $itemSize = null;
            if (count($parts) === 2) {
                if (is_numeric($parts[1])) {
                    $vId = (int) $parts[1];
                } else {
                    $itemSize = $parts[1];
                }
            } elseif (count($parts) >= 3) {
                $vId = is_numeric($parts[1]) ? (int) $parts[1] : null;
                $itemSize = implode('_', array_slice($parts, 2));
            }

            $qty = is_array($val) ? (int) ($val['quantity'] ?? 1) : (int) $val;
            $qty = max(1, min(10, $qty));

            $parsedEntries[] = [
                'key' => (string) $key,
                'product_id' => $pId,
                'variant_id' => $vId,
                'size' => $itemSize,
                'quantity' => $qty,
            ];
        }

        // Deduplicate only if exact identical guest cart key exists multiple times
        $uniqueEntries = [];
        foreach ($parsedEntries as $entry) {
            $k = $entry['key'];
            if (isset($uniqueEntries[$k])) {
                $uniqueEntries[$k]['quantity'] = min(10, $uniqueEntries[$k]['quantity'] + $entry['quantity']);
            } else {
                $uniqueEntries[$k] = $entry;
            }
        }
        $parsedEntries = array_values($uniqueEntries);

        $productIds = array_values(array_unique(array_column($parsedEntries, 'product_id')));
        $variantIds = array_values(array_filter(array_unique(array_column($parsedEntries, 'variant_id'))));

        $products = Product::with(['gstSetting', 'brand', 'variants.variantAttributes.attributeValue'])
            ->whereIn('id', $productIds)
            ->get();

        $variants = !empty($variantIds)
            ? ProductVariant::with(['variantAttributes.attribute', 'variantAttributes.attributeValue'])
            ->whereIn('id', $variantIds)
            ->get()
            : collect();

        return collect($parsedEntries)->map(function ($entry) use ($products, $variants) {
            $productId = (int) $entry['product_id'];
            $product = $products->firstWhere('id', $productId)
                ?: $products->firstWhere('id', (string) $productId);

            if (!$product) {
                $product = Product::with(['gstSetting', 'brand', 'variants.variantAttributes.attributeValue'])->find($productId);
            }

            if (!$product) {
                return null;
            }

            $variantId = !empty($entry['variant_id']) ? (int) $entry['variant_id'] : null;
            $variant = null;

            if ($variantId) {
                $variant = $variants->firstWhere('id', $variantId)
                    ?: $variants->firstWhere('id', (string) $variantId);

                if (!$variant) {
                    $variant = ProductVariant::with(['variantAttributes.attribute', 'variantAttributes.attributeValue'])->find($variantId);
                }
            }

            // Resolve variant relation when guest entry has a size or product has no base price
            if (!$variant && $product->relationLoaded('variants') && $product->variants->isNotEmpty()) {
                $variant = $this->resolveFallbackVariant($product, $product->variants, $entry['size'] ?? null);
            }

            $resolvedSize = $entry['size'] ?? null;
            if (empty($resolvedSize) && $variant) {
                $attr = $variant->variantAttributes ? $variant->variantAttributes->first() : null;
                $resolvedSize = $attr ? optional($attr->attributeValue)->value : ($variant->sku ?: null);
            }

            return (object) [
                'id' => 'guest_' . $entry['key'],
                'cart_key' => $entry['key'],
                'product_id' => $productId,
                'variant_id' => $variant ? $variant->id : $variantId,
                'variant' => $variant,
                'size' => $resolvedSize,
                'quantity' => (int) $entry['quantity'],
                'product' => $product,
                'is_guest' => true,
            ];
        })->filter()->values();
    }

    public function mergeGuestCartToUser(int $userId): void
    {
        $guestCart = $this->getGuestCart();
        if (empty($guestCart)) {
            return;
        }

        foreach ($guestCart as $key => $qty) {
            $parts = explode('_', (string) $key);
            $pId = (int) ($parts[0] ?? 0);
            if ($pId <= 0) continue;

            $vId = null;
            $size = null;
            if (count($parts) === 2) {
                if (is_numeric($parts[1])) {
                    $vId = (int) $parts[1];
                } else {
                    $size = $parts[1];
                }
            } elseif (count($parts) >= 3) {
                $vId = is_numeric($parts[1]) ? (int) $parts[1] : null;
                $size = implode('_', array_slice($parts, 2));
            }

            $qty = is_array($qty) ? (int) ($qty['quantity'] ?? 1) : (int) $qty;
            $qty = max(1, min(10, $qty));

            $cartQuery = Cart::where('user_id', $userId)->where('product_id', $pId);
            if ($vId) {
                $cartQuery->where('variant_id', $vId);
            } elseif ($size) {
                $cartQuery->where('size', $size);
            } else {
                $cartQuery->whereNull('variant_id');
            }
            $cartItem = $cartQuery->first();

            if ($cartItem) {
                $newQty = min(10, $cartItem->quantity + $qty);
                $cartItem->update([
                    'quantity' => $newQty,
                    'variant_id' => $vId ?: $cartItem->variant_id,
                    'size' => $size ?: $cartItem->size,
                ]);
            } else {
                Cart::create([
                    'user_id' => $userId,
                    'product_id' => $pId,
                    'variant_id' => $vId,
                    'size' => $size,
                    'quantity' => $qty,
                ]);
            }
        }

        $this->clearGuestCart();
    }

    public function updateGuestItem(int $productId, int $qty, ?string $cartKey = null, ?int $variantId = null, ?string $size = null): void
    {
        $guestCart = $this->getGuestCart();

        if ($qty < 1) {
            $this->removeGuestItem($productId, $cartKey);
            return;
        }

        $product = Product::find($productId);
        $availableStock = $product ? (int) ($product->quantity ?? 0) : 0;
        if ($variantId) {
            $variant = ProductVariant::find($variantId);
            if ($variant && isset($variant->quantity)) {
                $availableStock = (int) $variant->quantity;
            }
        }
        $maxStock = $availableStock > 0 ? $availableStock : 10;
        $qty = min($maxStock, max(1, $qty));

        $cleanKey = $cartKey ? (str_starts_with($cartKey, 'guest_') ? substr($cartKey, 6) : $cartKey) : null;

        if ($cleanKey && isset($guestCart[$cleanKey])) {
            $guestCart[$cleanKey] = $qty;
        } else {
            $targetKey = $this->buildGuestKey($productId, $variantId, $size);
            $guestCart[$targetKey] = $qty;
        }

        $this->saveGuestCart($guestCart);
    }

    public function removeGuestItem(int $productId, ?string $cartKey = null): void
    {
        $guestCart = $this->getGuestCart();

        $cleanKey = null;
        if ($cartKey) {
            $cleanKey = str_starts_with($cartKey, 'guest_') ? substr($cartKey, 6) : $cartKey;
            $cleanKey = trim((string) $cleanKey);
        }

        if ($cleanKey) {
            unset(
                $guestCart[$cleanKey],
                $guestCart[urldecode($cleanKey)],
                $guestCart[rawurldecode($cleanKey)],
                $guestCart[str_replace('+', ' ', $cleanKey)],
                $guestCart[str_replace(' ', '+', $cleanKey)]
            );
        }

        // Determine target variant from cleanKey if present
        $targetVId = null;
        if ($cleanKey) {
            $parts = explode('_', $cleanKey);
            if (isset($parts[1]) && is_numeric($parts[1])) {
                $targetVId = (int) $parts[1];
            }
        }

        // Remove any duplicate or ghost keys matching this product and variant
        foreach (array_keys($guestCart) as $k) {
            $kParts = explode('_', (string) $k);
            $kPId = (int) ($kParts[0] ?? 0);
            $kVId = isset($kParts[1]) && is_numeric($kParts[1]) ? (int) $kParts[1] : null;

            if ($kPId === $productId) {
                if ($targetVId) {
                    if ($kVId === $targetVId || $kVId === null) {
                        unset($guestCart[$k]);
                    }
                } else {
                    unset($guestCart[$k]);
                }
            }
        }

        $this->saveGuestCart($guestCart);
    }
}
