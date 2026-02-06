<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
</head>
<body>
<form action="{{ route('payment.process', ['reference' => $order->reference]) }}" method="POST">
    @csrf
    <button type="submit">Checkout</button>
</form>
</body>
</html>
