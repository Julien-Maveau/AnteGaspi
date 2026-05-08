<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;

class AdminStoreController extends Controller
{
    public function index() {
        $stores = Store::withCount(['users','products','orders'])->paginate(15);
        return view('admin.stores.index', compact('stores'));
    }

    public function create() {
        return view('admin.stores.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name'        => 'required|string|max:150',
            'address'     => 'nullable|string|max:200',
            'city'        => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'phone'       => 'nullable|string|max:20',
        ]);
        Store::create($data);
        return redirect()->route('admin.stores.index')->with('success', __('messages.store_created'));
    }

    public function edit(Store $store) {
        return view('admin.stores.edit', compact('store'));
    }

    public function update(Request $request, Store $store) {
        $data = $request->validate([
            'name'        => 'required|string|max:150',
            'address'     => 'nullable|string|max:200',
            'city'        => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'phone'       => 'nullable|string|max:20',
            'is_active'   => 'boolean',
        ]);
        $store->update($data);
        return redirect()->route('admin.stores.index')->with('success', __('messages.store_updated'));
    }

    public function destroy(Store $store) {
        $store->delete();
        return back()->with('success', __('messages.store_deleted'));
    }

    public function overview() {
        $stores = Store::withCount(['users','products','orders'])->get();
        return view('admin.stores.overview', compact('stores'));
    }
}
