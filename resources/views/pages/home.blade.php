@extends('layouts.app')

@section('title', __('Home Title'))

@section('content')
    @include('sections.hero', ['owner' => $owner])
    @include('sections.projects', ['projects' => $projects])
    @include('sections.skills', [
        'coreStack' => $coreStack,
        'skillCategories' => $skillCategories,
    ])
    @include('sections.experience', ['experiences' => $experiences])
    @include('sections.certifications', ['certifications' => $certifications])
    @include('sections.about', ['owner' => $owner])
    @include('sections.contact', ['owner' => $owner])
@endsection
