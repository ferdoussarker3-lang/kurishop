@php
/**
 * frontEnd/partials/price.blade.php
 * Usage: @include('frontEnd.partials.price', ['product' => $value])
 *
 * Logic:
 *  - Prefer price_min/price_max and show range when both set and different.
 *  - If no explicit min/max, try to compute from $product->prosizes variants (multiple possible fields).
 *  - Else fallback to product->new_price.
 *  - Do NOT show "৳ 0" or ".00" — display integer BDT values (no decimals).
 *  - Show old_price struck-through only when old_price > displayed price.
 */

$product = $product ?? null;

$min = null;
$max = null;
$single = null;
$old = 0;

if ($product) {
    $old = isset($product->old_price) ? (float)$product->old_price : 0;

    // whether product has variants (sizes)
    $hasVariants = (!empty($product->prosizes) && $product->prosizes->count());

    // Prefer explicit product-level min/max when present
    if (isset($product->price_min) && $product->price_min !== null && $product->price_min !== '') {
        $min = (float) $product->price_min;
    }
    if (isset($product->price_max) && $product->price_max !== null && $product->price_max !== '') {
        $max = (float) $product->price_max;
    }

    // If min/max not provided, try to compute from prosizes (variants)
    if (($min === null || $max === null) && !empty($product->prosizes) && $product->prosizes->count()) {
        $prices = [];
        foreach ($product->prosizes as $s) {
            // Try several possible fields where a price might live
            if (isset($s->price) && is_numeric($s->price) && (float)$s->price > 0) {
                $prices[] = (float)$s->price;
            } elseif (isset($s->new_price) && is_numeric($s->new_price) && (float)$s->new_price > 0) {
                $prices[] = (float)$s->new_price;
            } elseif (isset($s->selling_price) && is_numeric($s->selling_price) && (float)$s->selling_price > 0) {
                $prices[] = (float)$s->selling_price;
            } elseif (isset($s->pivot) && isset($s->pivot->price) && is_numeric($s->pivot->price) && (float)$s->pivot->price > 0) {
                $prices[] = (float)$s->pivot->price;
            }
        }
        if (!empty($prices)) {
            $min = min($prices);
            $max = max($prices);
        }
    }

    // Fallback: use product->new_price
    if ($min === null && $max === null) {
        if (isset($product->new_price) && $product->new_price !== null && $product->new_price !== '') {
            $single = (float)$product->new_price;
        } else {
            $single = null;
        }
    } else {
        // If only one of min/max present, make single available
        if ($min !== null && $max === null) $single = $min;
        if ($max !== null && $min === null) $single = $max;
    }
}

// Format helper: integer BDT without decimal places and without trailing .00
if (! function_exists('fmtNoDecimal')) {
    function fmtNoDecimal($v) {
        // round then cast to int to avoid ".0" artifacts
        return number_format((int) round($v), 0);
    }
}
@endphp

@if($min !== null && $max !== null && $min != $max)
    {{-- Show range --}}
    <span class="price-range {{ $hasVariants ? 'new-price-variant' : '' }}">৳ {{ fmtNoDecimal($min) }} - ৳ {{ fmtNoDecimal($max) }}</span>
@elseif(isset($single) && $single !== null && $single > 0)
    {{-- Show single price (with old price if applicable) --}}
    @php
        // determine if product has variants (prosizes)
        $hasVariants = (!empty($product->prosizes) && $product->prosizes->count());
    @endphp
    @if($old > 0 && $old > $single)
        {{-- If non-variant product show old price in blue, otherwise default color --}}
        @if(!$hasVariants)
            <del class="old-price old-price-nv">৳ {{ fmtNoDecimal($old) }}</del>
        @else
            <del class="old-price">৳ {{ fmtNoDecimal($old) }}</del>
        @endif
        <span class="new-price {{ $hasVariants ? 'new-price-variant' : '' }}"> ৳ {{ fmtNoDecimal($single) }}</span>
    @else
        <span class="new-price {{ $hasVariants ? 'new-price-variant' : '' }}">৳ {{ fmtNoDecimal($single) }}</span>
    @endif
@else
    {{-- No valid price found — do NOT show 0. Show a dash (or you can leave empty) --}}
    <span class="new-price">—</span>
@endif
