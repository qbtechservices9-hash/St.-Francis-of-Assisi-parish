@extends('layouts.site')

@section('title', 'Friars Who Served')

@section('content')
  <section class="relative overflow-hidden hero-3d">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(148,163,184,0.15),_transparent_35%),linear-gradient(135deg,#0f172a,#1e293b_50%,#0f172a)]"></div>
    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center text-white hero-intro hero-delay-1">
      <p class="section-kicker text-slate-300">Church History</p>
      <h1 class="text-4xl md:text-5xl font-semibold mt-4">Friars Who Served the Church</h1>
      <p class="text-lg text-white/75 mt-4 max-w-3xl mx-auto">
        A historical roll of the friars who served this parish from the beginning to the present, together with their years of service and collaborators.
      </p>
    </div>
  </section>

  <section class="py-20 bg-slate-50 dark:bg-slate-900/60">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-14">
        <p class="section-kicker">Service Timeline</p>
        <h2 class="section-title mt-3">A record of pastoral service and partnership</h2>
        <p class="section-lead mt-4">
          Each entry highlights when a friar served the parish and the collaborators who worked alongside him during that period.
        </p>
      </div>

      <div class="relative space-y-8 before:absolute before:left-7 before:top-0 before:h-full before:w-px before:bg-slate-200 dark:before:bg-slate-800 md:before:left-[6.55rem]">
        @forelse ($friars as $friar)
          <article class="relative pl-16 md:pl-32">
            <div class="absolute left-4 top-10 h-7 w-7 rounded-full border-4 border-slate-50 dark:border-slate-900 bg-slate-900 dark:bg-slate-100 shadow md:left-[5.7rem]"></div>
            <div class="card overflow-hidden">
              <div class="grid grid-cols-1 md:grid-cols-[220px_1fr]">
                <div class="bg-slate-100 dark:bg-slate-800/80 p-6 flex items-center justify-center border-b md:border-b-0 md:border-r border-slate-200 dark:border-slate-700">
                  @if ($friar->photo_url)
                    <img
                      src="{{ $friar->photo_url }}"
                      alt="{{ $friar->name }}"
                      class="h-48 w-48 rounded-[1.75rem] object-cover shadow-[0_18px_35px_rgba(15,23,42,0.1)]"
                      loading="lazy"
                    >
                  @else
                    <div class="h-48 w-48 rounded-[1.75rem] bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-700 dark:to-slate-800 flex items-center justify-center text-slate-800 dark:text-slate-100 text-5xl font-semibold">
                      {{ strtoupper(substr($friar->name, 0, 1)) }}
                    </div>
                  @endif
                </div>

                <div class="p-8">
                  <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex rounded-full bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.22em] text-slate-800 dark:text-slate-200">
                      {{ $friar->service_period_label }}
                    </span>
                  </div>
                  <h3 class="text-3xl font-semibold mt-5">{{ $friar->name }}</h3>

                  @if (!empty($friar->collaborators))
                    <div class="mt-6">
                      <p class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-500 dark:text-slate-400">Collaborators</p>
                      <div class="flex flex-wrap gap-2 mt-3">
                        @foreach ($friar->collaborators as $collaborator)
                          <span class="inline-flex rounded-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2 text-sm text-slate-600 dark:text-slate-300">
                            {{ $collaborator }}
                          </span>
                        @endforeach
                      </div>
                    </div>
                  @endif

                  @if ($friar->notes)
                    <p class="text-slate-600 dark:text-slate-300 text-lg leading-8 mt-6">{{ $friar->notes }}</p>
                  @endif
                </div>
              </div>
            </div>
          </article>
        @empty
          <div class="card p-10 text-center">
            <p class="section-kicker">Nothing Published Yet</p>
            <h3 class="text-2xl font-semibold mt-3">Friars will appear here once the admin publishes the archive entries.</h3>
          </div>
        @endforelse
      </div>
    </div>
  </section>
@endsection
