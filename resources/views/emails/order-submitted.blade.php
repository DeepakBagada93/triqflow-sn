<p>Hi {{ $order->buyer_name ?? 'there' }},</p>

@if ($order->isPaid())
    <p>Your TriqFlow access is unlocked for order <strong>{{ $order->order_number }}</strong>:</p>
@else
    <p>We received your TriqFlow purchase request <strong>{{ $order->order_number }}</strong> for:</p>
@endif

<ul>
@foreach ($order->items as $item)
    <li>{{ $item->listing->title }} ({{ $order->currency }} {{ number_format((float) $item->price_paid, 2) }})</li>
@endforeach
</ul>

@if ($order->isPaid())
    <p>Your skill/workflow ZIP is attached to this email (when available), and you can also download it directly from our website:</p>
    @if ($confirmationUrl)
        <p><a href="{{ $confirmationUrl }}">Open your download page on TriqFlow &rarr;</a></p>
    @endif
@else
    <p>Preferred method: {{ str_replace('_', ' ', ucfirst($order->payment_method ?? $order->payment_gateway)) }}</p>
    <p>Our desk will reply shortly with your payment link / UPI details. Once verified, your signed download link will be unlocked in your <a href="{{ route('orders.index') }}">TriqFlow Orders</a> dashboard.</p>
@endif

<p>— The TriqFlow Desk</p>
