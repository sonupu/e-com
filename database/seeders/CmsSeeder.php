<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\Promotion;
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['About Us', 'about-us', 'company', '<p>PU is a B2B commerce platform serving retail customers, dealers, distributors and corporate procurement teams across India.</p>'],
            ['Certifications', 'certifications', 'company', '<p>Our products meet ISI, BIS and applicable industrial standards. Certificates are available on request.</p>'],
            ['Warranty Information', 'warranty', 'company', '<p>Products carry a standard manufacturer warranty. Warranty terms vary by category and are listed on each product page.</p>'],
            ['Returns Policy', 'returns-policy', 'legal', '<p>Returns are accepted within 7 days of delivery for unused items in original packaging. Raise a return from your account dashboard.</p>'],
            ['Privacy Policy', 'privacy-policy', 'legal', '<p>We process personal data in line with applicable law. See our DPDP and GDPR notices for details.</p>'],
            ['DPDP Notice', 'dpdp-notice', 'legal', '<p>In accordance with the Digital Personal Data Protection Act, 2023, we collect consent, limit processing to stated purposes, and honour data principal requests.</p>'],
            ['GDPR Notice', 'gdpr-notice', 'legal', '<p>For EU data subjects we support consent management, data portability and account deletion workflows.</p>'],
            ['Contact', 'contact', 'company', '<p>Email: sales@PU.test · Phone: 1800-000-000 · Mon–Sat, 9am–7pm IST.</p>'],
            ['FAQ', 'faq', 'support', '<p><strong>How do I get dealer pricing?</strong> Register as a dealer and await verification.</p><p><strong>How does RFQ work?</strong> Add items to a quote request; our team responds with pricing and validity.</p>'],
        ];

        foreach ($pages as [$title, $slug, $group, $body]) {
            CmsPage::create([
                'title' => $title, 'slug' => $slug, 'group' => $group,
                'body' => $body, 'is_published' => true,
            ]);
        }

        Promotion::create([
            'name' => 'Launch Offer 10%', 'code' => 'LAUNCH10', 'type' => 'percent',
            'value' => 10, 'min_order' => 2000, 'is_active' => true,
        ]);
        Promotion::create([
            'name' => 'Bulk ₹500 Off', 'code' => 'BULK500', 'type' => 'fixed',
            'value' => 500, 'min_order' => 10000, 'is_active' => true,
        ]);
    }
}
