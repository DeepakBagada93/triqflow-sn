<p><strong>{{ $post->title }}</strong></p>

@if ($post->deck)
    <p>{{ $post->deck }}</p>
@endif

<p>
    <a href="{{ $post->url() }}">Read the full dispatch on TriqFlow</a>
</p>

<hr>

<p style="font-size:12px;color:#666;">
    You are receiving this because you confirmed your subscription at TriqFlow.
    <a href="{{ route('newsletter.unsubscribe', ['token' => $subscriber->unsubscribe_token]) }}">Unsubscribe</a>.
</p>
