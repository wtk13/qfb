<x-layouts.blog
    title="Blog"
    description="Strategies and tips to get more Google reviews for your local business."
    :canonical="route('blog.index')"
    :json-ld="json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Blog',
        'name' => 'The Google Reviews Playbook',
        'description' => 'Strategies and tips to get more Google reviews for your local business.',
        'url' => route('blog.index'),
        'publisher' => [
            '@type' => 'Organization',
            'name' => config('app.name'),
            'url' => url('/'),
        ],
    ], JSON_UNESCAPED_SLASHES)"
>
    <div class="text-center mb-14">
        <h1 class="text-3xl sm:text-4xl font-bold mb-3">The Google Reviews Playbook</h1>
        <p class="text-gray-500 text-lg max-w-lg mx-auto">Strategies and tips to get more Google reviews for your local business.</p>
    </div>

    <div class="space-y-6">
        <article>
            <a href="{{ route('blog.show', 'google-review-names-an-employee') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-indigo-100 px-3 py-1 text-xs font-medium text-indigo-800">Playbook</span>
                    <time datetime="2027-01-01" class="text-sm text-gray-400">January 1, 2027</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">When a Google Review Names One of Your Employees: Praise, Blame, and the Conversation You Owe Them</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">A review that names a staff member changes who you are really answering. Here is how to handle named praise, named complaints, employees who have left, and names that are simply wrong.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'silent-star-ratings-google-reviews-no-text') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-800">Deep Dive</span>
                    <time datetime="2026-12-31" class="text-sm text-gray-400">December 31, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">The Silent Stars: What to Do About Google Reviews That Have a Rating and No Words</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">A Google review with stars and no text still counts, and it still needs handling. Here is what silent ratings do to your profile, whether to reply to them, and how to coax words out of customers without crossing Google's lines.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'asking-for-reviews-in-another-language') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-800">Deep Dive</span>
                    <time datetime="2026-12-26" class="text-sm text-gray-400">December 26, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Asking for a Google Review in a Customer's Own Language</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">An English review request quietly loses customers who did the whole job with you in another language. Here is how to ask in their language, what Google does with the result, and when to leave translation tools alone.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'paying-staff-for-google-reviews') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-indigo-100 px-3 py-1 text-xs font-medium text-indigo-800">Playbook</span>
                    <time datetime="2026-12-21" class="text-sm text-gray-400">December 21, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Should You Pay Your Staff for Google Reviews? Bonuses, Contests, and Where the Line Is</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Rewarding your team for review collection can work or quietly wreck your profile. Here is how to design a bonus that pays for the asking, never the verdict, and stays inside Google's policy and the FTC's rules.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'service-recovery-to-5-star-review') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800">How-To</span>
                    <time datetime="2026-12-16" class="text-sm text-gray-400">December 16, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">The Service Recovery Window: How to Reach an Unhappy Customer Before They Post One Star</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most review strategy ignores one customer type entirely: the one who had a problem, never told you, and is quietly deciding whether to post about it. Here is a step-by-step process for the window before they do - and why recovered customers often write your most credible reviews.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'review-responses-as-sales-tool') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-800">Deep Dive</span>
                    <time datetime="2026-12-11" class="text-sm text-gray-400">December 11, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Your Review Responses Are a Sales Tool. Most Businesses Treat Them Like Paperwork.</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">When you respond to a Google review, you are not just talking to the reviewer. You are writing for every undecided prospect who reads that exchange next. Here is how to shift your approach so your responses do actual selling.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'review-request-follow-up-workflow') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-800">Deep Dive</span>
                    <time datetime="2026-12-06" class="text-sm text-gray-400">December 6, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">When Your Review Request Goes Unanswered: A Follow-Up Workflow That Doesn't Feel Like Spam</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most review request workflows stop at one send. Here is what to do in the gap: how to follow up once, when to follow up, which channel to switch to if needed, and the two signals that mean stop entirely.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-business-profile-suspension-recovery') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-800">Deep Dive</span>
                    <time datetime="2026-12-01" class="text-sm text-gray-400">December 1, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">What to Do When Your Google Business Profile Gets Suspended</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">A suspended Business Profile disappears from Maps and the local pack entirely - but it is usually reversible. Here is how to identify what type of suspension you have, what documentation to gather, and what actually happens to your reviews while the profile is down.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'before-you-launch-review-collection-checklist') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-800">Deep Dive</span>
                    <time datetime="2026-11-26" class="text-sm text-gray-400">November 26, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Before You Send the First Review Request: The Setup Work Most Businesses Skip</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most businesses launch a review collection program with energy they mistake for preparation. Here is the unglamorous setup work - testing links, auditing your profile, choosing your first batch - that separates programs that build momentum from programs that fizzle.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-reviews-vs-bbb-rating') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-purple-100 px-3 py-1 text-xs font-medium text-purple-800">Comparison</span>
                    <time datetime="2026-11-21" class="text-sm text-gray-400">November 21, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Google Reviews vs. BBB Rating: What Each Trust Signal Actually Does for Your Local Business</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most local service businesses treat Google Reviews and a BBB A+ rating as interchangeable trust badges. They are not. Here is what each one communicates, where each one appears, and how to decide where to focus.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'responding-to-reviews-regulated-industries') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-800">Deep Dive</span>
                    <time datetime="2026-11-16" class="text-sm text-gray-400">November 16, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">When Google's Review Guidelines Aren't the Only Rules You're Following</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Healthcare practices, law firms, and financial advisory firms face confidentiality constraints that change how they can respond to Google reviews. Here is what those constraints actually prohibit - and what they still leave open.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'sms-review-request-templates') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800">Templates</span>
                    <time datetime="2026-11-11" class="text-sm text-gray-400">November 11, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">5 SMS Review Request Templates That Actually Fit a Phone Screen</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most review request workflows assume the customer is at a desk. Here are five SMS templates built for specific situations - copy them, adapt the placeholders, and start sending the right message at the right moment.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-review-customer-psychology-myths') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-rose-100 px-3 py-1 text-xs font-medium text-rose-800">Myth-busting</span>
                    <time datetime="2026-11-06" class="text-sm text-gray-400">November 6, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">5 Myths About What Motivates Customers to Leave Google Reviews</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most businesses focus on making reviews easy to leave. Fewer ask why customers review in the first place - and the assumptions behind most review requests turn out to be wrong.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-business-profile-qa-section') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-sky-100 px-3 py-1 text-xs font-medium text-sky-800">Listicle</span>
                    <time datetime="2026-11-01" class="text-sm text-gray-400">November 1, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">The Part of Your Google Business Profile That's Answering Customers Without You</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">The Questions and Answers section on your Google Business Profile is live right now, possibly with responses from strangers. Here are six things that happen when no one is managing it - and what to do about it.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'when-review-request-triggers-negative-review') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-indigo-100 px-3 py-1 text-xs font-medium text-indigo-800">Playbook</span>
                    <time datetime="2026-10-31" class="text-sm text-gray-400">October 31, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">You Sent the Review Request. They Left a 1-Star. Now What?</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most business owners fear that asking for reviews will backfire. Here is the playbook for when it actually does - how to investigate the situation, respond publicly, decide whether to reach out privately, and figure out if your process needs to change.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'owner-objections-asking-for-reviews') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-orange-100 px-3 py-1 text-xs font-medium text-orange-800">Objection Handler</span>
                    <time datetime="2026-10-26" class="text-sm text-gray-400">October 26, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">7 Reasons Business Owners Don't Ask for Reviews (and Why None of Them Hold Up)</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Every business owner has a reason they haven't built a review collection process yet. Here are the seven most common objections - and the straight answer to each one.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-ai-review-summaries') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-800">Deep Dive</span>
                    <time datetime="2026-10-26" class="text-sm text-gray-400">October 26, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Inside Google's AI Review Summary: What It Surfaces, What It Ignores, and What You Can Change</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Google's AI-generated summary paragraph is often the first thing prospective customers read about your business - here is how it is built from your review corpus, what it amplifies, and what you can actually influence.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-review-collection-velocity') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-800">Deep Dive</span>
                    <time datetime="2026-10-21" class="text-sm text-gray-400">October 21, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">The Review Velocity Problem: Why Collecting Reviews Too Fast Can Backfire</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Google's spam filter does not look only at review content - it looks at collection patterns. Here is how velocity triggers work, which collection behaviors draw scrutiny, and how to build a cadence that compounds without inviting removal.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'loyal-customer-leaves-bad-review') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-indigo-100 px-3 py-1 text-xs font-medium text-indigo-800">Playbook</span>
                    <time datetime="2026-10-16" class="text-sm text-gray-400">October 16, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">When a Loyal Customer Leaves a Negative Review: A Playbook for the Hardest Response You'll Write</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">A negative review from a longtime customer is a relationship problem first and a public relations problem second. Here is how to handle the private conversation, write the public response, and come out with both the rating and the relationship intact.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'review-monitoring-routine') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-800">Deep Dive</span>
                    <time datetime="2026-10-11" class="text-sm text-gray-400">October 11, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">The Review Monitoring Routine That Actually Gets Done</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most review monitoring advice is too vague to act on. Here is a minimal, repeatable routine - a weekly triage and a monthly pattern check - that surfaces problems early and turns your review data into real business decisions.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-reviews-vs-angi-home-service-contractors') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-purple-100 px-3 py-1 text-xs font-medium text-purple-800">Comparison</span>
                    <time datetime="2026-10-06" class="text-sm text-gray-400">October 6, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Google Reviews vs. Angi for Home Service Contractors: Where to Actually Build Your Reputation</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Angi and Google Reviews are not competing tools. One is a paid lead channel. The other is a reputation asset you own. Here is how contractors should think about both - and which one to build first.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'negative-review-cluster-playbook') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-indigo-100 px-3 py-1 text-xs font-medium text-indigo-800">Playbook</span>
                    <time datetime="2026-10-01" class="text-sm text-gray-400">October 1, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">When Negative Reviews Pile Up: What to Do in the First 72 Hours</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Multiple negative reviews in a short window require a different response strategy than a single bad review - here is how to read a cluster, respond without making it worse, and get your rating moving again.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'review-request-customer-segments') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-sky-100 px-3 py-1 text-xs font-medium text-sky-800">Listicle</span>
                    <time datetime="2026-09-26" class="text-sm text-gray-400">September 26, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">5 Types of Customers in Your Review Queue (and Why One Script Fails All of Them)</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Every customer in your review queue has a different relationship with your business. A first-timer, a loyal regular, and a referred customer all need different messages - here is how to tell them apart and ask each one in a way that actually gets a response.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-local-services-ads-reviews') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-800">Deep Dive</span>
                    <time datetime="2026-09-21" class="text-sm text-gray-400">September 21, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Google Guaranteed: What Your Review Profile Needs to Qualify (and Stay Qualified)</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Google Local Services Ads sit above every other result in search - and qualifying requires more than a background check. Here is how your review profile determines eligibility, how LSA reviews differ from Business Profile reviews, and what actually causes your ads to get paused.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'negative-google-review-myths') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-rose-100 px-3 py-1 text-xs font-medium text-rose-800">Myth-busting</span>
                    <time datetime="2026-09-16" class="text-sm text-gray-400">September 16, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">5 Negative Google Review Myths That Turn a Manageable Problem Into a Bigger One</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">One bad review feels like it will ruin everything. The assumptions driving that reaction - about ratings math, who your response actually reaches, and what Google's algorithm reads - are almost all wrong. Here is what the evidence actually shows.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'how-to-respond-to-3-star-google-reviews') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800">Templates</span>
                    <time datetime="2026-09-11" class="text-sm text-gray-400">September 11, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">How to Respond to a 3-Star Google Review (7 Templates for the Review That's Hardest to Answer)</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Five-star and one-star reviews have clear response playbooks. Three-star reviews don't - and most owners either default to generic language or give up. Here are seven scenario-specific templates for the middle-ground review.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'first-90-days-google-reviews') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800">Workflow</span>
                    <time datetime="2026-09-06" class="text-sm text-gray-400">September 6, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">From Zero: What the First 90 Days of Google Review Collection Actually Looks Like</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Every review profile was once at zero. The first 90 days of collection set patterns that are hard to change later - here is what actually happens in that opening period and how to set up the foundation right.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-review-sort-order-most-relevant') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-800">Deep Dive</span>
                    <time datetime="2026-09-01" class="text-sm text-gray-400">September 1, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">The First Review a Customer Sees on Your Profile Is Probably Not What You Think</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Google's "Most Relevant" default sort is what every first-time visitor sees - but almost nothing in the platform explains what it actually ranks. Here's what determines which reviews appear first and what you can do about it.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-reviews-vs-trustpilot-service-businesses') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-purple-50 px-3 py-1 text-xs font-medium text-purple-600">Comparison</span>
                    <time datetime="2026-08-31" class="text-sm text-gray-400">August 31, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Google Reviews vs. Trustpilot: What Service Businesses Need to Know Before Splitting Their Attention</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Trustpilot and Google Reviews are structurally different platforms serving different purchase moments. Here is what actually separates them - and which one most service businesses should build first.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'team-review-response-workflow') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-800">Deep Dive</span>
                    <time datetime="2026-08-26" class="text-sm text-gray-400">August 26, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">How to Build a Review Response Process Your Team Can Run Without You</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most business owners write every review response themselves until burnout forces them to stop. A practical framework for distributing the work across your team while keeping your voice, catching escalations, and preventing the drift that undermines even a strong profile.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'qr-codes-vs-direct-review-requests') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-purple-50 px-3 py-1 text-xs font-medium text-purple-600">Comparison</span>
                    <time datetime="2026-08-21" class="text-sm text-gray-400">August 21, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">QR Codes vs. Direct Review Requests: What Each Method Actually Delivers</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Two methods, two different conversion profiles. A practical comparison of QR code passive collection and active post-service outreach - when each one works, where each one quietly fails, and why most businesses end up needing both.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-review-response-mistakes') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-rose-50 px-3 py-1 text-xs font-medium text-rose-600">Myth-busting</span>
                    <time datetime="2026-08-16" class="text-sm text-gray-400">August 16, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">5 Things Business Owners Get Wrong When Responding to Google Reviews</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Responding to every review is good advice. What nobody talks about is how most owners respond - and the five specific habits that quietly undermine even a strong review profile.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-reviews-vs-nextdoor-local-service-businesses') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-purple-50 px-3 py-1 text-xs font-medium text-purple-600">Comparison</span>
                    <time datetime="2026-08-11" class="text-sm text-gray-400">August 11, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Google Reviews vs. Nextdoor Recommendations: Two Different Machines for Two Different Moments</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most local service businesses know they should focus on Google. Fewer have a clear picture of what Nextdoor actually does. Here is how the two platforms work differently, where each one genuinely moves business, and how to allocate your effort between them.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'unusual-google-review-response-templates') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-600">Templates</span>
                    <time datetime="2026-08-06" class="text-sm text-gray-400">August 6, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">6 Response Templates for the Google Reviews That Leave You Staring at a Blank Screen</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most response guides cover two scenarios: happy customer, unhappy customer. These six templates handle the ones that don't fit either pattern - the wrong-business review, the non-customer, the buried complaint, and the review written in a language you don't speak.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-business-profile-myths') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-rose-50 px-3 py-1 text-xs font-medium text-rose-600">Myth-busting</span>
                    <time datetime="2026-08-01" class="text-sm text-gray-400">August 1, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">5 Google Business Profile Myths That Are Quietly Working Against You</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Five common GBP beliefs that sound reasonable but actively work against local rankings - covering business names, categories, the completeness score, Q&A management, and why a profile set up once doesn't stay competitive.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'repurposing-google-reviews-as-marketing') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-sky-50 px-3 py-1 text-xs font-medium text-sky-600">Listicle</span>
                    <time datetime="2026-07-31" class="text-sm text-gray-400">July 31, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">5 Places Your Best Google Review Should Already Be Working</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Your Google reviews are more than a star count. Here are five specific places where your best review text does active conversion work - not just social proof decoration on a platform only searchers ever see.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'how-to-report-fake-google-review') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600">Deep Dive</span>
                    <time datetime="2026-07-26" class="text-sm text-gray-400">July 26, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">How to Report a Fake Google Review - and What Actually Happens After You Do</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Flagging a fake Google review is easy. Getting it removed is not. A guide to the reporting process, what Google's moderation system actually does with your flag, and what to try when the standard path fails.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-review-profile-stages') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600">Deep Dive</span>
                    <time datetime="2026-07-21" class="text-sm text-gray-400">July 21, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">The Advice That Works at 10 Reviews Is Wrong at 100</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Your Google review profile has distinct stages, and the priorities shift at each one. Here is what your collection strategy, message approach, and attention should focus on as the count grows - and why the tactics that built your first 20 reviews can actively hurt you at 200.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-reviews-buying-selling-business') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600">Deep Dive</span>
                    <time datetime="2026-07-16" class="text-sm text-gray-400">July 16, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">What Happens to Your Google Reviews When You Sell (or Buy) a Local Business</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most business sales treat the Google review profile as an afterthought. Here is what buyers and sellers need to know about transferring access, what the profile's history is worth, and how to manage the first 90 days under new ownership.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'what-your-reviews-tell-you') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-sky-50 px-3 py-1 text-xs font-medium text-sky-600">Listicle</span>
                    <time datetime="2026-07-11" class="text-sm text-gray-400">July 11, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">6 Things Your Own Reviews Are Telling You (That Most Business Owners Never Read)</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most business owners scan their star average and move on. Here are six signals hidden inside your review text - about your SEO, your real differentiators, your operational gaps, and who your best customers actually are.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-reviews-vs-facebook-recommendations') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-purple-50 px-3 py-1 text-xs font-medium text-purple-600">Comparison</span>
                    <time datetime="2026-07-06" class="text-sm text-gray-400">July 6, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Google Reviews vs. Facebook Recommendations: What Each Platform Actually Does for Local Businesses</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Facebook rebranded its reviews to Recommendations in 2018 and most businesses still haven't updated their thinking. A practical comparison of what each platform does well, where each one falls short, and how to allocate your collection effort.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'asking-to-update-google-review') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-600">Templates</span>
                    <time datetime="2026-07-01" class="text-sm text-gray-400">July 1, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">After You Fixed the Problem: How to Ask a Customer to Update Their Google Review</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">A resolved complaint doesn't automatically update a negative review. Here are word-for-word scripts for asking a customer to revise what they wrote - and the version of this message you should never send.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'competitor-google-reviews-intelligence') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-sky-50 px-3 py-1 text-xs font-medium text-sky-600">Listicle</span>
                    <time datetime="2026-06-26" class="text-sm text-gray-400">June 26, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">5 Things Your Competitors' Google Reviews Are Telling You Right Now</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Your competitors' Google reviews are sitting in public and telling you exactly what customers in your market value and complain about. Here is how to read that intelligence and turn it into decisions for your own business.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-star-rating-how-it-works') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600">Deep Dive</span>
                    <time datetime="2026-06-21" class="text-sm text-gray-400">June 21, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Your Google Star Rating Is Not a Simple Average</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most business owners treat their Google star rating as straightforward arithmetic - then wonder why removing a bad review barely moves the number. Here is what actually determines the displayed score, how recovery math works, and what inputs genuinely do not help.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-reviews-b2b-clients') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600">Deep Dive</span>
                    <time datetime="2026-06-16" class="text-sm text-gray-400">June 16, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">When Your Customer Is a Business: How to Get Google Reviews From Professional Clients</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Professional clients hesitate to leave reviews for reasons that consumer-facing advice never addresses. Here is how to navigate those hesitations, find the right moment, and build a credible review profile when most of your clients are other businesses.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-reviews-multiple-locations') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600">Deep Dive</span>
                    <time datetime="2026-06-11" class="text-sm text-gray-400">June 11, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Managing Google Reviews Across Multiple Locations: What Changes and What Doesn't</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">A second location means a second review profile - and a second chance to fall behind. Here is what is actually different about review management for multi-location businesses, and how to keep every profile healthy.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'what-makes-google-reviews-persuasive') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-sky-50 px-3 py-1 text-xs font-medium text-sky-600">Listicle</span>
                    <time datetime="2026-06-06" class="text-sm text-gray-400">June 6, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">5 Details Inside a Google Review That Move Buyers Off the Fence</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most reviews are warm, positive, and forgettable. Here are five specific details that make a review genuinely persuasive to a prospective customer - and how to help your customers include them.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-review-red-flags') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-sky-50 px-3 py-1 text-xs font-medium text-sky-600">Listicle</span>
                    <time datetime="2026-06-01" class="text-sm text-gray-400">June 1, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">6 Google Review Red Flags That Send Customers to a Competitor</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most business owners never audit their review profile from a customer's perspective. Here are six patterns that erode trust even when your star average looks fine - and what to do about each one.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'sms-vs-email-review-requests') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-purple-50 px-3 py-1 text-xs font-medium text-purple-600">Comparison</span>
                    <time datetime="2026-05-31" class="text-sm text-gray-400">May 31, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">SMS vs. Email for Google Review Requests: What the Channel Actually Changes</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">SMS and email are not interchangeable for review requests. Here is when each channel has the structural edge, what the legal difference is, and how to sequence both for better results.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'why-customers-dont-leave-reviews') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-sky-50 px-3 py-1 text-xs font-medium text-sky-600">Listicle</span>
                    <time datetime="2026-05-26" class="text-sm text-gray-400">May 26, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">5 Friction Points That Stop Customers From Leaving Reviews (Even When They Mean To)</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Your happy customers say they'll leave a review and then never do. Here are the five specific points where the process breaks down - and what actually fixes each one.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-reviews-disappearing') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-sky-50 px-3 py-1 text-xs font-medium text-sky-600">Listicle</span>
                    <time datetime="2026-05-21" class="text-sm text-gray-400">May 21, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">6 Reasons Your Google Reviews Are Disappearing</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Reviews don't always stick after they're posted. Here are six concrete reasons Google removes or filters reviews - and what you can actually do about each one.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'how-to-respond-to-positive-google-reviews') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-600">Templates</span>
                    <time datetime="2026-05-16" class="text-sm text-gray-400">May 16, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Responding to 5-Star Reviews: 8 Templates That Don't Sound Like a Bot Wrote Them</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most positive review responses are copy-pasted and generic. Here are eight scenario-specific templates organized by what the reviewer actually wrote - so your replies look like a real person read them.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'review-request-timing-customer-journey') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600">Deep Dive</span>
                    <time datetime="2026-05-06" class="text-sm text-gray-400">May 6, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Your Customer Journey Has a Natural Review Moment. Most Businesses Ask at the Wrong One.</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Generic timing advice treats payment as the end of the experience. Here is how to find the actual completion moment in your customer journey and build your review requests around it.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-review-situations-playbook') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-600">Playbook</span>
                    <time datetime="2026-05-01" class="text-sm text-gray-400">May 1, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">6 Awkward Review Situations (and Exactly What to Do in Each One)</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">From discount demands to competitor fake review clusters: a no-nonsense playbook for the review moments that trip up business owners most often.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'anatomy-google-business-profile-converts') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-teal-50 px-3 py-1 text-xs font-medium text-teal-600">Case Study</span>
                    <time datetime="2026-04-26" class="text-sm text-gray-400">April 26, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Anatomy of a Google Business Profile That Actually Converts</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Most Google Business Profiles are set up and forgotten. This teardown shows what separates the profiles that consistently drive calls and direction requests from the ones that just exist.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-review-policy-myths') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-rose-50 px-3 py-1 text-xs font-medium text-rose-600">Myth-busting</span>
                    <time datetime="2026-04-21" class="text-sm text-gray-400">April 21, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">5 Things Local Business Owners Get Wrong About Google's Review Policy</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Review gating, post-review incentives, spam filter surprises, response rate as a ranking signal, and the recency trap. The violations that feel most natural are the ones that put your listing at risk.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-reviews-vs-yelp-local-service-businesses') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-purple-50 px-3 py-1 text-xs font-medium text-purple-600">Comparison</span>
                    <time datetime="2026-04-11" class="text-sm text-gray-400">April 11, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Google Reviews vs. Yelp for Local Service Businesses: Where to Actually Focus Your Energy</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Google Reviews and Yelp are not equivalent platforms. Understand the structural differences, where each drives real decisions, and how to stop splitting your review-collection effort in the wrong direction.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-reviews-restaurant') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-600">Industry Guide</span>
                    <time datetime="2026-03-31" class="text-sm text-gray-400">March 31, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">How to Get More Google Reviews for Your Restaurant (2026 Guide)</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Learn proven strategies to get more Google reviews for your restaurant. Discover when to ask guests, how to train your team, and how to build a review system that fills tables every night.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'how-to-respond-to-negative-google-reviews') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-sky-50 px-3 py-1 text-xs font-medium text-sky-600">Strategy</span>
                    <time datetime="2026-03-28" class="text-sm text-gray-400">March 28, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">How to Respond to Negative Google Reviews (With Examples)</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Learn how to respond to negative Google reviews professionally. Includes copy-and-paste response templates, common mistakes to avoid, and how to turn bad reviews into business wins.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'how-google-reviews-affect-local-seo') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-rose-50 px-3 py-1 text-xs font-medium text-rose-600">SEO</span>
                    <time datetime="2026-03-24" class="text-sm text-gray-400">March 24, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">How Google Reviews Affect Local SEO: What Small Businesses Need to Know (2026)</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Google reviews directly influence your local search rankings. Learn how review quantity, quality, recency, and response rate impact your visibility in Google Maps and local pack results.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-review-link') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-600">How-To</span>
                    <time datetime="2026-03-21" class="text-sm text-gray-400">March 21, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">How to Get Your Google Review Link (3 Fast Methods for 2026)</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Learn how to find and share your Google review link in under 2 minutes. Three step-by-step methods, plus how to create a QR code and automate review collection.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'review-request-email-template-small-business') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-600">Templates</span>
                    <time datetime="2026-03-19" class="text-sm text-gray-400">March 19, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Review Request Email Template for Small Business (Copy & Paste)</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Free review request email templates for small businesses. Copy-and-paste examples that actually get customers to leave Google reviews, plus tips on timing and follow-ups.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'best-way-to-collect-google-reviews-for-dentists') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-600">Industry Guide</span>
                    <time datetime="2026-03-17" class="text-sm text-gray-400">March 17, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">Best Way to Collect Google Reviews for Dentists (2026 Guide)</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Discover the best strategies for dentists to collect more Google reviews. Learn how to ask patients for reviews, automate the process, and build a 5-star dental practice reputation.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'how-to-ask-customers-for-reviews-after-service') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-600">How-To</span>
                    <time datetime="2026-03-13" class="text-sm text-gray-400">March 13, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">How to Ask Customers for Reviews After Service (With Examples)</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Learn exactly when and how to ask customers for reviews after service. Includes email templates, SMS scripts, and proven timing strategies that get more 5-star reviews.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>

        <article>
            <a href="{{ route('blog.show', 'google-reviews-cleaning-business') }}" class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-indigo-100 transition-all duration-200">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-600">Industry Guide</span>
                    <time datetime="2026-03-12" class="text-sm text-gray-400">March 12, 2026</time>
                </div>
                <h2 class="text-xl font-bold group-hover:text-indigo-600 transition">How to Get More Google Reviews for Your Cleaning Business: A Complete Guide</h2>
                <p class="text-gray-500 mt-2 leading-relaxed">Google reviews can make or break a cleaning business. Learn 8 proven strategies to consistently collect 5-star reviews and stand out from the competition.</p>
                <span class="inline-flex items-center mt-4 text-sm font-medium text-indigo-600 group-hover:gap-2 gap-1 transition-all">Read article <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
            </a>
        </article>
    </div>
</x-layouts.blog>
