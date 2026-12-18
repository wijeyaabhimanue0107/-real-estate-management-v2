<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(): View
    {
        $properties = Property::with('user')->latest()->paginate(12);

        return view('properties.index', [
            'properties' => $properties,
            'heading' => 'All Properties',
        ]);
    }

    public function myListings(Request $request): View
    {
        $properties = $request->user()->properties()->with('user')->latest()->paginate(12);

        return view('properties.index', [
            'properties' => $properties,
            'heading' => 'My Listings',
        ]);
    }

    public function create(): View
    {
        return view('properties.form', ['property' => new Property()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['property_image'] = $this->storeImage($request->file('property_image'));

        $request->user()->properties()->create($validated);

        return redirect()->route('properties.mine')->with('status', 'Property listing created.');
    }

    public function edit(Request $request, Property $property): View
    {
        $property = $request->user()->properties()->findOrFail($property->id);

        return view('properties.form', ['property' => $property]);
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        $property = $request->user()->properties()->findOrFail($property->id);
        $validated = $request->validate($this->rules(false));

        if ($request->hasFile('property_image')) {
            $newImage = $this->storeImage($request->file('property_image'));
            $validated['property_image'] = $newImage;
        }

        $oldImage = $request->hasFile('property_image') ? $property->property_image : null;
        $property->update($validated);

        if ($oldImage !== null) {
            $this->deleteImage($oldImage);
        }

        return redirect()->route('properties.mine')->with('status', 'Property listing updated.');
    }

    public function destroy(Request $request, Property $property): RedirectResponse
    {
        $property = $request->user()->properties()->findOrFail($property->id);
        $imagePath = $property->property_image;
        $property->delete();
        $this->deleteImage($imagePath);

        return redirect()->route('properties.mine')->with('status', 'Property listing deleted.');
    }

    private function rules(bool $imageRequired = true): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'property_image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['required', 'string', 'max:10000'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'contact_number' => ['required', 'string', 'max:30'],
        ];
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = $image->store('properties', 'public');

        if ($path === false) {
            throw new \RuntimeException('The property image could not be saved.');
        }

        return $path;
    }

    private function deleteImage(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new \RuntimeException('The property image could not be deleted.');
        }
    }
}
