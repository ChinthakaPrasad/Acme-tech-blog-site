<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = $this->admin();

        $this->settings();
        $cats = $this->categories();
        $tags = collect(['Laravel', 'PHP', 'JavaScript', 'AI', 'Security', 'Cloud', 'SEO', 'Performance', 'Mobile', 'DevOps', 'Open Source', 'Tutorial'])
            ->mapWithKeys(fn ($t) => [$t => Tag::firstOrCreate(['slug' => Str::slug($t)], ['name' => $t])]);

        foreach ($this->posts() as $i => $p) {
            $post = Post::updateOrCreate(['slug' => Str::slug($p['title'])], [
                'category_id' => $cats[$p['cat']]->id,
                'user_id' => $admin->id,
                'title' => $p['title'],
                'excerpt' => $p['excerpt'],
                'body' => $p['body'],
                'status' => 'published',
                'published_at' => now()->subDays($i * 2 + 1)->subHours($i * 3),
                'is_featured' => $p['featured'] ?? false,
                'is_trending' => $p['trending'] ?? false,
                'view_count' => $p['views'],
            ]);
            $post->tags()->sync(collect($p['tags'])->map(fn ($t) => $tags[$t]->id));
        }

        $first = Post::published()->latestFirst()->first();
        foreach ([
            ['Aisha Khan', 'Great walkthrough! The caching tip alone saved me a lot of load time.'],
            ['Daniel Perera', 'Clear and practical. Would love a follow-up on queue workers on shared hosting.'],
        ] as [$name, $body]) {
            Comment::firstOrCreate(['post_id' => $first->id, 'name' => $name], [
                'email' => Str::slug($name).'@example.com', 'body' => $body, 'status' => 'approved',
            ]);
        }

    }

    /**
     * Outside local development no default login exists: pass ADMIN_EMAIL and ADMIN_PASSWORD
     * for the first run, or create the account with "php artisan make:filament-user".
     */
    private function admin(): User
    {
        $email = env('ADMIN_EMAIL', app()->isLocal() ? 'admin@example.test' : null);
        $password = env('ADMIN_PASSWORD', app()->isLocal() ? 'password' : null);

        if (! $email || ! $password) {
            return User::first() ?? throw new \RuntimeException(
                'No admin user. Set ADMIN_EMAIL and ADMIN_PASSWORD, or run "php artisan make:filament-user", then seed again.'
            );
        }

        return User::firstOrCreate(['email' => $email], ['name' => 'Acme Tech Team', 'password' => $password]);
    }

    private function settings(): void
    {
        foreach ([
            'site_name' => 'Acme Tech',
            'tagline' => 'Your digital future, simplified.',
            'site_description' => 'Acme Tech is a tech blog with clear, practical articles on tech news, programming and the modern web.',
            'about' => 'Acme Tech is a tech blog sharing clear, practical articles on tech news, programming and the modern web.',
            'contact_email' => 'info@example.com',
            'contact_phone' => '+1 555 010 0100',
            'contact_address' => '123 Example Street, Sample City',
            'social_twitter' => 'https://twitter.com/',
            'social_linkedin' => 'https://www.linkedin.com/',
            'social_github' => 'https://github.com/',
            'social_facebook' => 'https://facebook.com/',
            'comments_auto_approve' => '0',
        ] as $k => $v) {
            Setting::firstOrCreate(['key' => $k], ['value' => $v]);
        }
    }

    private function categories(): array
    {
        $out = [];
        foreach ([
            ['Tech News', 'rose', 'The latest headlines, launches and industry shifts explained without the hype.'],
            ['Programming', 'violet', 'Languages, patterns and clean-code techniques for working developers.'],
            ['Web Development', 'blue', 'Front-end, back-end and everything that makes the modern web tick.'],
            ['AI & Machine Learning', 'cyan', 'Practical AI: models, tools and how to put them to work.'],
            ['Cybersecurity', 'amber', 'Stay safe: threats, defences and security best practices.'],
            ['Cloud & DevOps', 'emerald', 'Hosting, deployment, automation and keeping systems healthy.'],
        ] as $i => [$name, $color, $desc]) {
            $out[$name] = Category::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name, 'color' => $color, 'description' => $desc, 'sort_order' => $i,
            ]);
        }

        return $out;
    }

    private function posts(): array
    {
        return [
            [
                'title' => 'Laravel 13 on Shared Hosting: A Practical Deployment Guide',
                'cat' => 'Web Development', 'featured' => true, 'trending' => true, 'views' => 4820,
                'tags' => ['Laravel', 'PHP', 'Tutorial'],
                'excerpt' => 'No VPS? No problem. Here is how to deploy a Laravel app to ordinary shared hosting, safely and with good performance.',
                'body' => <<<'HTML'
<p>Shared hosting gets a bad reputation, but for blogs and business sites it is often all you need. The trick is knowing where Laravel's quirks meet cPanel's limits.</p>
<h2>1. Point the domain at <code>public</code></h2>
<p>Laravel's entry point lives in the <code>public</code> directory. Never expose the whole project folder. If your host does not let you change the document root, move the contents of <code>public</code> into <code>public_html</code> and adjust two paths in <code>index.php</code>.</p>
<pre><code class="language-php">require __DIR__.'/../laravel/vendor/autoload.php';
$app = require_once __DIR__.'/../laravel/bootstrap/app.php';</code></pre>
<h2>2. Optimise before you upload</h2>
<p>Build assets locally and install production dependencies, so the server only has to serve files.</p>
<pre><code class="language-bash">composer install --no-dev --optimize-autoloader
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache</code></pre>
<h2>3. Use the database for queues and cache</h2>
<p>Without Redis, set <code>CACHE_STORE=database</code> and <code>QUEUE_CONNECTION=database</code>. Then add one cron job so the scheduler can run your queue.</p>
<pre><code class="language-bash">* * * * * php /home/user/laravel/artisan schedule:run &gt;&gt; /dev/null 2&gt;&amp;1</code></pre>
<h2>Security checklist</h2>
<ul><li>Set <code>APP_DEBUG=false</code> and a real <code>APP_KEY</code>.</li><li>Keep <code>.env</code> outside the web root.</li><li>Force HTTPS and enable HSTS.</li></ul>
<blockquote><p>A well-cached Laravel site on shared hosting can comfortably serve thousands of daily readers.</p></blockquote>
<p>Follow these steps and you will have a fast, safe deployment without paying for a server you do not need.</p>
HTML,
            ],
            [
                'title' => 'How AI Coding Assistants Are Changing Everyday Development',
                'cat' => 'AI & Machine Learning', 'featured' => true, 'trending' => true, 'views' => 6310,
                'tags' => ['AI', 'Open Source'],
                'excerpt' => 'From autocomplete to autonomous agents — what actually helps developers ship faster, and where human review still matters.',
                'body' => <<<'HTML'
<p>AI assistants have moved from novelty to everyday tool. But the teams getting real value use them very differently from the hype videos.</p>
<h2>Where they shine</h2>
<ul><li><strong>Boilerplate</strong>: forms, CRUD screens, test scaffolding.</li><li><strong>Explaining code</strong>: summarising unfamiliar modules quickly.</li><li><strong>Refactoring</strong>: mechanical, well-defined changes across files.</li></ul>
<h2>Where you still need to drive</h2>
<p>Architecture, security-sensitive code and anything involving business rules still need an experienced human. Treat suggestions like a pull request from a fast but junior colleague: review everything.</p>
<h2>A healthy workflow</h2>
<ol><li>Write the intent in plain language first.</li><li>Let the assistant draft; keep changes small.</li><li>Run tests and read the diff before merging.</li></ol>
<p>Used this way, assistants remove drudgery and leave more time for the interesting problems.</p>
HTML,
            ],
            [
                'title' => 'Core Web Vitals in 2026: What Actually Moves the Needle',
                'cat' => 'Web Development', 'trending' => true, 'views' => 3950,
                'tags' => ['SEO', 'Performance', 'JavaScript'],
                'excerpt' => 'LCP, CLS and INP explained with the handful of fixes that deliver most of the improvement.',
                'body' => <<<'HTML'
<p>Google uses Core Web Vitals as a ranking signal, and — more importantly — users leave slow sites. Three metrics matter.</p>
<h2>Largest Contentful Paint (LCP)</h2>
<p>Aim for under 2.5 seconds. The biggest wins: serve a properly sized hero image in WebP/AVIF, preload your main font and never lazy-load the LCP image.</p>
<h2>Cumulative Layout Shift (CLS)</h2>
<p>Keep it under 0.1 by always setting <code>width</code> and <code>height</code> on images and reserving space for embeds and ads.</p>
<pre><code class="language-html">&lt;img src="/hero.webp" width="1200" height="630" alt="Dashboard preview" fetchpriority="high"&gt;</code></pre>
<h2>Interaction to Next Paint (INP)</h2>
<p>Break up long JavaScript tasks and ship less script. Server-rendered pages with a sprinkle of Alpine.js are naturally good here.</p>
<h2>Quick audit list</h2>
<ul><li>Run Lighthouse on mobile, not desktop.</li><li>Self-host fonts with <code>font-display: swap</code>.</li><li>Cache HTML for logged-out visitors.</li></ul>
HTML,
            ],
            [
                'title' => 'Five Security Habits Every Small Business Should Adopt Today',
                'cat' => 'Cybersecurity', 'featured' => true, 'views' => 2710,
                'tags' => ['Security'],
                'excerpt' => 'You do not need a big budget to be a hard target. These five habits stop the majority of common attacks.',
                'body' => <<<'HTML'
<p>Most breaches at small companies are not clever zero-days; they are reused passwords and missed updates.</p>
<h2>1. Use a password manager</h2>
<p>Unique, long passwords for every account — and nobody has to remember them.</p>
<h2>2. Turn on two-factor authentication</h2>
<p>Start with email, banking and your website admin. Prefer an authenticator app over SMS.</p>
<h2>3. Patch quickly</h2>
<p>Enable automatic updates for operating systems, CMS plugins and frameworks.</p>
<h2>4. Back up and test restores</h2>
<p>Follow the 3-2-1 rule: three copies, two media types, one off-site. A backup you have never restored is only a hope.</p>
<h2>5. Train your people</h2>
<p>Phishing remains the number one entry point. A short, regular reminder beats an annual lecture.</p>
HTML,
            ],
            [
                'title' => 'Understanding Docker for Beginners: Containers Without the Confusion',
                'cat' => 'Cloud & DevOps', 'views' => 2240, 'trending' => true,
                'tags' => ['DevOps', 'Cloud', 'Tutorial'],
                'excerpt' => 'Images, containers, volumes — a plain-English introduction with a first Dockerfile you can run in minutes.',
                'body' => <<<'HTML'
<p>Docker packages your app and everything it needs into a container so it runs the same everywhere — your laptop, a teammate's PC, or production.</p>
<h2>Image vs container</h2>
<p>An <strong>image</strong> is a read-only recipe. A <strong>container</strong> is a running instance of that image.</p>
<h2>Your first Dockerfile</h2>
<pre><code class="language-bash">FROM php:8.3-apache
COPY . /var/www/html
RUN docker-php-ext-install pdo_mysql
EXPOSE 80</code></pre>
<p>Build and run it:</p>
<pre><code class="language-bash">docker build -t my-app .
docker run -p 8080:80 my-app</code></pre>
<h2>Why teams love it</h2>
<ul><li>No more "works on my machine".</li><li>Fast, repeatable onboarding.</li><li>Easy horizontal scaling later.</li></ul>
HTML,
            ],
            [
                'title' => 'Modern PHP: Features You Should Be Using in 8.3 and Beyond',
                'cat' => 'Programming', 'views' => 1890,
                'tags' => ['PHP', 'Laravel'],
                'excerpt' => 'Readonly classes, enums, typed constants and match expressions — PHP has quietly become a great language.',
                'body' => <<<'HTML'
<p>If your picture of PHP is from ten years ago, it is time for a refresh. Modern PHP is typed, expressive and fast.</p>
<h2>Enums</h2>
<pre><code class="language-php">enum Status: string
{
    case Draft = 'draft';
    case Published = 'published';

    public function label(): string
    {
        return ucfirst($this-&gt;value);
    }
}</code></pre>
<h2>Match expressions</h2>
<pre><code class="language-php">$color = match ($status) {
    Status::Draft =&gt; 'gray',
    Status::Published =&gt; 'green',
};</code></pre>
<h2>Readonly and typed properties</h2>
<p>Immutable value objects make code safer and easier to reason about. Combine them with constructor promotion for very little boilerplate.</p>
HTML,
            ],
            [
                'title' => 'The Rise of Edge Computing: Why Your Next App May Run Closer to Users',
                'cat' => 'Tech News', 'views' => 1560, 'featured' => false,
                'tags' => ['Cloud', 'Performance'],
                'excerpt' => 'Edge platforms are moving code to servers near your visitors. Here is what it means for latency, cost and architecture.',
                'body' => <<<'HTML'
<p>Instead of running everything in one region, edge platforms execute your code in dozens of locations around the world — milliseconds from the user.</p>
<h2>What benefits most</h2>
<ul><li>Personalised but cacheable pages.</li><li>Authentication and redirects at the edge.</li><li>Image optimisation and A/B tests.</li></ul>
<h2>The trade-offs</h2>
<p>Edge runtimes are limited: shorter execution time and fewer libraries. Databases still live somewhere, so data-heavy requests may not get faster.</p>
<p>For most small businesses, a CDN in front of a well-cached origin delivers 90% of the benefit with none of the complexity.</p>
HTML,
            ],
            [
                'title' => 'Mobile-First Design: Building Interfaces People Love on Small Screens',
                'cat' => 'Web Development', 'views' => 1320,
                'tags' => ['JavaScript', 'Mobile'],
                'excerpt' => 'More than half of traffic is mobile. Start small, then enhance — a practical approach to responsive design.',
                'body' => <<<'HTML'
<p>Designing for the smallest screen first forces you to prioritise, and the result is better on every device.</p>
<h2>Principles</h2>
<ol><li>Content first: what does the visitor need right now?</li><li>Thumb-friendly targets of at least 44px.</li><li>Readable text, no zooming required.</li></ol>
<h2>Start with the base CSS</h2>
<pre><code class="language-css">.card { padding: 1rem; }
@media (min-width: 768px) {
  .card { padding: 1.5rem; display: grid; grid-template-columns: 1fr 2fr; }
}</code></pre>
<p>Utility frameworks such as Tailwind make this approach natural: unprefixed classes are mobile, prefixed ones scale up.</p>
HTML,
            ],
            [
                'title' => 'MySQL Indexing 101: Make Your Queries Fly',
                'cat' => 'Programming', 'views' => 1480,
                'tags' => ['Performance', 'Tutorial'],
                'excerpt' => 'A slow page is usually a slow query. Learn how indexes work and how to read EXPLAIN output.',
                'body' => <<<'HTML'
<p>An index is like the index at the back of a book: it lets MySQL jump straight to the rows it needs instead of reading the whole table.</p>
<h2>When to add one</h2>
<ul><li>Columns used in <code>WHERE</code> and <code>JOIN</code>.</li><li>Columns used for sorting, like <code>published_at</code>.</li></ul>
<h2>Composite indexes</h2>
<pre><code class="language-sql">CREATE INDEX idx_posts_status_date
ON posts (status, published_at);</code></pre>
<p>Put the equality column first, then the range or sort column.</p>
<h2>Check with EXPLAIN</h2>
<pre><code class="language-sql">EXPLAIN SELECT * FROM posts
WHERE status = 'published'
ORDER BY published_at DESC LIMIT 10;</code></pre>
<p>Look for <code>type: ref</code> or <code>range</code> and avoid <code>ALL</code> on large tables.</p>
HTML,
            ],
        ];
    }
}
