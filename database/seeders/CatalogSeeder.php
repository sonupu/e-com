<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'Power Tools' => [
                'brand' => 'SamruTech',
                'items' => [
                    ['Cordless Drill 18V', 4500, 5200, ['Voltage' => '18V', 'Chuck' => '13mm', 'Battery' => 'Li-ion 2.0Ah']],
                    ['Angle Grinder 850W', 2800, 3400, ['Power' => '850W', 'Disc' => '100mm', 'RPM' => '11000']],
                    ['Impact Wrench 1/2"', 6900, 7800, ['Torque' => '350Nm', 'Drive' => '1/2 inch', 'Speed' => '2300 RPM']],
                ],
            ],
            'Industrial Fasteners' => [
                'brand' => 'BoltLine',
                'items' => [
                    ['Hex Bolt M12 (100 pcs)', 850, 1000, ['Size' => 'M12', 'Grade' => '8.8', 'Finish' => 'Zinc plated']],
                    ['Anchor Fastener Kit', 1450, 1700, ['Type' => 'Wedge anchor', 'Material' => 'SS304', 'Pack' => '50 pcs']],
                ],
            ],
            'Safety Equipment' => [
                'brand' => 'GuardPro',
                'items' => [
                    ['Safety Helmet (ISI)', 320, 400, ['Standard' => 'IS 2925', 'Material' => 'HDPE', 'Color' => 'Yellow']],
                    ['Industrial Gloves (12 pair)', 540, 650, ['Material' => 'Nitrile', 'Size' => 'L', 'Pack' => '12 pair']],
                    ['Safety Goggles', 180, 240, ['Lens' => 'Polycarbonate', 'Coating' => 'Anti-fog']],
                ],
            ],
            'Electrical Supplies' => [
                'brand' => 'VoltCore',
                'items' => [
                    ['MCB 32A Double Pole', 410, 500, ['Rating' => '32A', 'Poles' => '2', 'Breaking' => '10kA']],
                    ['Copper Cable 2.5sqmm (90m)', 2350, 2700, ['Size' => '2.5 sqmm', 'Length' => '90m', 'Core' => 'Copper']],
                ],
            ],
        ];

        $tiers = ['retail' => 1.0, 'silver' => 0.92, 'gold' => 0.86, 'platinum' => 0.80];
        $sort = 0;

        foreach ($catalog as $catName => $cfg) {
            $category = Category::create([
                'name' => $catName,
                'slug' => Str::slug($catName),
                'description' => "Browse our range of {$catName} for industrial and trade buyers.",
                'is_active' => true,
                'sort_order' => $sort++,
            ]);

            foreach ($cfg['items'] as $i => [$name, $price, $mrp, $specs]) {
                $product = Product::create([
                    'category_id' => $category->id,
                    'name' => $name,
                    'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
                    'sku' => strtoupper(Str::substr(Str::slug($catName), 0, 3)).'-'.str_pad((string) (($category->id * 100) + $i), 4, '0', STR_PAD_LEFT),
                    'brand' => $cfg['brand'],
                    'unit' => 'pcs',
                    'short_description' => "{$cfg['brand']} {$name} — trade-grade quality with bulk pricing.",
                    'description' => "<p>The {$name} from {$cfg['brand']} is built for professional and industrial use. Volume pricing available for dealers and distributors. Backed by warranty and pan-India logistics.</p>",
                    'mrp' => $mrp,
                    'base_price' => $price,
                    'tax_rate' => 18,
                    'stock' => random_int(40, 500),
                    'is_active' => true,
                    'is_featured' => $i === 0,
                ]);

                $s = 0;
                foreach ($specs as $key => $val) {
                    $product->attributes()->create([
                        'group' => 'Specifications', 'name' => $key, 'value' => $val, 'sort_order' => $s++,
                    ]);
                }

                // Tier-based + bulk (qty-break) pricing
                foreach ($tiers as $tier => $factor) {
                    $product->priceTiers()->create(['tier' => $tier, 'min_qty' => 1, 'price' => round($price * $factor, 2)]);
                    $product->priceTiers()->create(['tier' => $tier, 'min_qty' => 25, 'price' => round($price * $factor * 0.96, 2)]);
                    $product->priceTiers()->create(['tier' => $tier, 'min_qty' => 100, 'price' => round($price * $factor * 0.90, 2)]);
                }
            }
        }
    }
}
