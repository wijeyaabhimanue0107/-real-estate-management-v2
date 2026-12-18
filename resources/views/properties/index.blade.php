@extends('layouts.app')

@section('title', $heading)

@section('content')
    <h1>{{ $heading }}</h1>
    @if ($properties->isEmpty())
        <p>No property listings yet.</p>
    @else
        <div class="property-list">
            @foreach ($properties as $property)
                <article class="property">
                    <img src="{{ asset('storage/'.$property->property_image) }}" alt="{{ $property->title }}">
                    <h2>{{ $property->title }}</h2>
                    <p><strong>Location:</strong> {{ $property->location }}</p>
                    <p><strong>Price:</strong> {{ number_format((float) $property->price, 2) }}</p>
                    <p>{{ $property->description }}</p>
                    <p><strong>Contact:</strong> {{ $property->contact_number }}</p>
                    <p class="muted">
                        Published by {{ $property->user->name }} on {{ $property->created_at->format('F j, Y') }}
                    </p>
                    @if (auth()->id() === $property->user_id)
                        <a class="button" href="{{ route('properties.edit', $property) }}">Edit</a>
                        <form class="inline" method="POST" action="{{ route('properties.destroy', $property) }}" onsubmit="return confirm('Delete this property listing?')">
                            @csrf
                            @method('DELETE')
                            <button class="danger" type="submit">Delete</button>
                        </form>
                    @endif
                </article>
            @endforeach
        </div>
        <div class="pagination">{{ $properties->links() }}</div>
    @endif
@endsection
