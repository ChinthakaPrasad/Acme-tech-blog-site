<x-layouts.app title="Terms of Use" description="The terms for using the Acme Tech website.">
    <div class="container-x py-14">
        <div class="prose prose-slate mx-auto dark:prose-invert">
            <h1>Terms of Use</h1>
            <p><em>Last updated: {{ now()->format('F j, Y') }}. This is a template — review with a legal professional before launch.</em></p>
            <h2>Use of content</h2>
            <p>Articles are provided for general information. You may share links and short quotes with attribution; please do not republish full articles without permission.</p>
            <h2>Comments</h2>
            <p>Be respectful. We may remove comments that are abusive, spam or off-topic.</p>
            <h2>Disclaimer</h2>
            <p>We make reasonable efforts to keep content accurate but provide it “as is” without warranties. Follow tutorials at your own risk and test in a safe environment.</p>
            <h2>Contact</h2>
            <p>Questions? Email <a href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a>.</p>
        </div>
    </div>
</x-layouts.app>
