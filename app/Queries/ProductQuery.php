<?php

namespace App\Queries;

use App\Http\Requests\ProductIndexRequest;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Product;

class ProductQuery
{
    public function build(ProductIndexRequest $request): Builder
    {
        $query = Product::query();

        $this->applyFilters($query, $request->filters());
        $this->applySorting($query, $request->sort());

        return $query;
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['q'])) {
            $query->where('name', 'like', '%' . $filters['q'] . '%');
        }

        if (isset($filters['price_from'])) {
            $query->where('price', '>=', $filters['price_from']);
        }

        if (isset($filters['price_to'])) {
            $query->where('price', '<=', $filters['price_to']);
        }

        if (isset($filters['category_id'])) {
            $query->where('category_id', '=', $filters['category_id']);
        }

        if (array_key_exists('in_stock', $filters)) {
            $query->where('in_stock', '=', $filters['in_stock']);
        }

        if (isset($filters['rating_from'])) {
            $query->where('rating', '>=', $filters['rating_from']);
        }
    }

    private function applySorting(Builder $query, string $sort): void
    {
        match ($sort) {
            ProductIndexRequest::SORT_PRICE_ASC =>
                $query->orderBy('price', 'asc')->orderBy('id', 'asc'),

            ProductIndexRequest::SORT_PRICE_DESC =>
                $query->orderBy('price', 'desc')->orderBy('id', 'asc'),

            ProductIndexRequest::SORT_RATING_DESC =>
                $query->orderBy('rating', 'desc')->orderBy('id', 'asc'),

            ProductIndexRequest::SORT_NEWEST =>
                $query->orderBy('created_at', 'desc')->orderBy('id', 'desc'),
        };
    }
}
