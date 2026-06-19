<?php

namespace App\Livewire\Storefront;

use App\Models\CmsPage;
use Livewire\Component;

class SupportCenter extends Component
{
    public function render()
    {
        return view('livewire.storefront.support-center', [
            'faq' => CmsPage::where('slug', 'faq')->first(),
        ]);
    }
}
