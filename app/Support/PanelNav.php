<?php

namespace App\Support;

use App\Models\User;

/** Builds the role-appropriate sidebar navigation for the panel layout. */
class PanelNav
{
    public static function for(?User $user): array
    {
        if (! $user) {
            return ['title' => 'Account', 'links' => []];
        }

        return match (true) {
            $user->hasRole('admin') => self::admin(),
            $user->hasRole('distributor') => self::distributor(),
            $user->hasRole('dealer') => self::dealer(),
            default => self::customer(),
        };
    }

    private static function customer(): array
    {
        return [
            'title' => 'Customer',
            'links' => [
                ['label' => 'Overview', 'href' => '/account', 'icon' => '▤'],
                ['label' => 'Orders', 'href' => '/account/orders', 'icon' => '▦'],
                ['label' => 'Invoices', 'href' => '/account/invoices', 'icon' => '₹'],
                ['label' => 'RFQ History', 'href' => '/account/rfqs', 'icon' => '✎'],
                ['label' => 'Wishlist', 'href' => '/account/wishlist', 'icon' => '♥'],
                ['label' => 'Returns', 'href' => '/account/returns', 'icon' => '↻'],
                ['label' => 'Addresses', 'href' => '/account/addresses', 'icon' => '⌂'],
                ['label' => 'Support Tickets', 'href' => '/account/tickets', 'icon' => '☏'],
            ],
        ];
    }

    private static function dealer(): array
    {
        return [
            'title' => 'Dealer',
            'links' => [
                ['label' => 'Overview', 'href' => '/dealer', 'icon' => '▤'],
                ['label' => 'Dealer Pricing', 'href' => '/dealer/pricing', 'icon' => '₹'],
                ['label' => 'Bulk Order Upload', 'href' => '/dealer/bulk-upload', 'icon' => '⇪'],
                ['label' => 'RFQs', 'href' => '/dealer/rfqs', 'icon' => '✎'],
                ['label' => 'Orders', 'href' => '/dealer/orders', 'icon' => '▦'],
                ['label' => 'Credit & Statements', 'href' => '/dealer/credit', 'icon' => '▣'],
                ['label' => 'Sales Reports', 'href' => '/dealer/reports', 'icon' => '◷'],
            ],
        ];
    }

    private static function distributor(): array
    {
        return [
            'title' => 'Distributor',
            'links' => [
                ['label' => 'Overview', 'href' => '/distributor', 'icon' => '▤'],
                ['label' => 'Territory & Dealers', 'href' => '/distributor/dealers', 'icon' => '◴'],
                ['label' => 'Dealer Onboarding', 'href' => '/distributor/onboarding', 'icon' => '＋'],
                ['label' => 'Stock Requests', 'href' => '/distributor/stock', 'icon' => '▣'],
                ['label' => 'Analytics', 'href' => '/distributor/analytics', 'icon' => '◷'],
            ],
        ];
    }

    private static function admin(): array
    {
        return [
            'title' => 'Administration',
            'links' => [
                ['label' => 'Dashboard', 'href' => '/admin', 'icon' => '▤'],
                ['label' => 'Products', 'href' => '/admin/products', 'icon' => '▦'],
                ['label' => 'Categories', 'href' => '/admin/categories', 'icon' => '▥'],
                ['label' => 'Pricing', 'href' => '/admin/pricing', 'icon' => '₹'],
                ['label' => 'Orders', 'href' => '/admin/orders', 'icon' => '▣'],
                ['label' => 'RFQ Management', 'href' => '/admin/rfqs', 'icon' => '✎'],
                ['label' => 'Users', 'href' => '/admin/users', 'icon' => '☻'],
                ['label' => 'Promotions', 'href' => '/admin/promotions', 'icon' => '★'],
                ['label' => 'Content (CMS)', 'href' => '/admin/pages', 'icon' => '◫'],
                ['label' => 'Service Requests', 'href' => '/admin/tickets', 'icon' => '☏'],
                ['label' => 'Audit Logs', 'href' => '/admin/audit', 'icon' => '◰'],
            ],
        ];
    }
}
