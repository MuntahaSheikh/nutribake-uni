<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteContent;
use Illuminate\Http\Request;

class WebsiteContentController extends Controller
{
    public function index()
    {
        $content = WebsiteContent::getMasterSettings();
        return response()->json($content);
    }

    public function show($id)
    {
        $content = WebsiteContent::findOrFail($id);
        return response()->json($content);
    }

    /**
     * Update Live CMS Content
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'badge_text'         => 'required|string|max:255',
            'cta_button_text'    => 'required|string|max:255',
            'headline_primary'   => 'required|string|max:255',
            'headline_highlight' => 'required|string|max:255',
            'description'        => 'required|string',
            'card1_icon'         => 'required|string|max:10',
            'card1_title'        => 'required|string|max:255',
            'card1_desc'         => 'required|string',
            'card2_icon'         => 'required|string|max:10',
            'card2_title'        => 'required|string|max:255',
            'card2_desc'         => 'required|string',
        ]);

        $content = WebsiteContent::findOrFail($id);
        $content->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Live website content updated & published successfully!',
            'content' => $content
        ]);
    }

    /**
     * Restore Master Defaults
     */
    public function restoreDefaults()
    {
        $content = WebsiteContent::findOrFail(1);
        $content->update([
            'badge_text'         => 'NutriBake Botanical Bakery',
            'cta_button_text'    => 'Taste the Bakes',
            'headline_primary'   => 'Better Nutrition.',
            'headline_highlight' => 'Baked with Love.',
            'description'        => 'Pure prebiotic bakes crafted with sweet green banana flour, wholesome California almonds, and natural dietary fiber. Wholesome bakery comfort made gentle on your digestion.',
            'card1_icon'         => '🍯',
            'card1_title'        => 'Naturally Sweetened',
            'card1_desc'         => 'Sweetened gently with unripe green banana and organic dates—zero refined cane sugars.',
            'card2_icon'         => '🌾',
            'card2_title'        => '7.2g Prebiotic RS2',
            'card2_desc'         => 'Type-2 resistant starch ferments deeply in the microbiome to foster sustained satiety.',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Website content restored to master factory defaults!',
            'content' => $content
        ]);
    }
}
