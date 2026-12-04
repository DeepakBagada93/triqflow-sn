<p>Hi {{ $order->buyer_name ?? $order->buyer?->name ?? 'there' }},</p>

<p>Your TriqFlow order <strong>{{ $order->order_number }}</strong> has been marked as <strong>paid</strong>.</p>

<p>Sign in to your <a href="{{ route('orders.index') }}">My Orders</a> page to generate a 15-minute signed download link for your files.</p>

<p>— The TriqFlow Desk</p>
