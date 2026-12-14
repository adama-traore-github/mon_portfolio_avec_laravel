@extends('layouts.app')

@section('title', '404 - '.__('NotFoundTitle'))

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center flex flex-col items-center justify-center min-h-[60vh]">
    <span class="px-4 py-1.5 rounded-full bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 text-xs font-extrabold uppercase tracking-widest mb-6">
        404
    </span>
    <h1 class="text-4xl sm:text-5xl font-extrabold text-white mb-4">
        {{ __('NotFoundTitle') }}
    </h1>
    <p class="text-slate-400 text-base sm:text-lg mb-8 max-w-md">
        {{ __('NotFoundDesc') }}
    </p>
    <div class="flex flex-wrap items-center justify-center gap-4">
        <a href="{{ route('home') }}" class="px-6 py-3 bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold rounded-xl transition-all text-sm inline-flex items-center gap-2">
            <i class="fa-solid fa-house" aria-hidden="true"></i>
            <span>{{ __('Back Home') }}</span>
        </a>
        <a href="{{ route('home') }}#projects" class="px-6 py-3 bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 font-semibold rounded-xl transition-all text-sm inline-flex items-center gap-2">
            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
            <span>{{ __('Projects') }}</span>
        </a>
    </div>
</section>
@endsection
