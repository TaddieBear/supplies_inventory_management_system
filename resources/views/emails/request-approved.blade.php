
<!-- ============================================== -->
<!-- File: resources/views/emails/request-approved.blade.php -->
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
        .partial { border-left-color: #FF9800; }
        .footer { text-align: center; color: #666; font-size: 12px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>{{ $hasPartialApproval ? 'Request Partially Approved' : 'Request Approved' }}</h2>
        </div>
        
        <div class="content">
            <p>Dear {{ $supplyRequest->teacher->name }},</p>
            
            @if($hasPartialApproval)
                <p>Your supply request has been <strong>partially approved</strong>. Some items have been approved with adjusted quantities.</p>
            @else
                <p>Great news! Your supply request has been <strong>approved</strong>.</p>
            @endif
            
            <h3>Request Details:</h3>
            <p><strong>Request ID:</strong> #{{ $supplyRequest->id }}</p>
            <p><strong>Date Approved:</strong> {{ $supplyRequest->approved_at->format('F d, Y - h:i A') }}</p>
            
            <h4>Approved Items:</h4>
            @foreach($supplyRequest->items as $item)
                <div class="item {{ $item->approved_quantity < $item->quantity ? 'partial' : '' }}">
                    @if($item->supply)
                        <strong>{{ $item->supply->item_name }}</strong><br>
                        Requested: {{ $item->quantity }} {{ $item->supply->unit }}<br>
                        <strong>Approved: {{ $item->approved_quantity ?? 0 }} {{ $item->supply->unit }}</strong>
                    @else
                        <strong>{{ $item->custom_item_name }}</strong> (Custom Item)<br>
                        Requested: {{ $item->quantity }}<br>
                        <strong>Approved: {{ $item->approved_quantity ?? 0 }}</strong>
                    @endif
                    
                    @if($item->approved_quantity < $item->quantity)
                        <br><em style="color: #FF9800;">Partial approval due to stock availability</em>
                    @endif
                </div>
            @endforeach
            
            @if($supplyRequest->remarks)
                <h4>Remarks:</h4>
                <p style="background: white; padding: 15px; border-left: 3px solid #4CAF50;">
                    {{ $supplyRequest->remarks }}
                </p>
            @endif
            
            <p style="margin-top: 20px;">You may now collect your supplies from the supply office.</p>
        </div>
        
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} EPAM NHS Supply Inventory System</p>
        </div>
    </div>
</body>
</html>
