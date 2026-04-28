<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class Cart
{
    private const SESSION_KEY = 'cart.items';

    /**
     * @return array<int,int> [productId => qty]
     */
    public function items(): array
    {
        /** @var array<int,int> $items */
        $items = Session::get(self::SESSION_KEY, []);

        // Ensure positive ints only
        return collect($items)
            ->map(fn ($qty) => max(0, (int) $qty))
            ->filter(fn ($qty) => $qty > 0)
            ->all();
    }

    public function add(int $productId, int $qty = 1): void
    {
        $qty = max(1, $qty);
        $items = $this->items();
        $items[$productId] = ($items[$productId] ?? 0) + $qty;
        Session::put(self::SESSION_KEY, $items);
    }

    public function set(int $productId, int $qty): void
    {
        $items = $this->items();
        if ($qty <= 0) {
            unset($items[$productId]);
        } else {
            $items[$productId] = $qty;
        }
        Session::put(self::SESSION_KEY, $items);
    }

    public function remove(int $productId): void
    {
        $items = $this->items();
        unset($items[$productId]);
        Session::put(self::SESSION_KEY, $items);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return array_sum($this->items());
    }

    /**
     * @return Collection<int, array{product: Product, quantity: int, line_total: string}>
     */
    public function detailedItems(): Collection
    {
        $items = $this->items();
        $ids = array_keys($items);

        $products = Product::query()
            ->whereIn('id', $ids)
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        return collect($items)
            ->map(function (int $qty, int $productId) use ($products) {
                /** @var Product|null $product */
                $product = $products->get($productId);
                if (! $product) {
                    return null;
                }

                $line = bcmul((string) $product->price, (string) $qty, 2);

                return [
                    'product' => $product,
                    'quantity' => $qty,
                    'line_total' => $line,
                ];
            })
            ->filter()
            ->values();
    }

    public function subtotal(): string
    {
        return $this->detailedItems()
            ->reduce(fn (string $carry, array $row) => bcadd($carry, $row['line_total'], 2), '0.00');
    }
}

