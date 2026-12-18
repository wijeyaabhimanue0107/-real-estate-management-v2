@extends('layouts.app')

@section('title', $property->exists ? 'Edit Property' : 'Add Property')

@section('content')
    <section class="panel">
        <h1>{{ $property->exists ? 'Edit Property' : 'Add Property' }}</h1>
        <form method="POST" action="{{ $property->exists ? route('properties.update', $property) : route('properties.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($property->exists)
                @method('PUT')
            @endif

            <label for="title">Property Title</label>
            <input id="title" name="title" value="{{ old('title', $property->title) }}" required maxlength="255">
            @error('title') <p class="error">{{ $message }}</p> @enderror

            <label for="property_image">Property Image {{ $property->exists ? '(optional; choose a new image to replace it)' : '' }}</label>
            <input id="property_image" type="file" name="property_image" accept=".jpg,.jpeg,.png,.webp" {{ $property->exists ? '' : 'required' }}>
            @error('property_image') <p class="error">{{ $message }}</p> @enderror
            @if ($property->exists)
                <p class="muted">Current image: {{ basename($property->property_image) }}</p>
            @endif

            <label for="description">Description</label>
            <textarea id="description" name="description" required>{{ old('description', $property->description) }}</textarea>
            @error('description') <p class="error">{{ $message }}</p> @enderror

            <label for="location">Location / Address</label>
            <input id="location" name="location" value="{{ old('location', $property->location) }}" required maxlength="255">
            @error('location') <p class="error">{{ $message }}</p> @enderror

            <label for="price">Price</label>
            <input id="price" type="number" name="price" value="{{ old('price', $property->price) }}" required min="0" step="0.01">
            @error('price') <p class="error">{{ $message }}</p> @enderror

            <label for="contact_number">Contact Number</label>
            <input id="contact_number" type="tel" name="contact_number" value="{{ old('contact_number', $property->contact_number) }}" required maxlength="30">
            @error('contact_number') <p class="error">{{ $message }}</p> @enderror

            <button type="submit">{{ $property->exists ? 'Save Changes' : 'Publish Listing' }}</button>
            <a class="button" href="{{ route('properties.mine') }}">Cancel</a>
        </form>
    </section>
@endsection
