<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use HandlesImages;

    public function index(Request $request): View
    {
        $facilities = Facility::query()
            ->orderBy('name')
            ->paginate(8)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.form', [
            'facility' => new Facility(),
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'), 'facilities');
        } else {
            unset($data['image']);
        }

        Facility::query()->create($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', [
            'facility' => $facility,
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $newPath = $this->storeImage($request->file('image'), 'facilities');
            $this->deleteImage($facility->image);
            $data['image'] = $newPath;
        }

        $facility->update($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deleteImage($facility->image);
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }
}
