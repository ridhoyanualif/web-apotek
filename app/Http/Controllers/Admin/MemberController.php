<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{
    //
    public function index()
    {
        $members = Member::select('id', 'name', 'telephone', 'point', 'status')->get();
        return view('members.index', compact('members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'telephone' => 'required|string|min:12|unique:members,telephone',
        ]);

        Member::create([
            'name' => $request->name,
            'telephone' => $request->telephone,
        ]);

        return redirect()->back()->with('success', 'Member berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'telephone' => 'sometimes|string|min:12|unique:members,telephone,' .$member->id,
            'point' => 'sometimes|integer|min:0',
            'status' => 'sometimes|in:active,non-active',
        ]);
        $member->update([
            'name' => $request->name,
            'telephone' => $request->telephone,
            'point' => $request->point,
            'status' => $request->status,
        ]);
        return redirect()->back()->with('success', 'Member berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        if($member->status === 'active') {
            return redirect()->back()->with('error', 'Member dalam status active');
        } else {
            $member->delete();
            return redirect()->back()->with('success', 'Member berhasil dihapus.');
        }
    }

    public function search(Request $request)
    {
        $telephone = $request->input('telephone');
        if (!$telephone) {
            return response()->json(['error' => 'Telephone is required'], 400);
        }

        $member = Member::where('telephone', $telephone)->first();

        if (!$member) {
            return response()->json(['error' => 'Member not found'], 404);
        }

        return response()->json([
            'id' => $member->id,
            'name' => $member->name,
            'point' => $member->point,
            'status' => $member->status,
        ]);
    }
}
