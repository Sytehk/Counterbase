<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaxComponent;
use App\Models\TaxGroup;
use Illuminate\View\View;

/**
 * Settings → Tax hub. Two cards: Components and Groups, each linking to
 * its CRUD page. Any future tax cards (Exemptions, Reverse-charge,
 * Composition, Country reset) belong here too.
 */
class TaxSettingsController extends Controller
{
    public function index(): View
    {
        $this->authorize('settings.tax.view');

        return view('admin.settings.tax.index', [
            'componentCount' => TaxComponent::query()->count(),
            'groupCount'     => TaxGroup::query()->count(),
            'defaultGroup'   => TaxGroup::default(),
        ]);
    }
}
