<!-- ============================================== -->
<!-- File: resources/views/emails/teacher-request-submitted.blade.php -->
<!-- ============================================== -->
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4CAF50; color: white; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 20px; margin: 20px 0; }
        .item { background: white; padding: 10px; margin: 10px 0; border-left: 3px solid #4CAF50; }
        .footer { text-align: center; color: #666; font-size: 12px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Supply Request Submitted</h2>
        </div>
        
        <div class="content">
            <p>Dear {{ $teacher->name }},</p>
            <p>Your supply request has been successfully submitted and is now pending approval.</p>
            
            <h3>Request Details:</h3>
            <p><strong>Request ID:</strong> #{{ $supplyRequest->id }}</p>
            <p><strong>Date Submitted:</strong> {{ $supplyRequest->requested_at->format('F d, Y - h:i A') }}</p>
            
            <h4>Requested Items:</h4>
            @foreach($supplyRequest->items as $item)
                <div class="item">
                    @if($item->supply)
                        <strong>{{ $item->supply->item_name }}</strong><br>
                        Quantity: {{ $item->quantity }} {{ $item->supply->unit }}
                    @else
                        <strong>{{ $item->custom_item_name }}</strong> (Custom Item)<br>
                        @if($item->custom_item_description)
                            Description: {{ $item->custom_item_description }}<br>
                        @endif
                        Quantity: {{ $item->quantity }}
                    @endif
                </div>
            @endforeach
            
            <p style="margin-top: 20px;">You will receive an email notification once your request has been reviewed.</p>
        </div>
        
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} EPAM NHS Supply Inventory System</p>
        </div>
    </div>
</body>
</html>