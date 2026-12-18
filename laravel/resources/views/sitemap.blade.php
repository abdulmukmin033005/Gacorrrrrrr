{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url('/') }}</loc>
    </url>
    <url>
        <loc>{{ route('programs.index') }}</loc>
    </url>
    @foreach ($programs as $program)
        <url>
            <loc>{{ route('programs.show', $program) }}</loc>
            @if ($program->updated_at)
                <lastmod>{{ $program->updated_at->toAtomString() }}</lastmod>
            @endif
        </url>
    @endforeach
</urlset>
