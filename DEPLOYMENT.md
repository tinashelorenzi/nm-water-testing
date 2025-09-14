# NM Water Testing Website - Deployment Guide

## cPanel Deployment Configuration

The `.cpanel.yml` file has been created in the root directory to enable automatic deployment to `nmwatertesting.co.za`.

**Repository Path**: `/home/nmenviro/nmwatertesting.co.za/repo`  
**Deployment Path**: `/home/nmenviro/public_html`

## Pre-Deployment Checklist

### 1. Environment Configuration
Before deploying, ensure you have the following environment variables set in your cPanel:

```env
APP_NAME="NM Water Testing Laboratories"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://nmwatertesting.co.za

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

MAIL_FROM_ADDRESS="noreply@nmwatertesting.co.za"
MAIL_FROM_NAME="NM Water Testing Laboratories"
```

### 2. Generate Application Key
Run this command locally and update your production .env file:
```bash
php artisan key:generate --show
```

### 3. Database Setup
The deployment script will automatically:
- Create the SQLite database file
- Run all migrations
- Set up the admin user

### 4. File Permissions
The deployment script sets the following permissions:
- `storage/` and `bootstrap/cache/` directories: 755
- Log files: 644
- `.htaccess` file: 644

## Deployment Process

1. **Push to Repository**: Push your code to the connected Git repository
2. **Automatic Deployment**: cPanel will automatically run the deployment tasks
3. **Verification**: Check that the website loads at `https://nmwatertesting.co.za`

## Post-Deployment Steps

### 1. Access Admin Panel
- URL: `https://nmwatertesting.co.za/water-admin`
- Login with your admin credentials

### 2. Verify Functionality
- Test contact form submissions
- Check analytics dashboard
- Verify all pages load correctly

### 3. SSL Certificate
Ensure SSL certificate is properly configured for HTTPS.

## Troubleshooting

### Common Issues:

1. **Permission Errors**: Ensure the web server user has write access to `storage/` and `bootstrap/cache/`
2. **Database Errors**: Check that SQLite is enabled on your hosting
3. **Asset Loading**: Verify that `npm run build` completed successfully
4. **Admin Access**: Ensure the admin user was created during migration

### Log Files:
Check these locations for error logs:
- `storage/logs/laravel.log`
- cPanel Error Logs
- Apache Error Logs

## Security Considerations

1. **Environment File**: Ensure `.env` is not publicly accessible
2. **Admin Panel**: Use strong passwords for admin accounts
3. **Database**: SQLite file should be outside the web root
4. **Updates**: Regularly update dependencies for security patches

## Support

For deployment issues, check:
1. cPanel deployment logs
2. Laravel application logs
3. Server error logs
4. File permissions
