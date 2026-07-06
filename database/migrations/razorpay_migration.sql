-- Add Razorpay fields to orders table
ALTER TABLE orders ADD COLUMN razorpay_payment_id VARCHAR(255) DEFAULT NULL;
ALTER TABLE orders ADD COLUMN razorpay_order_id VARCHAR(255) DEFAULT NULL;
ALTER TABLE orders ADD COLUMN razorpay_signature VARCHAR(255) DEFAULT NULL;
ALTER TABLE orders ADD COLUMN payment_gateway_response TEXT DEFAULT NULL;
