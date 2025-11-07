<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f44336; color: white; padding: 20px; text-align: center; }
        .header.priority { background: #FF9800; }
        .content { background: #f9f9f9; padding: 20px; margin: 20px 0; }
        .item { background: white; padding: 10px; margin: 10px 0; border-left: 3px solid #f44336; }
        .footer { text-align: center; color: #666; font-size: 12px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header {{ $addedToPriority ? 'priority' : '' }}">
            <h2>{{ $addedToPriority ? 'Request Added to Priority Queue' : 'Request Denied' }}</h2>
        </div>
        
        <div class="content">
            <p>Dear {{ $supplyRequest->teacher->name }},</p>
            
            @if($addedToPriority)
                <p>Your supply request could not be approved at this time due to insufficient stock. However, your request has been <strong>added to the priority queue</strong>.</p>
                <p>You will be notified when supplies become available and your request is processed.</p>
            @else
                <p>We regret to inform you that your supply request has been <strong>denied</strong>.</p>
            @endif
            
            <h3>Request Details:</h3>
            <p><strong>Request ID:</strong> #{{ $supplyRequest->id }}</p>
            <p><strong>Date Reviewed:</strong> {{ $supplyRequest->approved_at->format('F d, Y - h:i A') }}</p>
            
            <h4>Requested Items:</h4>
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
            
            @if($supplyRequest->remarks)
                <h4>Reason:</h4>
                <p style="background: white; padding: 15px; border-left: 3px solid {{ $addedToPriority ? '#FF9800' : '#f44336' }};">
                    {{ $supplyRequest->remarks }}
                </p>
            @endif
            
            @if(!$addedToPriority)
                <p style="margin-top: 20px;">If you have any questions or concerns, please contact the supply office.</p>
            @endif
        </div>
        
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} EPAM NHS Supply Inventory System</p>
        </div>
    </div>
</body>
</html>