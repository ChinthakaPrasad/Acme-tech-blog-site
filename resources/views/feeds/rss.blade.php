<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ setting('site_name', 'Acme Tech') }}</title>
        <link>{{ route('home') }}</link>
        <description>{{ setting('site_description') }}</description>
        <language>en</language>
        <atom:link href="{{ route('feed') }}" rel="self" type="application/rss+xml" />
@foreach ($posts as $p)
        <item>
            <title>{{ $p->title }}</title>
            <link>{{ route('blog.show', $p) }}</link>
            <guid isPermaLink="true">{{ route('blog.show', $p) }}</guid>
            <pubDate>{{ $p->published_at->toRssString() }}</pubDate>
            <category>{{ $p->category->name }}</category>
            <description>{{ $p->excerpt }}</description>
        </item>
@endforeach
    </channel>
</rss>
