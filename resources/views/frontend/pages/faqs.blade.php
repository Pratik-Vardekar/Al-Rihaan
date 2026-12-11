@extends('layouts.front')

@section('title', 'Frequently Asked Questions (FAQs) | Al Rihan Perfumes')
@section('meta_description', 'Find answers to frequently asked questions about Al Rihan luxury perfumes, orders,
    delivery timelines, returns, and ingredients.')
@section('meta_keywords', 'faqs, al rihan questions, perfume shipping, return policy, fragrance longevity, al rihan
    help')

@section('content')
    <main class="pageWrapper">
        <div class="faq-page-wrapper">

            <div class="cloudWrap position-relative d-none d-lg-block">
                <div class="container clouds position-relative"></div>
            </div>

            <!-- BREADCRUMB -->
            <nav class="shop-breadcrumb mb-4" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <strong aria-current="page">Frequently Asked Questions</strong>
            </nav>

            <section class="py-5 overflow-hidden">
                <div class="container mb-5">

                    <!-- HERO HEADER -->
                    <div class="faq-hero text-center mb-4">
                        <span class="faq-subtitle">HELP & SUPPORT</span>

                        <h1 class="faq-title">Frequently Asked Questions</h1>

                        <p class="faq-description">
                            Explore answers to commonly asked questions about our artisanal luxury perfumes, orders,
                            delivery, returns, and fragrance care.
                        </p>

                        <h2 class="sectTitle fw-bold txtred">Help Center</h2>

                        <!-- SEARCH BAR -->
                        <div class="faq-search-wrapper">
                            <i data-lucide="search" class="faq-search-icon"></i>

                            <input type="text" id="faqSearchInput" class="faq-search-input"
                                placeholder="Search questions (e.g. shipping, returns, longevity, tester...)"
                                autocomplete="off">

                            <button type="button" id="faqSearchClear" class="faq-search-clear" aria-label="Clear search">
                                <i data-lucide="x"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mx-auto generalContent" style="max-width:1000px;">

                        @php
                            $helpCategories = $helpCategories ?? collect();
                            $totalFaqs = $totalFaqs ?? ($helpCategories->sum(function ($cat) {
                                return (isset($cat->activeFaqs) && $cat->activeFaqs) ? $cat->activeFaqs->count() : 0;
                            }) ?? 0);
                            $fallbackFaqs = $fallbackFaqs ?? [];
                        @endphp

                        @if ($totalFaqs > 0)

                            <!-- DYNAMIC CATEGORY FILTER -->
                            <div class="faq-category-nav" id="faqCategoryNav">

                                <button type="button" class="faq-pill-btn is-active" data-filter="all">
                                    All Questions
                                    <span class="faq-pill-count">({{ $totalFaqs }})</span>
                                </button>

                                @foreach ($helpCategories as $category)
                                    @if ($category->activeFaqs->count() > 0)
                                        <button type="button" class="faq-pill-btn" data-filter="cat-{{ $category->id }}">

                                            {{ $category->title }}

                                            <span class="faq-pill-count">
                                                ({{ $category->activeFaqs->count() }})
                                            </span>
                                        </button>
                                    @endif
                                @endforeach

                            </div>

                            <!-- DYNAMIC FAQ LIST -->
                            <div class="faq-content-area" id="faqContentArea">

                                @foreach ($helpCategories as $category)
                                    @if ($category->activeFaqs->count() > 0)
                                        <div class="faq-category-group" data-category-group="cat-{{ $category->id }}">

                                            <div class="faq-category-heading">
                                                <h2>{{ $category->title }}</h2>

                                                <span class="badge">
                                                    {{ $category->activeFaqs->count() }} FAQs
                                                </span>
                                            </div>

                                            <div class="faq-items-list">

                                                @foreach ($category->activeFaqs as $faq)
                                                    <details class="faq-accordion-item"
                                                        data-category="cat-{{ $category->id }}">

                                                        <summary>
                                                            <span class="faq-q-text">
                                                                {{ $faq->question }}
                                                            </span>

                                                            <span class="faq-icon-bubble">
                                                                <i data-lucide="plus"></i>
                                                            </span>
                                                        </summary>

                                                        <div class="faq-answer-body">
                                                            <p>{!! nl2br(e($faq->answer)) !!}</p>
                                                        </div>

                                                    </details>
                                                @endforeach

                                            </div>
                                        </div>
                                    @endif
                                @endforeach

                            </div>
                        @else
                            <!-- FALLBACK CATEGORY FILTER -->
                            <div class="faq-category-nav" id="faqCategoryNav">

                                <button type="button" class="faq-pill-btn is-active" data-filter="all">
                                    All Questions
                                    <span class="faq-pill-count">
                                        ({{ collect($fallbackFaqs)->sum(fn($group) => count($group['faqs'] ?? [])) }})
                                    </span>
                                </button>

                                @foreach ($fallbackFaqs as $groupTitle => $groupData)
                                    <button type="button" class="faq-pill-btn"
                                        data-filter="grp-{{ Str::slug($groupTitle) }}">

                                        {{ $groupTitle }}

                                        <span class="faq-pill-count">
                                            ({{ count($groupData['faqs'] ?? []) }})
                                        </span>
                                    </button>
                                @endforeach

                            </div>

                            <!-- FALLBACK FAQ LIST -->
                            <div class="faq-content-area" id="faqContentArea">

                                @foreach ($fallbackFaqs as $groupTitle => $groupData)
                                    <div class="faq-category-group" data-category-group="grp-{{ Str::slug($groupTitle) }}">

                                        <div class="faq-category-heading">
                                            <h2>{{ $groupTitle }}</h2>

                                            <span class="badge">
                                                {{ count($groupData['faqs'] ?? []) }} FAQs
                                            </span>
                                        </div>

                                        <div class="faq-items-list">

                                            @foreach ($groupData['faqs'] ?? [] as $faq)
                                                <details class="faq-accordion-item"
                                                    data-category="grp-{{ Str::slug($groupTitle) }}">

                                                    <summary>
                                                        <span class="faq-q-text">
                                                            {{ $faq['question'] }}
                                                        </span>

                                                        <span class="faq-icon-bubble">
                                                            <i data-lucide="plus"></i>
                                                        </span>
                                                    </summary>

                                                    <div class="faq-answer-body">
                                                        <p>{{ $faq['answer'] }}</p>
                                                    </div>

                                                </details>
                                            @endforeach

                                        </div>
                                    </div>
                                @endforeach

                            </div>

                        @endif

                        <!-- NO SEARCH RESULTS -->
                        <div id="faqNoResults" class="faq-no-results text-center py-5" style="display:none;">

                            <div class="mb-3">
                                <i data-lucide="search-x" style="width:48px;height:48px;color:#a47b45;">
                                </i>
                            </div>

                            <h4>No Matching Questions Found</h4>

                            <p class="text-muted">
                                We couldn't find an answer matching your search.
                                Please reach out to our fragrance consultants.
                            </p>

                            <button type="button" class="btn-faq-reset" id="faqResetSearchBtn">
                                View All FAQs
                            </button>

                        </div>

                    </div>
                </div>
            </section>

            <!-- CONTACT SUPPORT -->
            <div class="faq-contact-card">

                <span class="faq-cta-badge">STILL HAVE QUESTIONS?</span>

                <h3 class="faq-cta-heading">
                    We Are Always Here To Help
                </h3>

                <p class="faq-cta-text">
                    Cannot find the answer you are looking for?
                    Our dedicated fragrance specialists are pleased to assist
                    you with personal consultations and order inquiries.
                </p>

                <div class="faq-cta-buttons">

                    <a href="{{ route('contact.us') }}" class="faq-cta-btn-primary">
                        <i data-lucide="mail"></i>
                        <span>Contact Support</span>
                    </a>

                    <a href="tel:07021342265" class="faq-cta-btn-secondary">
                        <i data-lucide="phone"></i>
                        <span>Call 070213 42265</span>
                    </a>

                    <a href="https://wa.me/917021342265" target="_blank" rel="noopener noreferrer"
                        class="faq-cta-btn-secondary">
                        <i data-lucide="message-circle"></i>
                        <span>WhatsApp Us</span>
                    </a>

                </div>
            </div>

        </div>
    </main>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            if (window.lucide) {
                window.lucide.createIcons();
            }

            const searchInput = document.getElementById('faqSearchInput');
            const searchClear = document.getElementById('faqSearchClear');
            const resetBtn = document.getElementById('faqResetSearchBtn');

            const categoryBtns = document.querySelectorAll('.faq-pill-btn');
            const categoryGroups = document.querySelectorAll('.faq-category-group');
            const noResults = document.getElementById('faqNoResults');

            let currentFilter = 'all';

            // FAQ SEARCH AND CATEGORY FILTER
            function filterFaqs() {

                const query = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;

                if (searchClear) {
                    searchClear.style.display = query.length > 0 ? 'block' : 'none';
                }

                categoryGroups.forEach(group => {

                    const groupFilter = group.getAttribute('data-category-group');

                    const matchesCategory =
                        currentFilter === 'all' || currentFilter === groupFilter;

                    let groupVisibleItems = 0;

                    const items = group.querySelectorAll('.faq-accordion-item');

                    items.forEach(item => {

                        const question =
                            item.querySelector('.faq-q-text')?.textContent.toLowerCase() || '';

                        const answer =
                            item.querySelector('.faq-answer-body')?.textContent.toLowerCase() || '';

                        const matchesSearch =
                            query === '' ||
                            question.includes(query) ||
                            answer.includes(query);

                        if (matchesCategory && matchesSearch) {

                            item.style.display = '';

                            groupVisibleItems++;
                            visibleCount++;

                            if (query.length >= 3) {
                                item.open = true;
                            }

                        } else {

                            item.style.display = '';
                            item.hidden = true;
                            return;

                        }

                        item.hidden = false;

                    });

                    group.style.display = groupVisibleItems > 0 ? '' : 'none';

                });

                if (noResults) {
                    noResults.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            }

            // CATEGORY FILTER
            categoryBtns.forEach(btn => {

                btn.addEventListener('click', function() {

                    categoryBtns.forEach(b => b.classList.remove('is-active'));

                    this.classList.add('is-active');

                    currentFilter = this.getAttribute('data-filter');

                    filterFaqs();

                });

            });

            // SEARCH INPUT
            if (searchInput) {
                searchInput.addEventListener('input', filterFaqs);
            }

            // CLEAR SEARCH
            if (searchClear) {

                searchClear.addEventListener('click', function() {

                    searchInput.value = '';

                    filterFaqs();

                    searchInput.focus();

                });

            }

            // RESET SEARCH
            if (resetBtn) {

                resetBtn.addEventListener('click', function() {

                    searchInput.value = '';

                    const allBtn = document.querySelector(
                        '.faq-pill-btn[data-filter="all"]'
                    );

                    if (allBtn) {

                        categoryBtns.forEach(b => b.classList.remove('is-active'));

                        allBtn.classList.add('is-active');

                        currentFilter = 'all';

                    }

                    filterFaqs();

                });

            }

        });
    </script>
@endpush
