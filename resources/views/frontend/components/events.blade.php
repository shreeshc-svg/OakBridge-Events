    <section class="pricing-section">

        <div class="anim-icons">

            <span class="icon icon-circle-green wow fadeIn"></span>

            <span class="icon icon-circle-blue wow fadeIn"></span>

            <span class="icon icon-circle-pink wow fadeIn"></span>

        </div>



        <div id="tickets" class="auto-container">

            <div class="sec-title text-center">

                @php $programme = \App\Support\PageContent::get('home.programme'); @endphp
                <span class="title">{{ $programme['eyebrow'] ?: $setting->bname }}</span>

                <h2>{{ $programme['heading'] }}</h2>

            </div>

            <div class="auto-container">
                {{-- side by side: two per row (three when there are 3+ events), stacked on phones --}}
                @php $eventCol = $services->count() > 2 ? 'col-lg-4 col-md-6' : 'col-lg-6 col-md-6'; @endphp
                <div class="row justify-content-center clearfix ob-events ob-events--{{ min(3, max(1, $services->count())) }}">
                    @foreach ($services as $service)
                        <div class="contact-column {{ $eventCol }} col-12 mb-4">
                            <div class="card rounded-1 overflow-hidden ob-event-card">
                                <img class="ob-event-card__img" src="{{ asset('public/uploads/images/service/' . $service->image) }}" alt="{{ $service->title }}">
                                <div class="card-body ob-event-card__body">
                                    <div class="ob-event-card__head">
                                        <div class="ob-event-card__title">
                                            <h4>{{ $service->title }}</h4>
                                            <span class="icon far fa-clock"></span>
                                            {{ \Carbon\Carbon::parse($service->date)->format('H:i D, d M Y') }}
                                        </div>
                                        <span class="ob-event-card__place"><i class="icon flaticon-map"></i> New Delhi</span>
                                    </div>
                                    @if ($service->excerpt)
                                        <p class="ob-event-card__text">{{ Str::limit($service->excerpt, 150) }}</p>
                                    @endif

                                    @php
                                        $showSchedule = $service->show_schedule_button ?? true;
                                        $reportLink = $service->reportLink();
                                    @endphp
                                    @if ($showSchedule || $reportLink)
                                        <div class="btn-box w-100 ob-event-card__buttons">
                                            @if ($showSchedule)
                                                <a href="{{ route('service.detail', $service->slug) }}"
                                                    class="theme-btn btn-style-one w-100"><span class="btn-title">View Schedule</span></a>
                                            @endif
                                            @if ($reportLink)
                                                <a href="{{ $reportLink }}" class="theme-btn btn-style-one ob-report-btn w-100 {{ $showSchedule ? 'mt-2' : '' }}"
                                                    @unless ($service->hasReportFile()) target="_blank" rel="noopener" @endunless>
                                                    <span class="btn-title"><i class="far fa-file-alt mr-1"></i> {{ $service->reportLabel() }}</span></a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </section>
