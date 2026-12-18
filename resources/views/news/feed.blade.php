{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>ScoraNews — scoranews.com</title>
        <link>{{ route('home') }}</link>
        <description>Breaking news, reporting, and editorial analysis from ScoraNews (scoranews.com).</description>
        <language>en-us</language>
        <atom:link href="{{ route('news.feed') }}" rel="self" type="application/rss+xml"/>
        @foreach($articles as $article)
            <item>
                <title>{{ $article->title }}</title>
                <link>{{ route('news.show', $article) }}</link>
                <guid isPermaLink="true">{{ route('news.show', $article) }}</guid>
                <category>{{ $article->category->name }}</category>
                <pubDate>{{ $article->published_at?->toRssString() }}</pubDate>
                <description><![CDATA[{{ $article->excerpt }}]]></description>
            </item>
        @endforeach
    </channel>
</rss>
