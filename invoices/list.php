$result = $conn->query("
SELECT invoices.*, tenants.name 
FROM invoices
JOIN tenants ON invoices.tenant_id = tenants.id
ORDER BY invoices.id DESC
");