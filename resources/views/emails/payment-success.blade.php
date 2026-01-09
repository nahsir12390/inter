<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Successful - Order #{{ $order->order_code }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4CAF50; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 5px 5px; }
        .success-icon { font-size: 48px; color: #4CAF50; margin-bottom: 20px; }
        .order-details { background: white; padding: 20px; border-radius: 5px; margin: 20px 0; }
        .whatsapp-btn { 
            background: #25D366; 
            color: white; 
            padding: 15px 30px; 
            text-decoration: none; 
            border-radius: 5px; 
            display: inline-block; 
            margin: 20px 0; 
            font-weight: bold;
        }
        .note { background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0; }
        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Payment Successful!</h1>
            <p>Your order has been received and paid for</p>
        </div>
        
        <div class="content">
            <div style="text-align: center;">
                <div class="success-icon">✅</div>
                <h2>Thank You for Your Purchase!</h2>
                <p>Order #: <strong>{{ $order->order_code }}</strong></p>
                <p>Date: {{ $order->created_at->format('F d, Y h:i A') }}</p>
            </div>

            <div class="order-details">
                <h3>Order Summary</h3>
                <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
                <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                <p><strong>Phone:</strong> {{ $order->full_phone }}</p>
                
                <hr>
                
                <h4>Payment Details</h4>
                <p><strong>Product Total:</strong> {{ $formatted_total }}</p>
                <p><strong>Payment Status:</strong> <span style="color: green;">✅ Paid</span></p>
                <p><strong>Order Status:</strong> Payment Received</p>
            </div>

            <div class="note">
                <h4>⚠️ Important Notice</h4>
                <p><strong>Delivery charges are NOT included in your payment.</strong></p>
                <p>Please contact our delivery agent on WhatsApp to negotiate delivery fees based on your location.</p>
            </div>

            <div style="text-align: center;">
                <h3>📱 Next Step: Negotiate Delivery</h3>
                <p>Click the button below to contact our delivery agent on WhatsApp:</p>
                
                <a href="{{ $whatsapp_link }}" class="whatsapp-btn" target="_blank">
                    💬 Contact Delivery Agent on WhatsApp
                </a>
                
                <p style="margin-top: 10px; font-size: 14px;">
                    <strong>What to expect:</strong><br>
                    1. Discuss delivery options and timing<br>
                    2. Negotiate delivery fee based on location<br>
                    3. Arrange pickup/delivery schedule<br>
                    4. Pay delivery fee upon delivery
                </p>
            </div>

            <div class="order-details">
                <h4>Need Help?</h4>
                <p>Contact our support team:</p>
                <p><strong>Store:</strong> {{ $store_name }}</p>
                <p><strong>Email:</strong> {{ $store_email }}</p>
                <p><strong>Phone:</strong> {{ $store_phone }}</p>
            </div>

            <div class="footer">
                <p>Thank you for shopping with us!</p>
                <p>{{ $store_name }}</p>
                <p><small>This is an automated email, please do not reply.</small></p>
            </div>
        </div>
    </div>
</body>
</html>