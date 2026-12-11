<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrivacyPolicy;
use Illuminate\Http\Request;

class PrivacyPolicyController extends Controller
{
    public function index()
    {
        $privacy = PrivacyPolicy::first();

        if (!$privacy) {
            $privacy = new PrivacyPolicy();
            $privacy->title = '';
            $privacy->content = '';
        }

        return view('admin.privacy-policy.index', compact('privacy'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
        ]);

        $privacy = PrivacyPolicy::first();

        if (!$privacy) {
            $privacy = new PrivacyPolicy();
        }

        $privacy->title = $request->input('title') ?: 'Privacy Policy';
        $privacy->content = $request->content;
        $privacy->save();

        return back()->with('success', 'Privacy Policy updated successfully.');
    }
}
