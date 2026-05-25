@extends('layouts.main')

@section('content')
<div class="container">
    <div class="workflow-header mb-4 d-flex justify-content-between align-items-center">
        <h2 class="h4 mb-0">Opportunity to Order Conversion Workflow</h2>
        <span class="badge bg-success">Status Tracking & Outcomes</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @forelse($opportunities as $opportunity)
        @include('opportunities.opportunity-form', ['opportunity' => $opportunity])
    @empty
        <div class="alert alert-info text-center shadow-sm">
            No active pipeline tracking segments found. Run your database seeders to populate demo items.
        </div>
    @endforelse
</div>
@endsection
