#!/bin/bash

# Test script to verify deployment paths are correct
# Run this on your hosting server to check if paths exist

echo "🔍 Testing Deployment Paths for NM Water Testing Website"
echo "========================================================"

# Set the paths from .cpanel.yml
REPOPATH="/home/nmenviro/nmwatertesting.co.za/repo"
DEPLOYPATH="/home/nmenviro/public_html"

echo "1. Checking repository path..."
if [ -d "$REPOPATH" ]; then
    echo "✅ Repository path exists: $REPOPATH"
    echo "   Contents:"
    ls -la "$REPOPATH" | head -5
else
    echo "❌ Repository path does not exist: $REPOPATH"
fi

echo ""
echo "2. Checking deployment path..."
if [ -d "$DEPLOYPATH" ]; then
    echo "✅ Deployment path exists: $DEPLOYPATH"
    echo "   Contents:"
    ls -la "$DEPLOYPATH" | head -5
else
    echo "❌ Deployment path does not exist: $DEPLOYPATH"
fi

echo ""
echo "3. Checking Laravel project in repository..."
LARAVEL_PATH="$REPOPATH/nm-water-testing"
if [ -d "$LARAVEL_PATH" ]; then
    echo "✅ Laravel project found: $LARAVEL_PATH"
    echo "   Key files:"
    ls -la "$LARAVEL_PATH" | grep -E "(composer.json|package.json|artisan|.env.example)"
else
    echo "❌ Laravel project not found: $LARAVEL_PATH"
fi

echo ""
echo "4. Checking required tools..."
echo "   PHP: $(which php || echo 'Not found')"
echo "   Composer: $(which composer || echo 'Not found')"
echo "   Node.js: $(which node || echo 'Not found')"
echo "   npm: $(which npm || echo 'Not found')"

echo ""
echo "5. Checking permissions..."
if [ -w "$DEPLOYPATH" ]; then
    echo "✅ Deployment directory is writable"
else
    echo "❌ Deployment directory is not writable"
fi

echo ""
echo "🎯 Deployment Path Summary:"
echo "   Repository: $REPOPATH"
echo "   Deployment: $DEPLOYPATH"
echo "   Laravel App: $LARAVEL_PATH"
