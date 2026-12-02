@extends('layouts.portal')

@section('title', 'Social Media')

@section('content')
    @php
        $facebookPage = 'https://www.facebook.com/uccjamaica';
    @endphp

    <h1>Follow UCC on Social Media</h1>

    <div class="card-grid social-grid">
        <div class="card">
            <h3>Facebook</h3>
            <div class="embed">
                <iframe src="https://www.facebook.com/plugins/page.php?href={{ urlencode($facebookPage) }}&tabs=timeline&width=300&height=560&small_header=true&adapt_container_width=true"
                        width="300" height="560" style="border:none;overflow:hidden" scrolling="no"
                        allow="encrypted-media"></iframe>
            </div>
            <p><a class="btn" href="{{ $facebookPage }}" target="_blank" rel="noopener">Open on Facebook</a></p>
        </div>

        <div class="card">
            <h3>X (Twitter)</h3>
            <div class="embed">
                <a class="twitter-timeline" data-height="300" href="https://x.com/uccjamaica">Posts by UCC</a>
                <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>     
            </div>
            <p><a class="btn" href="https://x.com/uccjamaica" target="_blank" rel="noopener">Open on X</a></p>
        </div>

        <div class="card">
            <h3>Instagram</h3>
            <div class="embed">
                <blockquote class="instagram-media"
                        data-instgrm-permalink="https://www.instagram.com/p/Dfw8i0Al7w4/"
                        data-instgrm-version="14"
                        style="max-width:540px; width:100%;"></blockquote>
                <script async src="//www.instagram.com/embed.js"></script>
            </div>
            <p><a class="btn" href="https://www.instagram.com/uccjamaica/" target="_blank" rel="noopener">Open on Instagram</a></p>
        </div>
    </div>
@endsection
