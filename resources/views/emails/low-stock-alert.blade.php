<!-- ============================================== -->
<!-- File: resources/views/emails/low-stock-alert.blade.php -->
<!-- ============================================== -->
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #FF5722; color: white; padding: 20px; text-align: center; }
        .header.warning { background: #FF9800; }
        .content { background: #f9f9f9; padding: 20px; margin: 20px 0; }
        .alert-box { background: white; padding: 15px; margin: 15px 0; border-left: 5px solid #FF5722; }
        .alert-box.warning { border-left-color: #FF9800; }
        .footer { text-align: center; color: #666; font-size: 12px; margin-top: 20px; }
        .urgent { color: #FF5722; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header {{ $isOutOfStock ? '' : 'warning' }}">
            <h2>{{ $isOutOfStock ? '🚨 OUT OF STOCK ALERT' : '⚠️ LOW STOCK ALERT' }}</h2>
        </div>
        
        <div class="content">
            <p>Dear Admin,</p>
            
            @if($isOutOfStock)
                <p class="urgent">The following supply item is OUT OF STOCK:</p>
            @else
                <p>The following supply item is running low on stock:</p>
            @endif
            
            <div class="alert-box {{ $isOutOfStock ? '' : 'warning' }}">
                <h3 style="margin-top: 0;">{{ $supply->item_name }}</h3>
                <p><strong>Category:</strong> {{ $supply->category->category_name ?? 'Uncategorized' }}</p>
                <p><strong>Current Quantity:</strong> <span class="{{ $isOutOfStock ? 'urgent' : '' }}">{{ $supply->quantity }} {{ $supply->unit }}</span></p>
                <p><strong>Type:</strong> {{ ucfirst(str_replace('_', ' ', $supply->item_type)) }}</p>
                
                @if($supply->description)
                    <p><strong>Description:</strong> {{ $supply->description }}</p>
                @endif
                
                @if($isOutOfStock)
                    <p style="margin-top: 15px; padding: 10px; background: #ffebee; border-radius: 5px;">
                        <strong>⚠️ URGENT ACTION REQUIRED:</strong> This item is completely out of stock. Please restock immediately to avoid disruptions.
                    </p>
                @else
                    <p style="margin-top: 15px; padding: 10px; background: #fff3e0; border-radius: 5px;">
                        <strong>Action Needed:</strong> Stock level has reached the threshold (10 or below). Please consider restocking soon.
                    </p>
                @endif
            </div>
            
            <p style="margin-top: 20px;">Please log in to the admin panel to manage inventory.</p>
        </div>
        
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} EPAM NHS Supply Inventory System</p>
        </div>
    </div>
</body>
</html>