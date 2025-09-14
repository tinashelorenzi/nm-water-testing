#!/bin/bash

# NM Water Testing Website - Deployment Verification Script
# Run this script after deployment to verify everything is working

echo "🔍 Verifying NM Water Testing Website Deployment..."
echo "=================================================="

# Check if the website is accessible
echo "1. Checking website accessibility..."
if curl -s -o /dev/null -w "%{http_code}" https://nmwatertesting.co.za | grep -q "200"; then
    echo "✅ Website is accessible"
else
    echo "❌ Website is not accessible"
    exit 1
fi

# Check admin panel
echo "2. Checking admin panel..."
if curl -s -o /dev/null -w "%{http_code}" https://nmwatertesting.co.za/water-admin | grep -q "200\|302"; then
    echo "✅ Admin panel is accessible"
else
    echo "❌ Admin panel is not accessible"
fi

# Check contact form
echo "3. Checking contact form..."
if curl -s https://nmwatertesting.co.za/contact | grep -q "Quick Quote Form"; then
    echo "✅ Contact form is working"
else
    echo "❌ Contact form is not working"
fi

# Check API endpoints
echo "4. Checking analytics API..."
if curl -s -o /dev/null -w "%{http_code}" https://nmwatertesting.co.za/api/analytics/dashboard | grep -q "200"; then
    echo "✅ Analytics API is working"
else
    echo "❌ Analytics API is not working"
fi

echo ""
echo "🎉 Deployment verification complete!"
echo "Admin Panel: https://nmwatertesting.co.za/water-admin"
echo "Contact Form: https://nmwatertesting.co.za/contact"
echo "Analytics API: https://nmwatertesting.co.za/api/analytics/dashboard"
