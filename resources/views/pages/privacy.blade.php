<x-layouts.app title="Privacy Policy" description="How Acme Tech collects, uses and protects your information.">
    <div class="container-x py-14">
        <div class="prose prose-slate mx-auto dark:prose-invert">
            <h1>Privacy Policy</h1>
            <p><em>Last updated: {{ now()->format('F j, Y') }}. This is a template — review with a legal professional before launch.</em></p>
            <h2>Information we collect</h2>
            <p>We collect information you give us directly: your name and email when you comment, subscribe to our newsletter or send us a message. We also collect basic technical data such as IP address (for spam prevention) and anonymous usage statistics.</p>
            <h2>How we use it</h2>
            <ul><li>To publish your comments after moderation.</li><li>To send newsletters you opted in to (unsubscribe at any time).</li><li>To reply to your enquiries and improve the website.</li></ul>
            <h2>Cookies</h2>
            <p>We use essential cookies for security and session features. If we add analytics or advertising in future, we will ask for consent where required.</p>
            <h2>Your rights</h2>
            <p>You may request access to, correction of or deletion of your personal data by emailing <a href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a>.</p>
        </div>
    </div>
</x-layouts.app>
