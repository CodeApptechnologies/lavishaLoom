-- Backfill order_items.product_image from products.image1 when empty
UPDATE order_items oi
JOIN products p ON oi.product_id = p.id
SET oi.product_image = p.image1
WHERE (oi.product_image IS NULL OR oi.product_image = '')
  AND (p.image1 IS NOT NULL AND p.image1 <> '');

-- You may run the above multiple times or adapt to use featured_image/image columns as needed.
