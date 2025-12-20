<!-- ============================================== -->
<!-- File: resources/views/emails/request-cancelled.blade.php -->
<!-- ============================================== -->
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #9E9E9E; color: white; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 20px; margin: 20px 0; }
        .item { background: white; padding: 10px; margin: 10px 0; border-left: 3px solid #9E9E9E; }
        .footer { text-align: center; color: #666; font-size: 12px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Supply Request Cancelled</h2>
        </div>
        
        <div class="content">
            <p>A supply request has been cancelled by {{ $teacher->name }}.</p>
            
            <h3>Request Details:</h3>
            <p><strong>Request ID:</strong> #{{ $supplyRequest->id }}</p>
            <p><strong>Teacher:</strong> {{ $teacher->name }}</p>
            <p><strong>Email:</strong> {{ $teacher->email }}</p>
            <p><strong>Date Cancelled:</strong> {{ now()->format('F d, Y - h:i A') }}</p>
            
            <h4>Cancelled Items:</h4>
            @foreach($supplyRequest->items as $item)
                <div class="item">
                    @if($item->supply)
                        <strong>{{ $item->supply->item_name }}</strong><br>
                        Quantity: {{ $item->quantity }} {{ $item->supply->unit }}
                    @else
                        <strong>{{ $item->custom_item_name }}</strong> (Custom Item)<br>
                        Quantity: {{ $item->quantity }}
                    @endif
                </div>
            @endforeach
        </div>
        
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} EPAM NHS Supply Inventory System</p>
        </div>
    </div>
</body>
</html>