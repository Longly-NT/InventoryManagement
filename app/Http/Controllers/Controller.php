<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Data every page needs for the layout (topbar/sidebar admin info).
     */
    protected function base(): array
    {
        return ['admin' => Admin::find(session('admin_id'))];
    }

    /**
     * Convert an uploaded image file into a storable data URI, or null if no file was sent.
     */
    protected function imageDataUri(Request $r, string $field): ?string
    {
        if (!$r->hasFile($field)) {
            return null;
        }
        $r->validate([$field => 'image|mimes:jpg,jpeg,png,webp|max:2048']);
        $file = $r->file($field);
        return 'data:'.$file->getMimeType().';base64,'.base64_encode(file_get_contents($file->getRealPath()));
    }
}
